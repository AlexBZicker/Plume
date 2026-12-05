<?php

namespace App\Support;

use Normalizer;

class Francais
{
    public const PERSONNES = ['je', 'tu', 'il', 'nous', 'vous', 'ils'];

    public const TEMPS = ['present' => 'Présent', 'imparfait' => 'Imparfait', 'futur' => 'Futur simple', 'passe' => 'Passé composé', 'conditionnel' => 'Conditionnel présent', 'subjonctif' => 'Subjonctif présent'];

    private const SUBJONCTIF = [
        'être' => ['sois', 'sois', 'soit', 'soyons', 'soyez', 'soient'],
        'avoir' => ['aie', 'aies', 'ait', 'ayons', 'ayez', 'aient'],
        'aller' => ['aille', 'ailles', 'aille', 'allions', 'alliez', 'aillent'],
        'faire' => ['fasse', 'fasses', 'fasse', 'fassions', 'fassiez', 'fassent'],
        'prendre' => ['prenne', 'prennes', 'prenne', 'prenions', 'preniez', 'prennent'],
        'venir' => ['vienne', 'viennes', 'vienne', 'venions', 'veniez', 'viennent'],
        'pouvoir' => ['puisse', 'puisses', 'puisse', 'puissions', 'puissiez', 'puissent'],
        'vouloir' => ['veuille', 'veuilles', 'veuille', 'voulions', 'vouliez', 'veuillent'],
        'voir' => ['voie', 'voies', 'voie', 'voyions', 'voyiez', 'voient'],
        'dire' => ['dise', 'dises', 'dise', 'disions', 'disiez', 'disent'],
    ];

    private const FIN = [
        'er' => ['e', 'es', 'e', 'ons', 'ez', 'ent'],
        'ir' => ['is', 'is', 'it', 'issons', 'issez', 'issent'],
        'imparfait' => ['ais', 'ais', 'ait', 'ions', 'iez', 'aient'],
        'futur' => ['ai', 'as', 'a', 'ons', 'ez', 'ont'],
    ];

    private const AVOIR = ['ai', 'as', 'a', 'avons', 'avez', 'ont'];

    private const ETRE = ['suis', 'es', 'est', 'sommes', 'êtes', 'sont'];

    // p = présent, i = radical de l'imparfait, f = radical du futur, pp = participe passé
    private const IRREGULIERS = [
        'être' => ['p' => self::ETRE, 'i' => 'ét', 'f' => 'ser', 'pp' => 'été'],
        'avoir' => ['p' => self::AVOIR, 'i' => 'av', 'f' => 'aur', 'pp' => 'eu'],
        'aller' => ['p' => ['vais', 'vas', 'va', 'allons', 'allez', 'vont'], 'i' => 'all', 'f' => 'ir', 'pp' => 'allé', 'etre' => true],
        'faire' => ['p' => ['fais', 'fais', 'fait', 'faisons', 'faites', 'font'], 'i' => 'fais', 'f' => 'fer', 'pp' => 'fait'],
        'prendre' => ['p' => ['prends', 'prends', 'prend', 'prenons', 'prenez', 'prennent'], 'i' => 'pren', 'f' => 'prendr', 'pp' => 'pris'],
        'venir' => ['p' => ['viens', 'viens', 'vient', 'venons', 'venez', 'viennent'], 'i' => 'ven', 'f' => 'viendr', 'pp' => 'venu', 'etre' => true],
        'pouvoir' => ['p' => ['peux', 'peux', 'peut', 'pouvons', 'pouvez', 'peuvent'], 'i' => 'pouv', 'f' => 'pourr', 'pp' => 'pu'],
        'vouloir' => ['p' => ['veux', 'veux', 'veut', 'voulons', 'voulez', 'veulent'], 'i' => 'voul', 'f' => 'voudr', 'pp' => 'voulu'],
        'voir' => ['p' => ['vois', 'vois', 'voit', 'voyons', 'voyez', 'voient'], 'i' => 'voy', 'f' => 'verr', 'pp' => 'vu'],
        'dire' => ['p' => ['dis', 'dis', 'dit', 'disons', 'dites', 'disent'], 'i' => 'dis', 'f' => 'dir', 'pp' => 'dit'],
    ];

