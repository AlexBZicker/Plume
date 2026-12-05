@extends('layout')

@section('contenu')
    <h1>Conditions d’utilisation</h1>
    <article class="legal">
        <h2>1. Objet</h2>
        <p>Plume, édité par {{ config('legal.editeur') }}, aide à mieux écrire le français : mini-cours, conjugaison, dictées et révision. Créer un compte vaut acceptation des présentes conditions.</p>

        <h2>2. Gratuité</h2>
        <p>Le service est gratuit. Rien n’y est vendu et aucun moyen de paiement n’est demandé : il n’y a donc pas de conditions de vente. Si une offre payante était créée, des conditions de vente vous seraient présentées avant tout achat.</p>

        <h2>3. Compte</h2>
        <p>Vous fournissez une adresse e-mail valide, gardez votre mot de passe secret et signalez tout usage suspect. Avant 15 ans, l’accord d’un parent ou responsable légal est nécessaire. Vous pouvez supprimer votre compte à tout moment depuis votre profil.</p>

        <h2>4. Règles de conduite</h2>
        <p>Le pseudo ne doit être ni injurieux, ni discriminatoire, ni usurper l’identité d’autrui. Il est interdit d’automatiser les réponses, de fausser le classement ou de perturber le service. L’éditeur peut retirer un pseudo ou fermer un compte qui ne respecte pas ces règles.</p>

        <h2>5. Classement</h2>
        <p>La participation est facultative. En l’activant, vous rendez votre pseudo et vos points visibles des autres membres. Le classement est un jeu, sans récompense.</p>

        <h2>6. Disponibilité et responsabilité</h2>
        <p>Le service est fourni en l’état, sans garantie de disponibilité permanente ni de résultat scolaire. Malgré le soin apporté, un contenu peut contenir une erreur : merci de la signaler à {{ config('legal.contact') }}.</p>

        <h2>7. Modifications et droit applicable</h2>
        <p>Ces conditions peuvent évoluer ; la date ci-dessous indique la version en vigueur. Elles sont soumises au droit français. En cas de litige, contactez d’abord l’éditeur pour chercher une solution amiable.</p>
        <p class="doux">Dernière mise à jour : {{ config('legal.mise_a_jour') }}</p>
    </article>
@endsection
