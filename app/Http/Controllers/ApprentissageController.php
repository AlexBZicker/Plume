<?php

namespace App\Http\Controllers;

use App\Support\Francais;
use App\Support\Securite;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ApprentissageController extends Controller
{
    public function accueil(Request $request)
    {
        $user = $request->user();
        $reponses = DB::table('reponses')->where('user_id', $user->id);

        $total = (clone $reponses)->count();
        $justes = (clone $reponses)->where('juste', true)->count();
        $aujourdhui = (clone $reponses)->where('juste', true)->where('created_at', '>=', today())->count();
        // jour => heure de la première réponse de ce jour, dans l'ordre chronologique
        $jours = (clone $reponses)->selectRaw('DATE(created_at) as jour, MIN(created_at) as premiere')
            ->groupByRaw('DATE(created_at)')->orderByRaw('DATE(created_at)')->pluck('premiere', 'jour');

        // La série reste valable tant que la journée en cours n'est pas terminée.
        $serie = 0;
        $jour = $jours->has(today()->toDateString()) ? today() : today()->subDay();
        while ($jours->has($jour->toDateString())) {
            $serie++;
            $jour = $jour->subDay();
        }

        // Date d'obtention (null = pas encore obtenu), déduite de l'historique : un badge reste acquis.
        $nieme = fn (int $n) => (clone $reponses)->where('juste', true)->orderBy('id')->skip($n - 1)->value('created_at');
        $badges = array_map(fn ($date) => $date ? Carbon::parse($date) : null, [
            'Premier pas' => $nieme(1),
            '50 bonnes réponses' => $nieme(50),
            '500 bonnes réponses' => $nieme(500),
            '3 jours de suite' => $this->dateSerie($jours->all(), 3),
            '30 jours de suite' => $this->dateSerie($jours->all(), 30),
        ]);

        return view('accueil', [
            'user' => $user, 'justes' => $justes, 'serie' => $serie, 'aujourdhui' => $aujourdhui,
            'reussite' => $total ? round(100 * $justes / $total) : 0,
            'aRevoir' => count($this->clesARevoir($user->id)),
            'badges' => $badges,
        ]);
    }

    public function objectif(Request $request)
    {
        $donnees = $request->validate(['objectif' => ['required', 'integer', 'between:1,200']]);
        $request->user()->forceFill($donnees)->save();
        Securite::alerter($request->user(), 'objectif modifié', "Votre objectif quotidien est maintenant de {$donnees['objectif']} bonnes réponses.");

        return back()->with('message', 'Objectif enregistré.');
    }

    /** Un point par question réussie et par jour, parmi les membres qui ont choisi de participer. */
    public function classement(Request $request)
    {
        $total = $request->query('periode') === 'toujours';
        $points = DB::table('reponses')->selectRaw('user_id, COUNT(DISTINCT cle, DATE(created_at)) as points')
            ->where('juste', true)
            ->when(! $total, fn ($q) => $q->where('created_at', '>=', now()->startOfWeek()))
            ->groupBy('user_id');

        $lignes = DB::table('users')->joinSub($points, 'p', 'p.user_id', '=', 'users.id')
            ->where('classement', true)->orderByDesc('points')->orderBy('users.id')
            ->get(['users.id', 'name', 'points']);

        // À égalité de points, même place.
        // Limite connue : tout le monde est chargé ; paginer en SQL (RANK) au-delà de quelques milliers de membres.
        $rang = 0;
        foreach ($lignes as $i => $ligne) {
            $rang = $i && $ligne->points === $lignes[$i - 1]->points ? $rang : $i + 1;
            $ligne->rang = $rang;
        }

        return view('classement', ['rangs' => $lignes, 'total' => $total, 'user' => $request->user()]);
    }

    public function lecon(Request $request, string $slug)
    {
        $lecon = config("cours.lecons.$slug") ?? abort(404);
        // Les numéros peuvent avoir des trous (questions supprimées).
        $numeros = array_keys($lecon['questions']);
        $i = abs($request->integer('q')) % count($numeros);

        return $this->exercice("g:$slug:{$numeros[$i]}", route('lecon', [$slug, 'q' => $i + 1]), $lecon);
    }

    public function conjugaison(Request $request)
    {
        $verbe = in_array($request->query('verbe'), Francais::verbes(), true) ? $request->query('verbe') : '';
        $temps = array_key_exists((string) $request->query('temps'), Francais::TEMPS) ? $request->query('temps') : '';
        // Après correction on réaffiche la question répondue, sinon on en tire une.
        $cle = session('resultat.cle') ?? implode(':', [
            'c',
            $verbe ?: collect(Francais::verbes())->random(),
            $temps ?: array_rand(Francais::TEMPS),
            random_int(0, 5),
        ]);

        return $this->exercice($cle, route('conjugaison', array_filter(compact('verbe', 'temps'))), null, compact('verbe', 'temps'));
    }

    public function dictee()
    {
        abort_if(! config('cours.dictees'), 404);
        $cle = session('resultat.cle') ?? 'd:'.array_rand(config('cours.dictees'));

        return $this->exercice($cle, route('dictee'));
    }

    public function revision(Request $request)
    {
        $cle = session('resultat.cle') ?? collect($this->clesARevoir($request->user()->id))->shuffle()->first();

        return $cle ? $this->exercice($cle, route('revision')) : view('exercice', ['question' => null]);
    }

    public function repondre(Request $request)
    {
        $donnees = $request->validate(['cle' => ['required', 'string', 'max:80'], 'reponse' => ['required', 'string', 'max:500']]);
        $question = Francais::question($donnees['cle']) ?? abort(404);
        $verdict = Francais::corriger($donnees['reponse'], $question['reponses']);
        // Dans un choix multiple (a / à), un accent faux est une vraie erreur.
        if ($question['type'] === 'g' && $verdict === 'accents') {
            $verdict = 'faux';
        }

        DB::table('reponses')->insert([
            'user_id' => $request->user()->id,
            'cle' => $donnees['cle'],
            'juste' => $verdict === 'juste',
            'created_at' => now(),
        ]);

        return back()->with('resultat', ['cle' => $donnees['cle'], 'verdict' => $verdict, 'saisie' => $donnees['reponse']]);
    }

    private function exercice(string $cle, string $suivante, ?array $lecon = null, ?array $filtres = null)
    {
        $question = Francais::question($cle) ?? abort(404);
        $resultat = session('resultat.cle') === $cle ? session('resultat') : null;

        $diagnostic = $question['type'] === 'c' && ($resultat['verdict'] ?? null) === 'faux'
            ? Francais::diagnostiquer($cle, $resultat['saisie'])
            : null;

        return view('exercice', compact('cle', 'question', 'resultat', 'diagnostic', 'suivante', 'lecon', 'filtres'));
    }

    /** Moment où une série de $longueur jours a été atteinte pour la première fois. */
    private function dateSerie(array $jours, int $longueur): ?string
    {
        $suite = 0;
        $veille = null;
        foreach ($jours as $jour => $premiere) {
            $suite = $veille === Carbon::parse($jour)->subDay()->toDateString() ? $suite + 1 : 1;
            if ($suite === $longueur) {
                return $premiere;
            }
            $veille = $jour;
        }

        return null;
    }

    /** Questions dont la dernière réponse est fausse. */
    private function clesARevoir(int $userId): array
    {
        $dernieres = DB::table('reponses')->selectRaw('MAX(id)')->where('user_id', $userId)->groupBy('cle');

        return DB::table('reponses')->whereIn('id', $dernieres)->where('juste', false)->pluck('cle')
            // Ignore les questions retirées du contenu depuis la réponse.
            ->filter(fn ($cle) => Francais::question($cle))->values()->all();
    }
}
