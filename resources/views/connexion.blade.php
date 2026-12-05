@extends('layout')

@section('contenu')
    <img class="banniere" src="{{ asset('images/banniere.jpg') }}" alt="Plume, mieux écrire le français : grammaire, orthographe, conjugaison, dictée" width="1200" height="400">
    <h1 class="etroit">Connexion</h1>
    @if (session('message'))<p class="juste etroit" role="status">{{ session('message') }}</p>@endif
    <form method="post" action="{{ route('login') }}" class="carte formulaire">
        @csrf
        <label>E-mail <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
        <label>Mot de passe <input type="password" name="password" required autocomplete="current-password"></label>
        <label><input type="checkbox" name="souvenir" value="1"> Rester connecté</label>
        <button class="principal">Se connecter</button>
    </form>
    <p class="etroit"><a href="{{ route('oubli') }}">Mot de passe oublié ?</a></p>
    <p class="etroit">Pas encore de compte ? <a href="{{ route('inscription') }}">Créer un compte</a></p>
@endsection
