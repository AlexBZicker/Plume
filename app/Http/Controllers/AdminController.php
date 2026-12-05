<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public const NIVEAUX = ['Débutant', 'Intermédiaire', 'Avancé'];

    public function index()
    {
        return view('admin.index', [
            'lecons' => DB::table('lecons')->whereNull('deleted_at')->orderBy('id')->get(),
            'dictees' => DB::table('dictees')->whereNull('deleted_at')->orderBy('numero')->get(),
        ]);
    }

    public function creerLecon(Request $request)
    {
        $donnees = $this->validerLecon($request);

        // Les adresses des leçons supprimées restent réservées (historique des réponses).
        $base = Str::limit(Str::slug($donnees['titre']), 40, '') ?: 'lecon';
        $slug = $base;
        for ($i = 2; DB::table('lecons')->where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }
        $id = DB::table('lecons')->insertGetId($donnees + ['slug' => $slug]);

        return redirect()->route('admin.lecon', $id)->with('message', 'Leçon créée. Ajoutez au moins une question pour la publier.');
    }

    public function lecon(int $id)
    {
        return view('admin.lecon', [
            'lecon' => $this->trouver('lecons', $id),
            'questions' => DB::table('questions')->where('lecon_id', $id)->whereNull('deleted_at')->orderBy('numero')->get(),
        ]);
    }

    public function modifierLecon(Request $request, int $id)
    {
        $this->trouver('lecons', $id);
        DB::table('lecons')->where('id', $id)->update($this->validerLecon($request));

        return back()->with('message', 'Leçon enregistrée.');
    }

    public function supprimerLecon(int $id)
    {
        $this->supprimer('lecons', $id);

        return redirect()->route('admin')->with('message', 'Leçon supprimée.');
    }

    public function creerQuestion(Request $request, int $id)
    {
        $this->trouver('lecons', $id);
        $donnees = $this->validerQuestion($request);
        $dernier = DB::table('questions')->where('lecon_id', $id)->max('numero');
        DB::table('questions')->insert($donnees + ['lecon_id' => $id, 'numero' => $dernier === null ? 0 : $dernier + 1]);

        return back()->with('message', 'Question ajoutée.');
    }

    public function modifierQuestion(Request $request, int $id)
    {
        $this->trouver('questions', $id);
        DB::table('questions')->where('id', $id)->update($this->validerQuestion($request));

        return back()->with('message', 'Question enregistrée.');
    }

    public function supprimerQuestion(int $id)
    {
        $this->supprimer('questions', $id);

        return back()->with('message', 'Question supprimée.');
    }

    public function creerDictee(Request $request)
    {
        $donnees = $request->validate(['phrase' => ['required', 'string', 'max:500']]);
        $dernier = DB::table('dictees')->max('numero');
        DB::table('dictees')->insert($donnees + ['numero' => $dernier === null ? 0 : $dernier + 1]);

        return back()->with('message', 'Dictée ajoutée.');
    }

    public function modifierDictee(Request $request, int $id)
    {
        $this->trouver('dictees', $id);
        DB::table('dictees')->where('id', $id)->update($request->validate(['phrase' => ['required', 'string', 'max:500']]));

        return back()->with('message', 'Dictée enregistrée.');
    }

    public function supprimerDictee(int $id)
    {
        $this->supprimer('dictees', $id);

        return back()->with('message', 'Dictée supprimée.');
    }

    private function trouver(string $table, int $id): object
    {
        return DB::table($table)->where('id', $id)->whereNull('deleted_at')->first() ?? abort(404);
    }

    private function supprimer(string $table, int $id): void
    {
        $this->trouver($table, $id);
        DB::table($table)->where('id', $id)->update(['deleted_at' => now()]);
    }

    private function validerLecon(Request $request): array
    {
        return $request->validate([
            'titre' => ['required', 'string', 'max:100'],
            'niveau' => ['required', Rule::in(self::NIVEAUX)],
            'texte' => ['required', 'string', 'max:5000'],
            'exemples' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    /** Un choix par ligne ; la première ligne est la bonne réponse. */
    private function validerQuestion(Request $request): array
    {
        $donnees = $request->validate([
            'enonce' => ['required', 'string', 'max:255'],
            'choix' => ['required', 'string', 'max:1000'],
            'explication' => ['nullable', 'string', 'max:500'],
        ]);

        $choix = array_values(array_filter(array_map('trim', preg_split('/\R/u', $donnees['choix'])), fn ($c) => $c !== ''));
        if (count($choix) < 2 || count($choix) > 6 || count(array_unique($choix)) !== count($choix) || max(array_map('mb_strlen', $choix)) > 200) {
            throw ValidationException::withMessages(['choix' => 'Indiquez de 2 à 6 réponses différentes, une par ligne (200 caractères au plus).']);
        }

        return ['choix' => json_encode($choix, JSON_UNESCAPED_UNICODE)] + $donnees;
    }
}
