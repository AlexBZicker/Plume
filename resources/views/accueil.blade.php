@extends('layout')

@section('contenu')
    <h1>Bonjour {{ $user->name }},</h1>

    <div class="tableau">
    <div>
    <section class="carte objectif">
        <p class="grand">Aujourd’hui : <strong>{{ $aujourdhui }} / {{ $user->objectif }}</strong> bonnes réponses</p>
        {{-- 10 étoiles au plus : au-delà, chacune vaut plusieurs bonnes réponses. --}}
        @php
            $etoiles = max(1, min($user->objectif, 10));
            $pleines = min($etoiles, intdiv($aujourdhui * $etoiles, max(1, $user->objectif)));
        @endphp
        <div class="etoiles" role="img" aria-label="Progression du jour : {{ $aujourdhui }} sur {{ $user->objectif }}">
            @for ($i = 0; $i < $etoiles; $i++)<span @class(['pleine' => $i < $pleines]) style="--i: {{ $i }}">{{ $i < $pleines ? '★' : '☆' }}</span>@endfor
        </div>
        @if ($aujourdhui >= $user->objectif) <p class="juste">Objectif atteint, bravo !</p> @endif
    </section>

    <div class="bilan">
        <div><span class="chiffre">{{ $serie }}</span> jour(s) de suite</div>
        <div><span class="chiffre">{{ $justes }}</span> bonnes réponses</div>
        <div><span class="chiffre">{{ $reussite }} %</span> de réussite</div>
        <a href="{{ route('revision') }}"><span class="chiffre">{{ $aRevoir }}</span> à revoir</a>
    </div>

    </div>

    <div>
    <h2>S’entraîner</h2>
    <div class="liste">
        <a class="carte" href="{{ route('cours') }}"><strong>Mini-cours</strong><div class="doux">{{ count(config('cours.lecons')) }} leçons de grammaire et d’orthographe</div></a>
        <a class="carte" href="{{ route('conjugaison') }}"><strong>Conjugaison</strong><div class="doux">{{ count(\App\Support\Francais::TEMPS) }} temps à pratiquer</div></a>
        <a class="carte" href="{{ route('dictee') }}"><strong>Dictée</strong><div class="doux">Écoutez, puis écrivez</div></a>
    </div>

    </div>

    <div>
    <h2>Badges</h2>
    <div class="bilan">
        @foreach ($badges as $nom => $date)
            <div class="{{ $date ? 'badge' : 'verrou' }}">
                {{ $date ? '🏅' : '🔒' }} {{ $nom }}
                @if ($date)
                    <div class="doux">Obtenu le <time datetime="{{ $date->toIso8601String() }}">{{ $date->format('d/m/Y à H:i') }}</time></div>
                @endif
            </div>
        @endforeach
    </div>
    </div>
    </div>
@endsection
