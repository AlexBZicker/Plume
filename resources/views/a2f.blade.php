@extends('layout')

@section('contenu')
    <h1 class="etroit">Vérification</h1>
    <form method="post" action="{{ route('a2f') }}" class="carte formulaire">
        @csrf
        <label>Code à 6 chiffres de votre application, ou code de secours
            <input type="text" name="code" required maxlength="20" autofocus autocomplete="one-time-code">
        </label>
        <button class="principal">Valider</button>
    </form>
    <p class="etroit"><a href="{{ route('login') }}">Retour à la connexion</a></p>
@endsection
