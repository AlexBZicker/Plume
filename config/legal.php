<?php

// Informations obligatoires des pages légales : à renseigner dans le .env avant la mise en ligne.
return [
    'editeur' => env('LEGAL_EDITEUR') ?: '[à compléter : nom ou raison sociale]',
    'statut' => env('LEGAL_STATUT'),
    'siret' => env('LEGAL_SIRET'),
    'tva' => env('LEGAL_TVA'),
    'adresse' => env('LEGAL_ADRESSE') ?: '[à compléter : adresse postale]',
    'contact' => env('LEGAL_CONTACT') ?: '[à compléter : e-mail de contact]',
    'directeur' => env('LEGAL_DIRECTEUR') ?: '[à compléter : directeur de la publication]',
    'hebergeur' => env('LEGAL_HEBERGEUR') ?: '[à compléter : nom, adresse et téléphone de l’hébergeur]',
    'mise_a_jour' => '5 décembre 2026',
];
