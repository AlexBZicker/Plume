@extends('layout')

@section('contenu')
    <h1 class="etroit">Nouveau mot de passe</h1>

    <form method="post" action="{{ route('reinitialiser') }}" class="carte formulaire">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label>E-mail <input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email"></label>
        <label>Nouveau (8 caractères minimum) <input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
        <label>Confirmation <input type="password" name="password_confirmation" required autocomplete="new-password"></label>
        <button class="principal">Enregistrer</button>
    </form>
@endsection