    private const REGULIERS = ['parler', 'aimer', 'chanter', 'regarder', 'travailler', 'manger', 'commencer', 'finir', 'choisir', 'réussir'];

    public static function verbes(): array
    {
        return [...array_keys(self::IRREGULIERS), ...self::REGULIERS];
    }

    /** Toutes les formes acceptées ; la première sert de correction. $n : 0 (je) à 5 (ils). */
    public static function conjuguer(string $verbe, string $temps, int $n): array
    {
        $irr = self::IRREGULIERS[$verbe] ?? null;
        $groupe = substr($verbe, -2);
        $radical = substr($verbe, 0, -2);

        // manger -> mange-ons, commencer -> commenç-ons (devant a et o)
        $joindre = function (string $r, string $fin) use ($groupe): string {
            if ($groupe === 'er' && ($fin[0] === 'a' || $fin[0] === 'o')) {
                if (str_ends_with($r, 'g')) {
                    return $r.'e'.$fin;
                }
                if (str_ends_with($r, 'c')) {
                    return substr($r, 0, -1).'ç'.$fin;
                }
            }

            return $r.$fin;
        };

        if ($temps === 'present') {
            return [$irr ? $irr['p'][$n] : $joindre($radical, self::FIN[$groupe][$n])];
        }
        if ($temps === 'imparfait') {
            $r = $irr ? $irr['i'] : ($groupe === 'ir' ? $radical.'iss' : $radical);

            return [$joindre($r, self::FIN['imparfait'][$n])];
        }
        if ($temps === 'futur' || $temps === 'conditionnel') {
            // Conditionnel : radical du futur + terminaisons de l'imparfait.
            $fin = self::FIN[$temps === 'futur' ? 'futur' : 'imparfait'][$n];

            return [($irr ? $irr['f'] : $verbe).$fin];
        }
        if ($temps === 'subjonctif') {
            if ($irr) {
                return [self::SUBJONCTIF[$verbe][$n]];
            }
            $fins = $groupe === 'ir'
                ? ['isse', 'isses', 'isse', 'issions', 'issiez', 'issent']
                : ['e', 'es', 'e', 'ions', 'iez', 'ent'];

            return [$joindre($radical, $fins[$n])];
        }

        $pp = $irr ? $irr['pp'] : $radical.($groupe === 'er' ? 'é' : 'i');
        if (empty($irr['etre'])) {
            return [self::AVOIR[$n].' '.$pp];
        }
        // Accord avec le sujet ; « je, tu, nous, vous » peuvent être féminins.
        $accords = [['', 'e'], ['', 'e'], [''], ['s', 'es'], ['', 'e', 's', 'es'], ['s']][$n];

        return array_map(fn ($a) => self::ETRE[$n].' '.$pp.$a, $accords);
    }

    public static function sujet(int $n, string $forme): string
    {
        return $n === 0 && preg_match('/^[aeéêiouh]/u', $forme) ? "j'" : self::PERSONNES[$n];
    }

    /** Le subjonctif s'annonce par « que » (« qu' » devant il et ils). */
    public static function sujetPour(string $temps, int $n, string $forme): string
    {
        $sujet = self::sujet($n, $forme);
        if ($temps !== 'subjonctif') {
            return $sujet;
        }

        return ($n === 2 || $n === 5 ? "qu'" : 'que ').$sujet;
    }

