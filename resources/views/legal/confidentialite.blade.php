@extends('layout')

@section('contenu')
    <h1>Confidentialité</h1>
    <article class="legal">
        <h2>Responsable du traitement</h2>
        <p>{{ config('legal.editeur') }}, {{ config('legal.adresse') }}. Contact : {{ config('legal.contact') }}</p>

        <h2>Données, raisons et durées</h2>
        <ul>
            <li><strong>Compte</strong> (pseudo, e-mail, mot de passe haché, objectif, préférences) : fournir le service (exécution du contrat), jusqu’à la suppression du compte.</li>
            <li><strong>Réponses aux exercices</strong> : progression, révision, badges et classement (exécution du contrat), jusqu’à la suppression du compte.</li>
            <li><strong>Connexions</strong> (date, adresse IP, navigateur et système) : sécurité du compte (intérêt légitime), 90 jours.</li>
            <li><strong>Sessions en cours</strong> (adresse IP, navigateur) : vous garder connecté ; elles expirent après inactivité.</li>
            <li><strong>Double authentification</strong> (secret chiffré, codes de secours hachés) : si vous l’activez, jusqu’à sa désactivation.</li>
            <li><strong>Classement</strong> (pseudo et points visibles des membres) : avec votre consentement, retirable à tout moment.</li>
            <li><strong>Rappel quotidien</strong> par e-mail : avec votre consentement, désactivé par défaut.</li>
        </ul>
        <p>Les e-mails de sécurité (connexion, modification du compte) font partie du service.</p>

        <h2>Destinataires</h2>
        <p>L’éditeur et ses prestataires techniques (hébergement, base de données, envoi d’e-mails). Aucune donnée n’est vendue ni utilisée pour de la publicité.</p>

        <h2>Cookies</h2>
        <p>Uniquement des cookies nécessaires : session, protection des formulaires et « rester connecté ». Les réglages de son et de voix restent sur votre appareil. Aucun cookie publicitaire ni de mesure d’audience : aucun bandeau de consentement n’est donc requis.</p>
        <p>La lecture des dictées utilise la voix de votre navigateur ; certaines voix peuvent transmettre le texte à leur fournisseur.</p>

        <h2>Vos droits</h2>
        <p>Accès, rectification, effacement, portabilité, limitation et opposition. Depuis votre profil, vous pouvez corriger vos informations, télécharger vos données et supprimer votre compte. Pour le reste, écrivez à {{ config('legal.contact') }}. Vous pouvez aussi saisir la CNIL (<a href="https://www.cnil.fr" rel="noopener">cnil.fr</a>).</p>
        <p class="doux">Dernière mise à jour : {{ config('legal.mise_a_jour') }}</p>
    </article>
@endsection
