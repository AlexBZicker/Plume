@extends('layout')

@section('contenu')
    <h1>Mentions légales</h1>
    <article class="legal">
        <h2>Éditeur du site</h2>
        <p>{{ config('legal.editeur') }}<br>
            @if (config('legal.statut')){{ config('legal.statut') }}<br>@endif
            @if (config('legal.siret'))SIRET : {{ config('legal.siret') }}<br>@endif
            @if (config('legal.tva')){{ config('legal.tva') }}<br>@endif
            {{ config('legal.adresse') }}<br>Contact : {{ config('legal.contact') }}</p>
        <p>Directeur de la publication : {{ config('legal.directeur') }}</p>

        <h2>Hébergement</h2>
        <p>{{ config('legal.hebergeur') }}</p>

        <h2>Propriété intellectuelle</h2>
        <p>Les textes, exercices, illustrations et le logo de Plume sont protégés. Toute reproduction sans autorisation écrite de l’éditeur est interdite.</p>
        <p>Les polices Caveat et Patrick Hand sont distribuées sous licence SIL Open Font License.</p>

        <h2>Données personnelles</h2>
        <p>Voir la <a href="{{ route('confidentialite') }}">politique de confidentialité</a>.</p>
        <p class="doux">Dernière mise à jour : {{ config('legal.mise_a_jour') }}</p>
    </article>
@endsection
