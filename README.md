<p align="center">
  <img src="public/images/banniere.jpg" alt="Plume, mieux écrire le français : grammaire, orthographe, conjugaison, dictée" width="100%">
</p>

# Plume — mieux écrire le français

**Essayer en ligne : [plume.alexbzicker.fr](https://plume.alexbzicker.fr)** — gratuit, avec un compte.

Plume est une application web pour progresser à l'écrit : grammaire, orthographe, conjugaison et dictée.
Chacun dispose de son espace et avance à son rythme, sur ordinateur, tablette ou téléphone.

## Installation
Il faut PHP 8.3 ou plus, Composer et un serveur MariaDB.

```bash
composer install
cp .env.example .env        # puis renseigner la base de données et le serveur d’e-mails
php artisan key:generate
php artisan migrate         # crée les tables et importe le contenu initial
php artisan serve
```

- Donner les droits d’administration à un compte : `php artisan plume:admin adresse@exemple.fr`
- Vérifier l’envoi des e-mails : `php artisan plume:mail adresse@exemple.fr` (par défaut, ils sont seulement écrits dans le journal)
- Rappels et purge : lancer `php artisan schedule:run` chaque minute (cron ou planificateur de tâches)
- Tests : créer une base `plume_test`, puis `php artisan test`
- En ligne : `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` publique, et la racine web sur `public/`

## Aperçu
Les pseudos et les chiffres affichés sont fictifs.

| Mon espace | Mini-cours |
|---|---|
| ![Espace personnel : objectif du jour, statistiques et badges](docs/accueil.jpg) | ![Liste des mini-cours par niveau](docs/cours.jpg) |

| Conjugaison | Classement |
|---|---|
| ![Exercice de conjugaison avec filtres](docs/conjugaison.jpg) | ![Classement des membres](docs/classement.jpg) |

## Ce que propose l'application

### Apprendre
- **Mini-cours** : une règle courte, des exemples, puis des questions à choix. Classés en trois niveaux (débutant, intermédiaire, avancé).
- **Conjugaison** : 20 verbes, réguliers et irréguliers, à six temps (présent, imparfait, futur simple, passé composé, conditionnel présent, subjonctif présent), avec filtres par verbe et par temps.
- **Dictée** : une phrase lue par la voix du navigateur, à vitesse normale ou lente.

### Comprendre ses erreurs
- La bonne réponse est affichée, avec une explication pour les questions de cours.
- Une faute portant seulement sur les accents est signalée comme telle (hors choix multiples).
- En conjugaison, l'application indique si la forme saisie appartient à un autre temps ou à une autre personne.
- **Révision** : une question ratée revient jusqu'à être réussie.

### Rester motivé
- Objectif quotidien réglable.
- Série de jours consécutifs, nombre de bonnes réponses et taux de réussite.
- Badges avec leur date et leur heure d'obtention ; un badge reste acquis.
- Animations et sons à la réussite comme à l'échec (le son peut être coupé).

Chaque réponse envoyée est enregistrée immédiatement : on peut s'arrêter à tout moment.
La position dans une leçon n'est en revanche pas mémorisée.

### Administrer
Les comptes administrateurs gèrent depuis le site les leçons, leurs questions et les dictées.
Une leçon sans question n'est pas visible. Les suppressions masquent le contenu sans l'effacer.

## Identité visuelle
Une ardoise d'écolier : schiste, cadre en bois, craie blanche et titres façon écriture manuscrite.
Les textures et les sons sont générés par le navigateur, sans fichiers externes.
Les animations sont désactivées si l'appareil demande à les réduire.

## Technique

| Élément | Choix |
|---|---|
| Serveur | Laravel (PHP), pages Blade |
| Base de données | MariaDB |
| Interface | CSS et JavaScript sans bibliothèque ni étape de compilation |

| Emplacement | Contenu |
|---|---|
| `app/Support/Francais.php` | Conjugaison, correction et diagnostic des erreurs |
| `app/Http/Controllers/` | Comptes, apprentissage, administration |
| `app/Http/Middleware/ChargerContenu.php` | Chargement des leçons et dictées depuis la base |
| `config/cours.php` | Contenu initial, importé une seule fois dans la base |
| `resources/views/` | Pages |
| `public/style.css`, `public/app.js` | Apparence, animations et sons |
| `tests/Feature/ApplicationTest.php` | Tests automatiques |
| `design/` | Images originales (logo et bannière) |

### Points à garder en tête
- Les réponses enregistrées désignent les questions et les dictées par leur numéro : un numéro n'est jamais réattribué.
- Les tests effacent leur base : ils n'acceptent qu'une base dont le nom finit par `_test`.

### Gérer son compte
La page « Mon profil » permet de changer son pseudo, son e-mail (confirmé par un lien), son mot de passe
et son objectif, de recevoir un rappel quotidien (désactivé par défaut), de télécharger ses données
et de supprimer son compte. Le mot de passe oublié passe par un lien envoyé par e-mail.

### Classement
Un point par question réussie et par jour, sur la semaine ou depuis le début. Seuls les membres qui ont
choisi de participer y apparaissent, sous leur pseudo.

### Sécurité du compte
La page « Sécurité » permet d’activer l’A2F (application d’authentification et codes de secours), de voir et
déconnecter les appareils connectés et de consulter les connexions des 90 derniers jours. Un e-mail est envoyé
à chaque connexion et à chaque modification du compte. Le secret A2F est chiffré avec `APP_KEY` : la changer
rend l’A2F inutilisable.

### Pages légales
Mentions légales, conditions d’utilisation et confidentialité sont liées en pied de page. Avant la mise en
ligne, renseigner `LEGAL_EDITEUR`, `LEGAL_STATUT`, `LEGAL_SIRET`, `LEGAL_TVA`, `LEGAL_ADRESSE`, `LEGAL_CONTACT`, `LEGAL_DIRECTEUR` et `LEGAL_HEBERGEUR`
dans le `.env`.

## Pistes d'évolution
- Restauration du contenu supprimé.
- Passé simple, impératif et davantage de verbes.
- Reprise d'une leçon là où on l'a laissée.
- Groupes ou classes.
