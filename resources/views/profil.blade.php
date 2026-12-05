@extends('layout')

@section('contenu')
    <h1>Mon profil</h1>
    @if ($user->created_at)<p class="doux">Membre depuis le {{ $user->created_at->translatedFormat('j F Y') }}</p>@endif
    @if (session('message'))<p class="juste" role="status">{{ session('message') }}</p>@endif

    <p style="text-align: center"><a class="bouton" href="{{ route('securite') }}">🔒 Sécurité : A2F, appareils, connexions</a></p>

    <div class="grille">
        <section class="carte">
            <h2>Mes informations</h2>
            <form method="post" action="{{ route('profil') }}" class="saisie">
                @csrf @method('put')
                <label>Pseudo <input name="name" value="{{ old('name', $user->name) }}" required maxlength="60" autocomplete="nickname"></label>
                <label>E-mail <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email"></label>
                <label>Mot de passe actuel (pour changer d’e-mail) <input type="password" name="mot_de_passe_actuel" autocomplete="current-password"></label>
                <button class="principal">Enregistrer</button>
            </form>
        </section>

        <section class="carte">
            <h2>Mot de passe</h2>
            <form method="post" action="{{ route('profil.mot-de-passe') }}" class="saisie">
                @csrf @method('put')
                <label>Mot de passe actuel <input type="password" name="mot_de_passe_actuel" required autocomplete="current-password"></label>
                <label>Nouveau (8 caractères minimum) <input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
                <label>Confirmation <input type="password" name="password_confirmation" required autocomplete="new-password"></label>
                <button class="principal">Changer</button>
            </form>
        </section>

        <section class="carte">
            <h2>Mon objectif</h2>
            <form method="post" action="{{ route('objectif') }}" class="saisie">
                @csrf
                <label>Bonnes réponses par jour <input type="number" name="objectif" min="1" max="200" value="{{ $user->objectif }}" required></label>
                <button class="principal">Enregistrer</button>
            </form>
            <form method="post" action="{{ route('profil.rappel') }}" class="saisie">
                @csrf @method('put')
                <label><input type="checkbox" name="rappel" value="1" @checked($user->rappel)> M’envoyer un e-mail à 18 h si mon objectif n’est pas atteint</label>
                <button>Enregistrer le rappel</button>
            </form>
        </section>

        <section class="carte">
            <h2>Son et dictée</h2>
            <div class="saisie">
                <label><input type="checkbox" id="son-profil"> Jouer les sons</label>
                <label>Voix de la dictée <select id="voix"><option value="">Voix par défaut</option></select></label>
                <label>Vitesse de lecture <select id="vitesse">
                    <option value="0.75">Posée</option>
                    <option value="0.9">Normale</option>
                    <option value="1.05">Rapide</option>
                </select></label>
                <button type="button" id="essai-voix">🔊 Écouter un essai</button>
                <p class="doux">Ces réglages sont enregistrés sur cet appareil.</p>
            </div>
        </section>

        <section class="carte">
            <h2>Mes données</h2>
            <p><a class="bouton" href="{{ route('profil.donnees') }}" download>Télécharger mes données</a></p>
            <details>
                <summary>Supprimer mon compte</summary>
                <form method="post" action="{{ route('profil') }}" class="saisie" onsubmit="return confirm('Supprimer définitivement votre compte et toute votre progression ?')">
                    @csrf @method('delete')
                    <p class="faux">Votre compte et toute votre progression seront effacés. C’est définitif.</p>
                    <label>Mot de passe <input type="password" name="mot_de_passe_suppression" required autocomplete="current-password"></label>
                    <button>Supprimer définitivement</button>
                </form>
            </details>
        </section>
    </div>
@endsection
