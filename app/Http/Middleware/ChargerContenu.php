<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Remplace config('cours') par le contenu de la base : le reste du code ne change pas. */
class ChargerContenu
{
    public function handle(Request $request, Closure $next)
    {
        $questions = DB::table('questions')->whereNull('deleted_at')->orderBy('numero')->get()->groupBy('lecon_id');
        $lignes = fn (?string $texte) => preg_split('/\R/u', trim((string) $texte), -1, PREG_SPLIT_NO_EMPTY);

        $lecons = [];
        foreach (DB::table('lecons')->whereNull('deleted_at')->orderBy('id')->get() as $lecon) {
            // Une leçon sans question n'est pas encore montrée aux élèves.
            if (! isset($questions[$lecon->id])) {
                continue;
            }
            $lecons[$lecon->slug] = [
                'titre' => $lecon->titre,
                'niveau' => $lecon->niveau,
                'texte' => $lignes($lecon->texte),
                'exemples' => $lignes($lecon->exemples),
                'questions' => $questions[$lecon->id]->mapWithKeys(fn ($q) => [$q->numero => [
                    'q' => $q->enonce, 'c' => json_decode($q->choix, true), 'e' => $q->explication,
                ]])->all(),
            ];
        }

        config(['cours' => [
            'lecons' => $lecons,
            'dictees' => DB::table('dictees')->whereNull('deleted_at')->orderBy('numero')->pluck('phrase', 'numero')->all(),
        ]]);

        return $next($request);
    }
}
