# CinemaBook — Symfony

Application pédagogique de réservation de billets de cinéma. Projet de départ simple, avec 4 entités métier + User.

## Prérequis
- PHP 8.2 ou supérieur
- Composer
- MySQL
- Symfony CLI (facultatif)

## Installation dans VS Code
1. Décompresser le ZIP et ouvrir le dossier `CinemaBook` dans VS Code.
2. Ouvrir le terminal intégré.
3. Installer les dépendances :
   ```bash
   composer install
   ```
4. Créer une base MySQL nommée `cinemabook`.
5. Vérifier `DATABASE_URL` dans `.env` et adapter l'identifiant / mot de passe MySQL.
6. Créer les tables :
   ```bash
   php bin/console doctrine:database:create
   php bin/console make:migration
   php bin/console doctrine:migrations:migrate
   ```
   Si `make:migration` n'est pas disponible, installer MakerBundle est déjà prévu dans `composer.json`.
7. Lancer le serveur :
   ```bash
   symfony server:start
   ```
   ou :
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
8. Ouvrir `http://127.0.0.1:8000`.

## Créer le premier administrateur
1. Créer un compte via `/register`.
2. Dans MySQL, exécuter :
   ```sql
   UPDATE user SET roles = '["ROLE_ADMIN"]' WHERE email = 'votre-email@example.com';
   ```
3. Se déconnecter puis se reconnecter. Le lien Administration apparaît dans la barre de navigation.

## Entités
- `Movie` : films et affiches
- `Screening` : séances, salle, prix et capacité
- `Reservation` : réservations du client
- `Review` : avis du client
- `User` : authentification et rôles

## Répartition suggérée
- Membre 1 : Movie, Screening, Dashboard Admin.
- Membre 2 : Reservation, Review, espace Client.
- Ensemble : configuration, authentification, intégration, tests et rapport.

## Routes principales
- `/` : catalogue public
- `/register` et `/login` : compte et connexion
- `/admin` : tableau de bord (ROLE_ADMIN)
- `/admin/movies` : CRUD films
- `/admin/screenings` : CRUD séances
- `/admin/reservations` : gestion des réservations
- `/account/reservations` : réservations personnelles
- `/account/reviews` : avis personnels

