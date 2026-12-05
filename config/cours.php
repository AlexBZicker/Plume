<?php

// q = question, c = choix (le premier est le bon), e = explication.
// Les clés des leçons et l'ordre des questions sont enregistrés en base : ajouter à la fin.
return [
    'lecons' => [
        'a-a' => [
            'titre' => 'a ou à ?', 'niveau' => 'Débutant',
            'texte' => ['« a » est le verbe avoir. On peut le remplacer par « avait ».', '« à » est une préposition : le remplacement par « avait » ne marche pas.'],
            'exemples' => ['Il a faim. → Il avait faim.', 'Je vais à Paris.'],
            'questions' => [
                ['q' => 'Elle ___ un chat noir.', 'c' => ['a', 'à'], 'e' => '« Elle avait un chat » : verbe avoir.'],
                ['q' => 'Nous partons ___ midi.', 'c' => ['à', 'a'], 'e' => '« avait » est impossible : préposition.'],
                ['q' => 'Paul ___ oublié ses clés.', 'c' => ['a', 'à'], 'e' => '« Paul avait oublié » : auxiliaire avoir.'],
                ['q' => 'C’est une machine ___ laver.', 'c' => ['à', 'a'], 'e' => 'Préposition.'],
            ],
        ],
        'et-est' => [
            'titre' => 'et ou est ?', 'niveau' => 'Débutant',
            'texte' => ['« est » vient du verbe être : on peut dire « était ».', '« et » relie deux éléments : on peut dire « et puis ».'],
            'exemples' => ['Le ciel est bleu. → Le ciel était bleu.', 'Du pain et du beurre.'],
            'questions' => [
                ['q' => 'Mon frère ___ médecin.', 'c' => ['est', 'et'], 'e' => '« Mon frère était médecin ».'],
                ['q' => 'Il prend son sac ___ sort.', 'c' => ['et', 'est'], 'e' => '« et puis sort ».'],
                ['q' => 'La porte ___ ouverte.', 'c' => ['est', 'et'], 'e' => '« La porte était ouverte ».'],
                ['q' => 'J’aime le thé ___ le café.', 'c' => ['et', 'est'], 'e' => 'Il relie deux noms.'],
            ],
        ],
        'son-sont' => [
            'titre' => 'son ou sont ?', 'niveau' => 'Débutant',
            'texte' => ['« sont » est le verbe être : on peut dire « étaient ».', '« son » indique la possession : on peut dire « mon ».'],
            'exemples' => ['Ils sont partis.', 'Il cherche son stylo.'],
            'questions' => [
                ['q' => 'Les enfants ___ dans le jardin.', 'c' => ['sont', 'son'], 'e' => '« étaient dans le jardin ».'],
                ['q' => 'Elle appelle ___ voisin.', 'c' => ['son', 'sont'], 'e' => '« mon voisin ».'],
                ['q' => 'Où ___ mes lunettes ?', 'c' => ['sont', 'son'], 'e' => '« Où étaient mes lunettes ? »'],
            ],
        ],
        'ces-ses' => [
            'titre' => 'ces, ses, c’est, s’est', 'niveau' => 'Intermédiaire',
            'texte' => ['« ces » montre (ces… -là). « ses » possède (les siens).', '« c’est » = cela est. « s’est » précède le participe passé d’un verbe pronominal.'],
            'exemples' => ['Regarde ces oiseaux.', 'Il range ses affaires.', 'C’est fini. Elle s’est levée.'],
            'questions' => [
                ['q' => 'Il a perdu ___ gants (les siens).', 'c' => ['ses', 'ces', 'c’est', 's’est'], 'e' => 'Possession.'],
                ['q' => '___ une belle journée.', 'c' => ['C’est', 'S’est', 'Ces', 'Ses'], 'e' => '« Cela est une belle journée ».'],
                ['q' => 'Il ___ trompé de route.', 'c' => ['s’est', 'c’est', 'ses', 'ces'], 'e' => 'Verbe pronominal « se tromper ».'],
                ['q' => 'Qui a laissé ___ chaussures-là ?', 'c' => ['ces', 'ses', 'c’est', 's’est'], 'e' => 'On les montre.'],
            ],
        ],
        'er-e' => [
            'titre' => '-er ou -é ?', 'niveau' => 'Intermédiaire',
            'texte' => ['Remplacez par « vendre » ou « vendu ».', 'Si « vendre » convient : infinitif en -er. Si « vendu » convient : participe passé en -é.'],
            'exemples' => ['Je vais manger. (je vais vendre)', 'J’ai mangé. (j’ai vendu)'],
            'questions' => [
                ['q' => 'Tu dois ___ tes devoirs.', 'c' => ['terminer', 'terminé'], 'e' => '« Tu dois vendre » : infinitif.'],
                ['q' => 'Nous avons ___ toute la soirée.', 'c' => ['dansé', 'danser'], 'e' => 'Après l’auxiliaire : participe passé.'],
                ['q' => 'Il est parti sans ___.', 'c' => ['payer', 'payé'], 'e' => 'Après une préposition : infinitif.'],
                ['q' => 'La lettre est ___ ce matin (arriver).', 'c' => ['arrivée', 'arriver', 'arrivé'], 'e' => 'Avec être : accord avec « la lettre ».'],
            ],
        ],
        'participe-passe' => [
            'titre' => 'Accord du participe passé', 'niveau' => 'Avancé',
            'texte' => ['Avec être : accord avec le sujet.', 'Avec avoir : pas d’accord avec le sujet ; accord avec le COD seulement s’il est placé avant le verbe.', 'Les verbes pronominaux ont des règles particulières, non traitées ici.'],
            'exemples' => ['Elles sont venues.', 'J’ai mangé une pomme. / La pomme que j’ai mangée.'],
            'questions' => [
                ['q' => 'Les filles sont ___ tôt.', 'c' => ['parties', 'parti', 'partis', 'partie'], 'e' => 'Avec être : féminin pluriel.'],
                ['q' => 'Elles ont ___ une chanson.', 'c' => ['chanté', 'chantées', 'chantée', 'chantés'], 'e' => 'Avec avoir, le COD est après : pas d’accord.'],
                ['q' => 'Les fleurs que tu as ___ sont belles.', 'c' => ['cueillies', 'cueilli', 'cueillis', 'cueillie'], 'e' => 'COD « que » = les fleurs, placé avant.'],
                ['q' => 'Cette lettre, je l’ai ___ hier.', 'c' => ['écrite', 'écrit', 'écrits', 'écrites'], 'e' => 'COD « l’ » = la lettre, placé avant.'],
            ],
        ],
        'pluriel' => [
            'titre' => 'Le pluriel des noms', 'niveau' => 'Débutant',
            'texte' => ['En général on ajoute -s.', 'Les noms en -au, -eau, -eu prennent souvent -x (sauf pneu, bleu).', 'Les noms en -al font souvent -aux (sauf bal, carnaval, festival…).'],
            'exemples' => ['un bateau → des bateaux', 'un journal → des journaux', 'un pneu → des pneus'],
            'questions' => [
                ['q' => 'un cheval → des ___', 'c' => ['chevaux', 'chevals', 'chevaus'], 'e' => '-al → -aux.'],
                ['q' => 'un gâteau → des ___', 'c' => ['gâteaux', 'gâteaus', 'gâteau'], 'e' => '-eau → -eaux.'],
                ['q' => 'un festival → des ___', 'c' => ['festivals', 'festivaux'], 'e' => 'Exception.'],
                ['q' => 'un bijou → des ___', 'c' => ['bijoux', 'bijous'], 'e' => 'Bijou, caillou, chou, genou, hibou, joujou et pou prennent -x.'],
            ],
        ],
        'on-ont' => [
            'titre' => 'on ou ont ?', 'niveau' => 'Débutant',
            'texte' => ['« ont » est le verbe avoir : on peut dire « avaient ».', '« on » est un pronom sujet : on peut dire « il ».'],
            'exemples' => ['Ils ont un chien. → Ils avaient un chien.', 'On arrive. → Il arrive.'],
            'questions' => [
                ['q' => 'Mes voisins ___ déménagé.', 'c' => ['ont', 'on'], 'e' => '« avaient déménagé ».'],
                ['q' => '___ frappe à la porte.', 'c' => ['On', 'Ont'], 'e' => '« Il frappe à la porte ».'],
                ['q' => 'Les élèves ___ terminé.', 'c' => ['ont', 'on'], 'e' => '« avaient terminé ».'],
                ['q' => 'Ce soir, ___ reste à la maison.', 'c' => ['on', 'ont'], 'e' => '« il reste ».'],
            ],
        ],
        'ou' => [
            'titre' => 'ou ou où ?', 'niveau' => 'Débutant',
            'texte' => ['« ou » exprime un choix : on peut dire « ou bien ».', '« où » indique le lieu ou le moment.'],
            'exemples' => ['Thé ou café ?', 'La ville où je suis né. / Le jour où tu es parti.'],
            'questions' => [
                ['q' => '___ vas-tu ?', 'c' => ['Où', 'Ou'], 'e' => 'Question sur le lieu.'],
                ['q' => 'Tu viens aujourd’hui ___ demain ?', 'c' => ['ou', 'où'], 'e' => '« ou bien demain ».'],
                ['q' => 'C’est le village ___ j’ai grandi.', 'c' => ['où', 'ou'], 'e' => 'Lieu.'],
                ['q' => 'Pile ___ face ?', 'c' => ['ou', 'où'], 'e' => 'Choix.'],
            ],
        ],
        'leur' => [
            'titre' => 'leur ou leurs ?', 'niveau' => 'Intermédiaire',
            'texte' => ['Devant un verbe, « leur » est un pronom (= à eux) : il ne prend jamais de -s.', 'Devant un nom, il s’accorde avec ce nom : « leur maison », « leurs enfants ».'],
            'exemples' => ['Je leur parle.', 'Ils promènent leurs chiens.'],
            'questions' => [
                ['q' => 'Je ___ ai écrit hier.', 'c' => ['leur', 'leurs'], 'e' => 'Devant un verbe : invariable.'],
                ['q' => 'Les enfants rangent ___ jouets.', 'c' => ['leurs', 'leur'], 'e' => '« jouets » est au pluriel.'],
                ['q' => 'Ils ont vendu ___ unique voiture.', 'c' => ['leur', 'leurs'], 'e' => '« voiture » est au singulier.'],
                ['q' => 'Tu dois ___ répondre.', 'c' => ['leur', 'leurs'], 'e' => 'Devant un verbe : invariable.'],
            ],
        ],
        'tout' => [
            'titre' => 'tout, toute, tous, toutes', 'niveau' => 'Intermédiaire',
            'texte' => ['Devant un déterminant et un nom, « tout » s’accorde avec le nom.'],
            'exemples' => ['tout le jour, toute la nuit, tous les jours, toutes les nuits'],
            'questions' => [
                ['q' => 'Il a plu ___ la journée.', 'c' => ['toute', 'tout', 'tous', 'toutes'], 'e' => '« journée » : féminin singulier.'],
                ['q' => 'Je cours ___ les matins.', 'c' => ['tous', 'tout', 'toute', 'toutes'], 'e' => '« matins » : masculin pluriel.'],
                ['q' => 'Elle a lu ___ le livre.', 'c' => ['tout', 'toute', 'tous', 'toutes'], 'e' => '« livre » : masculin singulier.'],
                ['q' => '___ les fenêtres sont fermées.', 'c' => ['Toutes', 'Tous', 'Toute', 'Tout'], 'e' => '« fenêtres » : féminin pluriel.'],
            ],
        ],
        'groupe-nominal' => [
            'titre' => 'Les accords dans le groupe nominal', 'niveau' => 'Débutant',
            'texte' => ['Le déterminant et l’adjectif s’accordent avec le nom, en genre et en nombre.', 'Les adjectifs de couleur formés à partir d’un nom (marron, orange) sont en général invariables, comme les couleurs composées (bleu clair).'],
            'exemples' => ['une petite fille, des petits garçons', 'des yeux marron, des robes bleu clair'],
            'questions' => [
                ['q' => 'des fleurs ___', 'c' => ['blanches', 'blancs', 'blanche', 'blanc'], 'e' => '« fleurs » : féminin pluriel.'],
                ['q' => 'une ___ histoire', 'c' => ['vieille', 'vieux', 'vieil', 'vieilles'], 'e' => '« histoire » : féminin singulier.'],
                ['q' => 'des chaussures ___', 'c' => ['marron', 'marrons', 'marronnes'], 'e' => 'Couleur tirée d’un nom : invariable.'],
                ['q' => 'des chemises ___', 'c' => ['bleu clair', 'bleues claires', 'bleues clair'], 'e' => 'Couleur composée : invariable.'],
            ],
        ],
        'futur-conditionnel' => [
            'titre' => 'Futur ou conditionnel ?', 'niveau' => 'Avancé',
            'texte' => ['À la première personne, « -rai » (futur) et « -rais » (conditionnel) se confondent facilement.', 'Remplacez « je » par « nous » : « nous -rons » indique le futur, « nous -rions » le conditionnel.', 'Après « si » à l’imparfait, la suite est au conditionnel.'],
            'exemples' => ['Demain, je partirai. → nous partirons', 'Si je pouvais, je partirais. → nous partirions'],
            'questions' => [
                ['q' => 'Si j’avais le temps, je ___ avec toi.', 'c' => ['viendrais', 'viendrai'], 'e' => 'Condition à l’imparfait : conditionnel.'],
                ['q' => 'Promis, je t’___ demain.', 'c' => ['appellerai', 'appellerais'], 'e' => '« nous t’appellerons » : futur.'],
                ['q' => 'Je ___ un café, s’il vous plaît.', 'c' => ['voudrais', 'voudrai'], 'e' => 'Demande polie : conditionnel.'],
                ['q' => 'Quand je serai grand, je ___ pilote.', 'c' => ['serai', 'serais'], 'e' => 'Fait envisagé dans l’avenir : futur.'],
            ],
        ],
    ],

    'dictees' => [
        'Le chat dort sur le canapé.',
        'Les enfants jouent dans la cour.',
        'Nous avons mangé des fraises délicieuses.',
        'Elle est allée à la bibliothèque hier après-midi.',
        'Mes parents préparent un repas pour leurs amis.',
        'Il faut toujours relire son texte avant de l’envoyer.',
        'Les feuilles mortes tombaient doucement sur les trottoirs.',
        'La lettre que j’ai écrite est restée sur la table.',
        'Mon voisin arrose ses fleurs tous les soirs.',
        'Les oiseaux chantent quand le soleil se lève.',
        'Ils ont rangé leurs affaires avant de partir.',
        'Nous irons à la mer si le temps le permet.',
        'Cette vieille maison a des volets bleu clair.',
        'Les photos que nous avons prises sont magnifiques.',
        'Il faut que tu fasses attention en traversant la rue.',
        'Si j’avais su, je serais venu beaucoup plus tôt.',
    ],
];
