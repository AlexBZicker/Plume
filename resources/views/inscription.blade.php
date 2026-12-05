@extends('layout')

@section('contenu')
    <img class="banniere" src="{{ asset('images/banniere.jpg') }}" alt="Plume, mieux écrire le français : grammaire, orthographe, conjugaison, dictée" width="1200" height="400">
    <h1 class="etroit">Créer un compte</h1>
    <form method="post" action="{{ route('inscription') }}" class="carte formulaire">
        @csrf
        <label>Prénom ou pseudo <input type="text" name="name" value="{{ old('name') }}" required maxlength="60"></label>
        <label>E-mail <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
        <label>Mot de passe (8 caractères minimum) <input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
        <label>Confirmation <input type="password" name="password_confirmation" required autocomplete="new-password"></label>
        <label><input type="checkbox" name="conditions" value="1" required @checked(old('conditions'))> J’accepte les <a href="{{ route('cgu') }}" target="_blank">conditions d’utilisation</a> et j’ai lu la <a href="{{ route('confidentialite') }}" target="_blank">politique de confidentialité</a></label>
        <button class="principal">Commencer</button>
    </form>
    <p class="etroit">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
@endsection
