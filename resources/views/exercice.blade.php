@extends('layout')

@section('contenu')
    @if (! $question)
        <h1>Révision</h1>
        <p class="carte">Rien à revoir pour le moment. Les questions ratées apparaîtront ici.</p>
    @else
        <h1>{{ $lecon['titre'] ?? ['g' => 'Grammaire', 'c' => 'Conjugaison', 'd' => 'Dictée'][$question['type']] }}</h1>
        @if ($question['type'] !== 'd')
            <p class="doux">💾 Vous pouvez vous arrêter à tout moment : chaque réponse envoyée est enregistrée immédiatement.</p>
        @endif
        <div @class(['deux-colonnes' => isset($lecon)])>
        @isset($lecon)
            <div class="carte marge">
                @foreach ($lecon['texte'] as $ligne)<p>{{ $ligne }}</p>@endforeach
                <ul>@foreach ($lecon['exemples'] as $exemple)<li><em>{{ $exemple }}</em></li>@endforeach</ul>
            </div>
        @endisset

        @isset($filtres)
            <form method="get" class="ligne filtres">
                <select name="verbe" aria-label="Verbe">
                    <option value="">Tous les verbes</option>
                    @foreach (\App\Support\Francais::verbes() as $v)<option @selected($v === $filtres['verbe'])>{{ $v }}</option>@endforeach
                </select>
                <select name="temps" aria-label="Temps">
                    <option value="">Tous les temps</option>
                    @foreach (\App\Support\Francais::TEMPS as $id => $nom)<option value="{{ $id }}" @selected($id === $filtres['temps'])>{{ $nom }}</option>@endforeach
                </select>
                <button>Filtrer</button>
            </form>
        @endisset

        <div class="carte">
            <p class="enonce">{{ $question['enonce'] }}</p>

            @if ($question['type'] === 'd')
                <div class="ligne" data-phrase="{{ $question['phrase'] }}">
                    <button type="button" class="ecouter" data-vitesse="0.9">🔊 Écouter</button>
                    <button type="button" class="ecouter" data-vitesse="0.6">🐢 Lentement</button>
                </div>
            @endif

            @if ($resultat)
                @php($sujet = $question['sujet'] ?? '')
                <p>Votre réponse : {{ $sujet }}{{ $sujet && ! str_ends_with($sujet, "'") ? ' ' : '' }}{{ $resultat['saisie'] }}</p>
                <p role="status" data-verdict="{{ $resultat['verdict'] }}" class="{{ $resultat['verdict'] === 'juste' ? 'juste' : 'faux' }}">
                    @if ($resultat['verdict'] === 'juste') Bravo, c’est juste !
                    @else
                        {{ $resultat['verdict'] === 'accents' ? 'Presque : vérifiez les accents.' : 'Ce n’est pas ça.' }}
                        Réponse : <strong>{{ $question['reponses'][0] }}</strong>
                    @endif
                </p>
                @isset($diagnostic)<p>{{ $diagnostic }}</p>@endisset
                @if ($question['explication'])<p>{{ $question['explication'] }}</p>@endif
                <a class="suivante" href="{{ $suivante }}">Question suivante →</a>
            @else
                <form method="post" action="{{ route('repondre') }}" class="reponse {{ $question['type'] === 'g' ? 'choix' : 'ligne' }}">
                    @csrf
                    <input type="hidden" name="cle" value="{{ $cle }}">
                    @if ($question['type'] === 'g')
                        @foreach (collect($question['choix'])->shuffle() as $choix)
                            <button name="reponse" value="{{ $choix }}">{{ $choix }}</button>
                        @endforeach
                    @else
                        @isset($question['sujet'])<span>{{ $question['sujet'] }}</span>@endisset
                        <input type="text" name="reponse" required maxlength="500" autofocus autocomplete="off" autocapitalize="off" spellcheck="false" aria-label="Votre réponse">
                        <button class="principal">Vérifier</button>
                    @endif
                </form>
            @endif
        </div>
        </div>
    @endif
@endsection
