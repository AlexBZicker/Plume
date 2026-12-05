@extends('layout')

@section('contenu')
    <p><a class="retour" href="{{ route('accueil') }}"><span aria-hidden="true">←</span> Retour à mon espace</a></p>
    <h1>Administration</h1>
    @if (session('message'))<p class="juste" role="status">{{ session('message') }}</p>@endif

    <h2>Leçons</h2>
    <div class="grille">
        @foreach ($lecons as $lecon)
            <a class="carte" href="{{ route('admin.lecon', $lecon->id) }}">
                <strong>{{ $lecon->titre }}</strong>
                <div class="doux">{{ $lecon->niveau }}</div>
            </a>
        @endforeach
    </div>

    <details class="carte">
        <summary>➕ Nouvelle leçon</summary>
        <form method="post" action="{{ route('admin.lecons') }}" class="saisie">
            @csrf
            <label>Titre <input name="titre" value="{{ old('titre') }}" required maxlength="100"></label>
            <label>Niveau <select name="niveau">@foreach (\App\Http\Controllers\AdminController::NIVEAUX as $n)<option @selected(old('niveau') === $n)>{{ $n }}</option>@endforeach</select></label>
            <label>Explication (un paragraphe par ligne) <textarea name="texte" rows="4" required>{{ old('texte') }}</textarea></label>
            <label>Exemples (un par ligne) <textarea name="exemples" rows="3">{{ old('exemples') }}</textarea></label>
            <button class="principal">Créer la leçon</button>
        </form>
    </details>

    <h2>Dictées</h2>
    @foreach ($dictees as $dictee)
        <div class="carte">
            <form method="post" action="{{ route('admin.dictee', $dictee->id) }}" class="ligne">
                @csrf @method('put')
                <input type="text" name="phrase" value="{{ $dictee->phrase }}" required maxlength="500" aria-label="Phrase de la dictée">
                <button>Enregistrer</button>
            </form>
            <form method="post" action="{{ route('admin.dictee', $dictee->id) }}" onsubmit="return confirm('Supprimer cette dictée ?')">
                @csrf @method('delete')
                <button>🗑️ Supprimer</button>
            </form>
        </div>
    @endforeach
    <form method="post" action="{{ route('admin.dictees') }}" class="ligne">
        @csrf
        <input type="text" name="phrase" required maxlength="500" placeholder="Nouvelle phrase à dicter" aria-label="Nouvelle phrase">
        <button class="principal">Ajouter</button>
    </form>
@endsection
