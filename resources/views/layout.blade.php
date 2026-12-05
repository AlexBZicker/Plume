<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @php
        $page = [
            'login' => 'Connexion', 'inscription' => 'Créer un compte', 'accueil' => 'Mon espace', 'cours' => 'Mini-cours',
            'lecon' => 'Leçon', 'conjugaison' => 'Conjugaison', 'dictee' => 'Dictée', 'revision' => 'Révision', 'profil' => 'Mon profil', 'classement' => 'Classement',
            'mentions' => 'Mentions légales', 'cgu' => 'Conditions d’utilisation', 'confidentialite' => 'Confidentialité',
            'securite' => 'Sécurité', 'a2f' => 'Vérification', 'oubli' => 'Mot de passe oublié','reinitialisation' => 'Nouveau mot de passe',
        ][request()->route()?->getName()] ?? null;
        $titre = $page ? "$page — Plume" : 'Plume — mieux écrire le français';
        $description = 'Plume aide à mieux écrire le français : mini-cours de grammaire et d’orthographe, conjugaison, dictées et révision des erreurs.';
    @endphp
    <title>{{ $titre }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    {{-- Les pages d'un compte n'ont rien à faire dans les moteurs de recherche. --}}
    <meta name="robots" content="{{ auth()->check() ? 'noindex, nofollow' : 'index, follow' }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Plume">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="{{ $titre }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/partage.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Plume, mieux écrire le français : une ardoise avec une plume dessinée à la craie">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" href="{{ asset('images/icone-192.png') }}" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#1f2225">
    <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ filemtime(public_path('style.css')) }}">
</head>
<body>
    <header>
        <a class="logo" href="{{ route('accueil') }}"><img src="{{ asset('images/logo.png') }}" alt="" width="36" height="36"> Plume</a>
        @auth
            <nav aria-label="Principale">
                @foreach ([
                    ['accueil', '🏠', 'Espace'], ['cours', '📚', 'Cours'], ['conjugaison', '✏️', 'Conjugaison'],
                    ['dictee', '🎧', 'Dictée'], ['revision', '🔁', 'Révision'], ['classement', '🏆', 'Classement'],
                ] as [$route, $icone, $nom])
                    <a href="{{ route($route) }}" @if (request()->routeIs($route) || ($route === 'cours' && request()->routeIs('lecon'))) aria-current="page" @endif>
                        <span aria-hidden="true">{{ $icone }}</span>{{ $nom }}
                    </a>
                @endforeach
            </nav>
            <div class="actions">
                @can('admin')<a class="bouton" href="{{ route('admin') }}" aria-label="Administration">⚙️</a>@endcan
                <a class="bouton" href="{{ route('profil') }}" aria-label="Mon profil" @if (request()->routeIs('profil')) aria-current="page" @endif>👤</a>
                <button type="button" id="son" aria-label="Sons">🔊</button>
                <form method="post" action="{{ route('deconnexion') }}">@csrf <button>Quitter</button></form>
            </div>
        @endauth
    </header>
    <main>
        {{-- La date du jour, comme au tableau de la classe --}}
        <p class="date"><time datetime="{{ today()->toDateString() }}">{{ today()->translatedFormat('l j F Y') }}</time></p>
        @if ($errors->any())
            <div class="carte faux" role="alert">
                @foreach ($errors->all() as $erreur)<div>{{ $erreur }}</div>@endforeach
            </div>
        @endif
        @yield('contenu')
    </main>
    <footer>
        <span>© {{ today()->year }} Plume. Tous droits réservés.</span>
        <a href="{{ route('mentions') }}">Mentions légales</a>
        <a href="{{ route('cgu') }}">Conditions d’utilisation</a>
        <a href="{{ route('confidentialite') }}">Confidentialité et cookies</a>
    </footer>
    <script src="{{ asset('app.js') }}?v={{ filemtime(public_path('app.js')) }}"></script>
</body>
</html>
