@extends('layout')

@section('contenu')
    <p><a class="retour" href="{{ route('profil') }}"><span aria-hidden="true">←</span> Retour à mon profil</a></p>
    <h1>Sécurité</h1>
    @if (session('message'))<p class="juste" role="status">{{ session('message') }}</p>@endif

    <div class="grille">
        <section class="carte">
            <h2>Double authentification (A2F)</h2>
            @if (session('secours'))
                <p class="juste">A2F activée.</p>
                <p><strong>Notez ces codes de secours maintenant</strong> : ils ne seront plus affichés. Chacun sert une fois, si vous perdez votre téléphone.</p>
                <ul class="codes">@foreach (session('secours') as $code)<li>{{ $code }}</li>@endforeach</ul>
            @endif

            @if ($user->a2f_secret)
                <p>✅ Activée.</p>
                <form method="post" action="{{ route('a2f.desactiver') }}" class="saisie">
                    @csrf @method('delete')
                    <label>Mot de passe actuel <input type="password" name="mot_de_passe_actuel" required autocomplete="current-password"></label>
                    <button>Désactiver l’A2F</button>
                </form>
            @elseif ($secret)
                <p>1. Dans votre application d’authentification, ajoutez un compte avec cette clé :</p>
                <p class="codes">{{ trim(chunk_split($secret, 4, ' ')) }}</p>
                <p>Sur téléphone : <a href="{{ $lien }}">ouvrir directement dans l’application</a>.</p>
                <form method="post" action="{{ route('a2f.activer') }}" class="saisie">
                    @csrf
                    <label>2. Saisissez le code à 6 chiffres <input type="text" name="code" required inputmode="numeric" autocomplete="one-time-code" maxlength="20"></label>
                    <button class="principal">Activer</button>
                </form>
            @else
                <p>Un code de votre téléphone sera demandé en plus du mot de passe.</p>
                <form method="post" action="{{ route('a2f.preparer') }}" class="saisie">
                    @csrf
                    <label>Mot de passe actuel <input type="password" name="mot_de_passe_actuel" required autocomplete="current-password"></label>
                    <button class="principal">Configurer</button>
                </form>
            @endif
        </section>

        <section class="carte">
            <h2>Appareils connectés</h2>
            @foreach ($appareils as $a)
                <div class="carte">
                    <strong>{{ $a->appareil }}</strong>@if ($a->courant) <span class="juste">cet appareil</span>@endif
                    <div class="doux">{{ $a->ip }} · actif le {{ $a->vu->format('d/m/Y à H:i') }}</div>
                    @unless ($a->courant)
                        <form method="post" action="{{ route('appareils') }}">
                            @csrf @method('delete')
                            <input type="hidden" name="cle" value="{{ $a->cle }}">
                            <button>Déconnecter</button>
                        </form>
                    @endunless
                </div>
            @endforeach
            <form method="post" action="{{ route('appareils') }}">
                @csrf @method('delete')
                <button>Déconnecter tous les autres</button>
            </form>
        </section>

        <section class="carte">
            <h2>Historique des connexions</h2>
            @forelse ($connexions as $c)
                <div class="carte">
                    {{ \Illuminate\Support\Carbon::parse($c->created_at)->format('d/m/Y à H:i') }}
                    <div class="doux">{{ $c->appareil }} · {{ $c->ip }}</div>
                </div>
            @empty
                <p>Aucune connexion enregistrée pour le moment.</p>
            @endforelse
        </section>
    </div>
@endsection