    /** Explique une erreur de conjugaison : autre temps, autre personne, ou forme inconnue. */
    public static function diagnostiquer(string $cle, string $saisie): string
    {
        [, $verbe, $temps, $n] = explode(':', $cle);
        $n = (int) $n;
        $est = fn (array $formes) => self::corriger($saisie, $formes) === 'juste';

        $trouves = [];
        foreach (self::TEMPS as $id => $nom) {
            if ($id !== $temps && $est(self::conjuguer($verbe, $id, $n))) {
                $trouves[] = $nom;
            }
        }
        // Temps composés non proposés en exercice : auxiliaire à un autre temps + participe passé.
        $passe = self::conjuguer($verbe, 'passe', $n);
        $auxiliaire = empty(self::IRREGULIERS[$verbe]['etre']) ? 'avoir' : 'être';
        $participes = array_map(fn ($f) => substr($f, strpos($f, ' ') + 1), $passe);
        foreach ([
            'imparfait' => 'Plus-que-parfait', 'futur' => 'Futur antérieur', 'conditionnel' => 'Conditionnel passé',
            'subjonctif' => 'Subjonctif passé', 'passe' => 'Passé surcomposé',
        ] as $id => $nom) {
            $aux = self::conjuguer($auxiliaire, $id, $n)[0];
            if ($est(array_map(fn ($pp) => "$aux $pp", $participes))) {
                $trouves[] = $nom;
            }
        }
        if ($trouves) {
            return 'Votre forme existe, mais c’est un autre temps : '.mb_strtolower(implode(' ou ', $trouves)).'.';
        }

        foreach (array_keys(self::PERSONNES) as $autre) {
            if ($autre !== $n && $est(self::conjuguer($verbe, $temps, $autre))) {
                return 'C’est le bon temps, mais la forme de « '.self::PERSONNES[$autre].' ».';
            }
        }

        return 'Cette forme ne correspond à aucun temps reconnu de ce verbe.';
    }

    private static function normaliser(string $s): string
    {
        $s = Normalizer::normalize($s) ?: $s;
        $s = str_replace('’', "'", mb_strtolower($s));
        $s = trim(preg_replace('/\s+/u', ' ', $s));

        return rtrim($s, '.!? ');
    }

    private static function sansAccents(string $s): string
    {
        return preg_replace('/\p{M}/u', '', Normalizer::normalize($s, Normalizer::FORM_D));
    }

    /** 'juste', 'accents' (seuls les accents sont faux) ou 'faux'. */
    public static function corriger(string $saisie, array $attendues): string
    {
        $s = self::normaliser($saisie);
        $a = array_map(self::normaliser(...), $attendues);
        if (in_array($s, $a, true)) {
            return 'juste';
        }

        return in_array(self::sansAccents($s), array_map(self::sansAccents(...), $a), true) ? 'accents' : 'faux';
    }

    /**
     * Retrouve une question à partir de sa clé : g:{cours}:{i}, c:{verbe}:{temps}:{n} ou d:{i}.
     * La correction reste côté serveur. Retourne null si la clé est invalide.
     */
    public static function question(string $cle): ?array
    {
        $p = explode(':', $cle);

        if ($p[0] === 'g' && count($p) === 3) {
            $q = config("cours.lecons.{$p[1]}.questions.{$p[2]}");

            return $q ? ['type' => 'g', 'enonce' => $q['q'], 'choix' => $q['c'], 'reponses' => [$q['c'][0]], 'explication' => $q['e']] : null;
        }
        if ($p[0] === 'c' && count($p) === 4 && in_array($p[1], self::verbes(), true)
            && isset(self::TEMPS[$p[2]]) && preg_match('/^[0-5]$/', $p[3])) {
            $formes = self::conjuguer($p[1], $p[2], (int) $p[3]);

            return [
                'type' => 'c',
                'enonce' => mb_ucfirst($p[1]).' — '.self::TEMPS[$p[2]],
                'sujet' => self::sujetPour($p[2], (int) $p[3], $formes[0]),
                'reponses' => $formes,
                'explication' => null,
            ];
        }
        if ($p[0] === 'd' && count($p) === 2) {
            $phrase = config("cours.dictees.{$p[1]}");

            return $phrase ? ['type' => 'd', 'enonce' => 'Écoutez puis écrivez la phrase.', 'phrase' => $phrase, 'reponses' => [$phrase], 'explication' => null] : null;
        }

        return null;
    }
}
