<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Securite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password as Jetons;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class CompteController extends Controller
{
    public function inscrire(Request $request)
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'conditions' => ['accepted'],
        ]);

        Auth::login(User::create($donnees));
        $request->session()->regenerate();

        return redirect()->route('accueil');
    }

    public function connecter(Request $request)
    {
        $identifiants = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        if (! Auth::validate($identifiants)) {
            return back()->withErrors(['email' => 'E-mail ou mot de passe incorrect.'])->onlyInput('email');
        }
        $user = Auth::getLastAttempted();
        $request->session()->regenerate();

        // Avec l'A2F, personne n'est connecté tant que le code n'est pas vérifié.
        if ($user->a2f_secret) {
            $request->session()->put('a2f_attente', [
                'id' => $user->id, 'souvenir' => $request->boolean('souvenir'), 'expire' => now()->addMinutes(10)->getTimestamp(),
            ]);

            return redirect()->route('a2f');
        }
        Auth::login($user, $request->boolean('souvenir'));

        return redirect()->intended(route('accueil'));
    }

    public function profil(Request $request)
    {
        return view('profil', ['user' => $request->user()]);
    }

    public function modifierProfil(Request $request)
    {
        $user = $request->user();
        // Changer d'e-mail revient à changer d'identifiant : on redemande le mot de passe.
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'mot_de_passe_actuel' => [Rule::requiredIf($request->input('email') !== $user->email), 'nullable', 'current_password'],
        ]);

        $ancien = $user->name;
        $user->update(['name' => $donnees['name']]);
        if ($ancien !== $user->name) {
            Securite::alerter($user, 'pseudo modifié', "Votre pseudo « $ancien » est devenu « {$user->name} ».");
        }
        if ($donnees['email'] !== $user->email) {
            Securite::alerter($user, 'changement d’adresse demandé', "Un changement d’adresse vers {$donnees['email']} a été demandé.");
        }
        if ($donnees['email'] === $user->email) {
            return back()->with('message', 'Profil enregistré.');
        }

        // La nouvelle adresse n'est appliquée qu'après un clic sur le lien reçu.
        $lien = URL::temporarySignedRoute('email.confirmer', now()->addHour(), [
            'user' => $user->id, 'email' => $donnees['email'], 'etat' => $this->etat($user),
        ]);
        $envoye = $this->envoyer($donnees['email'], 'Confirmez votre nouvelle adresse',
            "Bonjour {$user->name},\n\nPour utiliser cette adresse sur Plume, ouvrez ce lien (valable une heure) :\n$lien\n\nSi vous n'êtes pas à l'origine de cette demande, ignorez ce message.");

        return $envoye
            ? back()->with('message', 'Un lien de confirmation a été envoyé à la nouvelle adresse.')
            : back()->withErrors(['email' => 'L’e-mail de confirmation n’a pas pu être envoyé. Réessayez plus tard.']);
    }

    public function confirmerEmail(Request $request, int $user)
    {
        $compte = User::findOrFail($user);
        $email = (string) $request->query('email');
        // « etat » change avec l'adresse ou le mot de passe : un ancien lien ne sert plus.
        abort_unless(hash_equals($this->etat($compte), (string) $request->query('etat')), 403);
        abort_if(User::where('email', $email)->whereKeyNot($compte->id)->exists(), 403);

        $ancienne = $compte->email;
        $compte->forceFill(['email' => $email, 'email_verified_at' => now()])->save();
        foreach ([$ancienne, $email] as $adresse) {
            Securite::alerter($compte, 'adresse e-mail modifiée', "L’adresse de votre compte est passée de $ancienne à $email.", $adresse);
        }

        return redirect()->route(Auth::check() ? 'profil' : 'login')->with('message', 'Nouvelle adresse e-mail confirmée.');
    }

    public function modifierMotDePasse(Request $request)
    {
        $donnees = $request->validate([
            'mot_de_passe_actuel' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = $request->user();
        $user->forceFill(['password' => $donnees['password'], 'remember_token' => Str::random(60)])->save();
        // Déconnecte les autres appareils ; celui-ci reçoit une nouvelle session.
        $request->session()->regenerate();
        DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        Securite::alerter($user, 'mot de passe modifié', 'Votre mot de passe vient d’être changé.');

        return back()->with('message', 'Mot de passe changé. Les autres appareils sont déconnectés.');
    }

    public function modifierRappel(Request $request)
    {
        $request->user()->forceFill(['rappel' => $request->boolean('rappel')])->save();
        Securite::alerter($request->user(), 'rappel modifié', 'Le rappel quotidien est maintenant '.($request->boolean('rappel') ? 'activé.' : 'désactivé.'));

        return back()->with('message', 'Préférence de rappel enregistrée.');
    }

    public function modifierClassement(Request $request)
    {
        $participe = $request->boolean('classement');
        $request->user()->forceFill(['classement' => $participe])->save();
        Securite::alerter($request->user(), 'classement modifié', $participe
            ? 'Votre pseudo apparaît maintenant dans le classement.'
            : 'Votre pseudo n’apparaît plus dans le classement.');

        return back()->with('message', $participe ? 'Vous participez au classement.' : 'Vous êtes retiré du classement.');
    }

    /** Copie des données personnelles (droit à la portabilité). */
    public function exporter(Request $request)
    {
        $user = $request->user();

        return response()->streamDownload(function () use ($user) {
            echo json_encode([
                'profil' => [
                    'pseudo' => $user->name,
                    'email' => $user->email,
                    'inscription' => $user->created_at?->toIso8601String(),
                    'objectif_quotidien' => $user->objectif,
                    'rappel_par_email' => (bool) $user->rappel,
                    'a2f_activee' => (bool) $user->a2f_secret,
                    'classement' => (bool) $user->classement,
                ],
                'connexions' => DB::table('connexions')->where('user_id', $user->id)->orderBy('id')->get(['appareil', 'ip', 'created_at']),
                'reponses' => DB::table('reponses')->where('user_id', $user->id)->orderBy('id')->get(['cle', 'juste', 'created_at']),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'mes-donnees-plume.json', ['Content-Type' => 'application/json']);
    }

    public function supprimer(Request $request)
    {
        $request->validate(['mot_de_passe_suppression' => ['required', 'current_password']]);
        $user = $request->user();

        Auth::logout();
        DB::table('sessions')->where('user_id', $user->id)->delete();
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        Securite::alerter($user, 'compte supprimé', 'Votre compte et vos données viennent d’être supprimés.');
        $user->delete(); // les réponses et connexions suivent (suppression en cascade)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('message', 'Votre compte et vos données ont été supprimés.');
    }

    public function demanderLien(Request $request)
    {
        $donnees = $request->validate(['email' => ['required', 'email']]);

        // Même réponse que le compte existe ou non, pour ne pas révéler qui est inscrit.
        Jetons::sendResetLink($donnees, function (User $user, string $jeton) {
            $lien = route('reinitialisation', ['token' => $jeton, 'email' => $user->email]);
            $this->envoyer($user->email, 'Réinitialiser votre mot de passe',
                "Bonjour {$user->name},\n\nPour choisir un nouveau mot de passe, ouvrez ce lien (valable une heure) :\n$lien\n\nSi vous n'avez rien demandé, ignorez ce message.");
        });

        return back()->with('message', 'Si un compte existe pour cette adresse, un lien vient d’être envoyé.');
    }

    public function formulaireReinitialisation(Request $request, string $token)
    {
        return view('reinitialiser', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reinitialiser(Request $request)
    {
        $donnees = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $statut = Jetons::reset($donnees + ['password_confirmation' => $request->input('password_confirmation')], function (User $user, string $motDePasse) {
            $user->forceFill(['password' => $motDePasse, 'remember_token' => Str::random(60)])->save();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            Securite::alerter($user, 'mot de passe réinitialisé', 'Votre mot de passe a été changé avec un lien « mot de passe oublié ».');
        });

        if ($statut !== Jetons::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => 'Ce lien n’est plus valable. Demandez-en un nouveau.']);
        }

        return redirect()->route('login')->with('message', 'Mot de passe changé. Vous pouvez vous connecter.');
    }

    public function deconnecter(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function etat(User $user): string
    {
        return sha1($user->email.'|'.$user->password);
    }

    /** Un serveur d'e-mails en panne ne doit pas afficher une page d'erreur. */
    private function envoyer(string $adresse, string $sujet, string $texte): bool
    {
        try {
            Mail::raw($texte, fn ($message) => $message->to($adresse)->subject("Plume — $sujet"));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
