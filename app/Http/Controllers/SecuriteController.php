<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Securite;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecuriteController extends Controller
{
    public function page(Request $request)
    {
        $user = $request->user();
        $secret = $user->a2f_secret ? null : $request->session()->get('a2f_nouveau');

        return view('securite', [
            'user' => $user,
            'secret' => $secret,
            'lien' => $secret ? 'otpauth://totp/Plume:'.rawurlencode($user->email)."?secret=$secret&issuer=Plume" : null,
            // L'identifiant de session ne sort jamais du serveur : seule son empreinte est affichée.
            'appareils' => DB::table('sessions')->where('user_id', $user->id)->orderByDesc('last_activity')->get()
                ->map(fn ($s) => (object) [
                    'cle' => hash('sha256', $s->id),
                    'courant' => $s->id === $request->session()->getId(),
                    'appareil' => Securite::appareil($s->user_agent),
                    'ip' => $s->ip_address,
                    'vu' => Carbon::createFromTimestamp($s->last_activity, config('app.timezone')),
                ]),
            'connexions' => DB::table('connexions')->where('user_id', $user->id)->orderByDesc('id')->limit(30)->get(),
        ]);
    }

    public function preparerA2f(Request $request)
    {
        $request->validate(['mot_de_passe_actuel' => ['required', 'current_password']]);
        abort_if((bool) $request->user()->a2f_secret, 409);
        $request->session()->put('a2f_nouveau', Securite::nouveauSecret());

        return back();
    }

    public function activerA2f(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'max:20']]);
        $secret = $request->session()->get('a2f_nouveau') ?? abort(409);
        $pas = Securite::verifier($secret, $request->input('code'));
        if ($pas === null) {
            throw ValidationException::withMessages(['code' => 'Code incorrect. Vérifiez l’heure de votre téléphone et réessayez.']);
        }

        $secours = array_map(fn () => strtolower(Str::random(5).'-'.Str::random(5)), range(1, 8));
        $request->user()->forceFill([
            'a2f_secret' => Crypt::encryptString($secret),
            'a2f_codes' => json_encode(array_map(fn ($c) => Hash::make($c), $secours)),
            'a2f_pas' => $pas,
        ])->save();
        $request->session()->forget('a2f_nouveau');
        Securite::alerter($request->user(), 'A2F activée', 'L’authentification à deux facteurs est maintenant activée.');

        return back()->with('secours', $secours);
    }

    public function desactiverA2f(Request $request)
    {
        $request->validate(['mot_de_passe_actuel' => ['required', 'current_password']]);
        $request->user()->forceFill(['a2f_secret' => null, 'a2f_codes' => null, 'a2f_pas' => null])->save();
        Securite::alerter($request->user(), 'A2F désactivée', 'L’authentification à deux facteurs vient d’être désactivée.');

        return back()->with('message', 'A2F désactivée.');
    }

    /** Déconnecte un appareil, ou tous les autres si aucun n'est désigné. */
    public function deconnecterAppareils(Request $request)
    {
        $user = $request->user();
        $cible = (string) $request->input('cle');
        $ids = DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->pluck('id')
            ->filter(fn ($id) => $cible === '' || hash_equals(hash('sha256', $id), $cible));

        DB::table('sessions')->whereIn('id', $ids)->delete();
        // Sans cela, un appareil « resté connecté » reviendrait avec son cookie.
        $user->forceFill(['remember_token' => Str::random(60)])->save();
        Securite::alerter($user, 'appareil déconnecté', 'Un ou plusieurs appareils ont été déconnectés de votre compte.');

        return back()->with('message', 'Déconnexion effectuée.');
    }

    public function formulaireCode(Request $request)
    {
        return $this->enAttente($request) ? view('a2f') : redirect()->route('login');
    }

    public function verifierCode(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'max:20']]);
        $attente = $this->enAttente($request);
        if (! $attente) {
            return redirect()->route('login');
        }

        // Limite par compte, quelle que soit l'adresse d'où viennent les essais.
        $cle = 'a2f:'.$attente['id'];
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            throw ValidationException::withMessages(['code' => 'Trop d’essais. Patientez quelques minutes.']);
        }
        $user = User::findOrFail($attente['id']);
        if (! Securite::utiliserCode($user, $request->input('code'))) {
            RateLimiter::hit($cle, 300);
            throw ValidationException::withMessages(['code' => 'Code incorrect.']);
        }

        RateLimiter::clear($cle);
        $request->session()->forget('a2f_attente');
        Auth::login($user, $attente['souvenir']);
        $request->session()->regenerate();

        return redirect()->intended(route('accueil'));
    }

    private function enAttente(Request $request): ?array
    {
        $attente = $request->session()->get('a2f_attente');

        return $attente && $attente['expire'] > now()->getTimestamp() ? $attente : null;
    }
}
