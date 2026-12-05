@extends('layout')

@section('contenu')
    <p><a class="retour" href="{{ route('admin') }}"><span aria-hidden="true">←</span> Retour à l’administration</a></p>
    <h1>{{ $lecon->titre }}</h1>
    @if (session('message'))<p class="juste" role="status">{{ session('message') }}</p>@endif

    <div class="carte">
        <form method="post" action="{{ route('admin.lecon', $lecon->id) }}" class="saisie">
            @csrf @method('put')
            <label>Titre <input name="titre" value="{{ $lecon->titre }}" required maxlength="100"></label>
            <label>Niveau <select name="niveau">@foreach (\App\Http\Controllers\AdminController::NIVEAUX as $n)<option @selected($lecon->niveau === $n)>{{ $n }}</option>@endforeach</select></label>
            <label>Explication (un paragraphe par ligne) <textarea name="texte" rows="4" required>{{ $lecon->texte }}</textarea></label>
            <label>Exemples (un par ligne) <textarea name="exemples" rows="3">{{ $lecon->exemples }}</textarea></label>
            <button class="principal">Enregistrer la leçon</button>
        </form>
    </div>

    <h2>Questions ({{ $questions->count() }})</h2>
    <p class="doux">Une réponse par ligne : la première est la bonne. Elles sont mélangées à l’affichage.</p>
    @foreach ($questions as $q)
        <div class="carte">
            <form method="post" action="{{ route('admin.question', $q->id) }}" class="saisie">
                @csrf @method('put')
                <label>Question <input name="enonce" value="{{ $q->enonce }}" required maxlength="255"></label>
                <label>Réponses <textarea name="choix" rows="3" required>{{ implode("\n", json_decode($q->choix, true)) }}</textarea></label>
                <label>Explication <input name="explication" value="{{ $q->explication }}" maxlength="500"></label>
                <button>Enregistrer</button>
            </form>
            <form method="post" action="{{ route('admin.question', $q->id) }}" onsubmit="return confirm('Supprimer cette question ?')" class="ligne">
                @csrf @method('delete')
                <button>🗑️ Supprimer la question</button>
            </form>
        </div>
    @endforeach

    <div class="carte marge">
        <strong>➕ Nouvelle question</strong>
        <form method="post" action="{{ route('admin.questions', $lecon->id) }}" class="saisie">
            @csrf
            <label>Question (___ pour le trou) <input name="enonce" required maxlength="255"></label>
            <label>Réponses <textarea name="choix" rows="3" required></textarea></label>
            <label>Explication <input name="explication" maxlength="500"></label>
            <button class="principal">Ajouter la question</button>
        </form>
    </div>

    <form method="post" action="{{ route('admin.lecon', $lecon->id) }}" onsubmit="return confirm('Supprimer toute la leçon ?')">
        @csrf @method('delete')
        <button>🗑️ Supprimer la leçon</button>
    </form>
@endsection
