# CocoVoit

Application de covoiturage pour les étudiants de l'université Le Havre Normandie (SAE 5.01).
Elle est écrite en PHP avec [CodeIgniter 4](https://codeigniter.com/user_guide/), PostgreSQL et Bootstrap 5.

## Prérequis

- PHP 8.2 ou plus, avec les extensions `intl`, `mbstring` et `pgsql`
- Composer
- Un accès à une base PostgreSQL, et la commande `psql`
- [Mailpit](https://mailpit.axllent.org/) pour lire en local les mails envoyés (facultatif)

## Installation

1. Installer les dépendances :

   ```bash
   composer install
   ```

2. Copier `env` vers `.env`, puis renseigner la base :

   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = serveur
   database.default.database = base
   database.default.username = utilisateur
   database.default.password = motdepasse
   database.default.DBDriver = Postgre
   database.default.port = 5432
   database.default.schema = cocovoit
   ```

   Pour les mails, décommenter aussi les lignes `email.*` : elles sont déjà réglées pour Mailpit.

3. Créer les tables et les données de test :

   ```bash
   bash scripts/resetdb.sh
   ```

> [!WARNING]
> `resetdb.sh` **supprime tout le schéma** indiqué par `database.default.schema`, puis le recrée.
> Vérifier le `.env` avant de le lancer, surtout sur une base partagée.

Le script est à relancer quand une migration existante a été modifiée : `php spark migrate` ne rejoue pas une migration
déjà exécutée.

## Lancement

```bash
php spark serve        # application : http://localhost:8080
bash scripts/mail.sh   # mails reçus : http://localhost:8025
```

Comptes de démonstration, avec le mot de passe `password` :

| Adresse | Rôle |
|---|---|
| `admin@etu.univ.fr` | administrateur, avec un profil complet |
| `conducteur@etu.univ.fr` | conducteur |
| `passager@etu.univ.fr` | passager |
| `bloque@etu.univ.fr` | compte bloqué |

`php spark db:seed AvisComptesTestSeeder` ajoute des trajets terminés et des avis au conducteur et à la passagère de test.

`php spark db:seed DiscussionSeeder` ajoute des trajets sans message entre le conducteur et le passager, pour essayer la
messagerie.

## Tests

Les tests utilisent une base à part, à renseigner dans le `.env`. Le schéma doit exister :

```ini
database.tests.hostname = serveur
database.tests.database = base
database.tests.username = utilisateur
database.tests.password = motdepasse
database.tests.schema = cocovoit_test
```

> [!WARNING]
> Les tests suppriment et recréent les tables : ne jamais indiquer le schéma de l'application. Sans
> `database.tests.schema`, c'est `sae_test` qui est utilisé.

| Commande | Rôle |
|---|---|
| `composer test` | tests PHPUnit |
| `composer stan` | analyse PHPStan |
| `composer cs:check` | vérification du style |
| `composer cs` | correction du style |

## Organisation du code

| Dossier | Contenu |
|---|---|
| `app/Controllers`, `app/Models`, `app/Views` | contrôleurs, modèles et vues |
| `app/Services` | logique métier partagée |
| `app/Filters` | accès aux pages (connecté, invité, administrateur) |
| `app/Constantes` | constantes partagées |
| `app/Language/fr` | textes |
| `app/Database` | migrations et données de test |
| `public` | racine web : CSS, JavaScript et images |
| `tests` | tests |

## Branches

Le travail se fait sur une branche, fusionnée dans `develop` par une pull request. Seule `develop` peut être fusionnée
dans `main`. La CI vérifie le style, PHPStan et les tests.

## Conventions du projet

À respecter dans tout nouveau code.

### Notifications

Toute information donnée à l'utilisateur après une action (succès, erreur, information) passe par le système de
notifications commun, affiché en bas à droite par `app/Views/layouts/partials/_notifications.php`. Il est déjà inclus
dans `base_layout` et `auth_layout` : il n'y a rien à ajouter dans les vues, et pas de `<div class="alert">`.

```php
return redirect()->to(Page::PROFIL)->with(Notif::SUCCES, lang('Profil.photoModifiee'));
```

| Constante | Usage |
|---|---|
| `Notif::SUCCES` | l'action a réussi |
| `Notif::INFO` | information neutre |
| `Notif::ERREUR` | une erreur ; reste affichée jusqu'à sa fermeture |
| `Notif::ERREURS` | liste d'erreurs de validation (`$this->validator->getErrors()`) |
| `Notif::MODAL` | id de la modal à rouvrir après une erreur de formulaire |

Si un formulaire est réaffiché sans redirection, passer `erreurs` à la vue : `auth_layout` les affiche de la même façon.

### Textes : fichiers de langue

Aucun message (notification, erreur, mail) n'est écrit en dur dans un contrôleur, un filtre ou un modèle. Il va dans
`app/Language/fr/`, avec un fichier par domaine (`Connexion`, `Inscription`, `Messages`, `Profil`...) :

```php
lang('Messages.tropLong', ['max' => MessageModel::LONGUEUR_MAX]);   // '... dépasser {max} caractères.'
```

- `Compte.php` contient les textes communs aux formulaires de compte.
- `Validation.php` contient les messages par défaut des règles de validation. Une règle absente du fichier s'affiche
  en anglais : l'ajouter quand on l'utilise.
- Dans les règles de validation, donner directement la clé (`'required' => 'Inscription.nomRequis'`), CodeIgniter la
  traduit. Donner aussi un `label` au champ pour qu'il soit lisible dans l'erreur.

Les titres et libellés propres à une seule vue peuvent rester dans la vue.

### Constantes

Une valeur utilisée à plusieurs endroits (URL de redirection, clé de session, statut, limite...) est une constante.

| Classe | Contenu |
|---|---|
| `App\Constantes\Page` | pages vers lesquelles on redirige |
| `App\Constantes\Notif` | types de notification |
| `App\Constantes\CleSession` | clés de session |
| `App\Constantes\Compte` | limites et règles des formulaires de compte |
| `App\Constantes\StatutTrajet`, `StatutReservation` | statuts enregistrés en base |

Une constante propre à une table reste dans son modèle (`MessageModel::LONGUEUR_MAX`, `VehiculeModel::PLACES_MAX`).
Les vues utilisent les mêmes constantes que la validation (`maxlength`, `min`, `max`...). Les migrations gardent leurs
valeurs en dur : elles décrivent la base à un instant donné.

### JavaScript

Pas de JavaScript dans les vues : ni code dans une balise `<script>`, ni attribut `onclick`, `onchange`...

- Le code va dans `public/js/` : `covoit.js` pour ce qui est commun, un fichier par page sinon.
- Une page charge son fichier dans la section `scripts` :
  `<script src="<?= base_url('js/discussion.js') ?>"></script>`
- Les valeurs venant de PHP passent par des attributs `data-` (`data-url`, `data-domaine`...).

### Avant de pousser

```bash
composer cs:check
composer stan
composer test
```
