@extends('layout')

@section('contenu')
    <h1>Mini-cours</h1>
    <p class="doux">💾 Arrêtez les cours ou la conjugaison quand vous voulez : tout est sauvegardé après chaque réponse envoyée.</p>
    @foreach (collect(config('cours.lecons'))->groupBy('niveau', true)->sortBy(fn ($l, $niveau) => array_search($niveau, ['Débutant', 'Intermédiaire', 'Avancé'])) as $niveau => $lecons)
        <h2>{{ $niveau }}</h2>
        <div class="grille">
            @foreach ($lecons as $slug => $lecon)
                <a class="carte marge" href="{{ route('lecon', $slug) }}">
                    <strong>{{ $lecon['titre'] }}</strong>
                    <div class="doux">{{ count($lecon['questions']) }} questions</div>
                </a>
            @endforeach
        </div>
    @endforeach
@endsection
