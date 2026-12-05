@extends('layout')

@section('contenu')
    <h1 class="etroit">Mot de passe oublié</h1>
    @if (session('message'))<p class="juste etroit" role="status">{{ session('message') }}</p>@endif

    <form method="post" action="{{ route('oubli') }}" class="carte formulaire">
        @csrf
        <label>E-mail de votre compte <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
        <button class="principal">Recevoir le lien</button>
    </form>
    <p class="etroit"><a href="{{ route('login') }}">Retour à la connexion</a></p>
@endsection
