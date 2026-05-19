# Backend - I-Gym Laravel API

Ceci est le répertoire du backend Laravel pour I-Gym.

## Structure

- **app/** - Code application (Models, Controllers, Services, Policies)
- **bootstrap/** - Fichiers d'amorçage
- **config/** - Fichiers de configuration
- **database/** - Migrations, seeders, factories
- **routes/** - Définition des routes API
- **storage/** - Fichiers générés, logs, cache
- **tests/** - Tests automatisés
- **vendor/** - Dépendances Composer

## Commandes utiles

```bash
# Installation des dépendances
composer install

# Générer clé application
php artisan key:generate

# Exécuter les migrations
php artisan migrate

# Remplir la base avec les données de démo
php artisan db:seed

# Démarrer le serveur
php artisan serve

# Générer modèle + migration
php artisan make:model ModelName -m

# Générer contrôleur ressource
php artisan make:controller Api/ControllerName --api --model=ModelName
```

## Configuration

Copier `.env.example` en `.env` et configurer :
- Accès base de données PostgreSQL
- Clés de chiffrement
- Tokens JWT
- URLs d'accès

## API Endpoints

Voir docs/API_DOCS.md pour la documentation complète.
