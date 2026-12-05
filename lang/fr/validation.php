<?php

// Seules les règles utilisées par l'application.
return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'unique' => 'Cette valeur de :attribute est déjà utilisée.',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'between' => ['numeric' => 'Le champ :attribute doit être compris entre :min et :max.'],
    'min' => ['string' => 'Le champ :attribute doit contenir au moins :min caractères.'],
    'max' => ['string' => 'Le champ :attribute ne doit pas dépasser :max caractères.'],
    'current_password' => 'Le mot de passe actuel est incorrect.',
    'accepted' => 'Vous devez accepter les conditions d’utilisation.',
    'required_if' => 'Le champ :attribute est obligatoire.',
    'attributes' => ['mot_de_passe_actuel' => 'mot de passe actuel', 'mot_de_passe_suppression' => 'mot de passe','objectif' => 'objectif', 'name' => 'prénom','email' => 'e-mail', 'password' => 'mot de passe', 'reponse' => 'réponse', 'code' => 'code'],
];
