# Guide d'Installation - I-Gym

## Prérequis

- **PHP** 8.2 ou supérieur
- **Node.js** 18+ et npm/yarn
- **PostgreSQL** 15+
- **Composer** (gestionnaire de dépendances PHP)
- **Git**

## Installation du Backend (Laravel)

### 1. Cloner et configurer

```bash
cd I-Gym/backend
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configurer la base de données PostgreSQL

Créer une base de données PostgreSQL:

```bash
psql -U postgres
CREATE DATABASE igym_db;
CREATE USER igym_user WITH PASSWORD 'your_secure_password';
ALTER ROLE igym_user SET client_encoding TO 'utf8';
ALTER ROLE igym_user SET default_transaction_isolation TO 'read committed';
ALTER ROLE igym_user SET default_transaction_deferrable TO on;
ALTER ROLE igym_user SET default_transaction_read_committed TO on;
GRANT ALL PRIVILEGES ON DATABASE igym_db TO igym_user;
\q
```

### 3. Configurer le fichier .env

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=igym_db
DB_USERNAME=igym_user
DB_PASSWORD=your_secure_password

FRONTEND_URL=http://localhost:5173

JWT_SECRET=your_jwt_secret_here
SANCTUM_STATEFUL_DOMAINS=localhost:5173,localhost:3000
```

### 4. Exécuter les migrations et seeders

```bash
# Créer les tables
php artisan migrate

# Remplir les données de démonstration
php artisan db:seed
```

### 5. Démarrer le serveur Laravel

```bash
php artisan serve
```

Le backend sera accessible à http://localhost:8000

## Installation du Frontend (React)

### 1. Installer les dépendances

```bash
cd I-Gym/frontend
npm install
```

### 2. Créer le fichier .env

Créer un fichier `.env.local`:

```
VITE_API_URL=http://localhost:8000/api
VITE_APP_NAME=I-Gym
```

### 3. Démarrer le serveur de développement

```bash
npm run dev
```

L'application sera accessible à http://localhost:5173

## Comptes de Test

Après l'exécution des seeders, voici les comptes de démonstration:

### Administrateur
- **Email**: admin@igym.local
- **Mot de passe**: password123

### Coach
- **Email**: coach@igym.local
- **Mot de passe**: password123

### Adhérent
- **Email**: member@igym.local
- **Mot de passe**: password123

## Build pour Production

### Backend

```bash
cd backend

# Optimiser Composer
composer install --no-dev --optimize-autoloader

# Compiler les assets (si applicable)
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Frontend

```bash
cd frontend

# Build production
npm run build

# Le dossier 'dist' contient les fichiers à déployer
```

## Commandes Utiles

### Laravel

```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Créer un nouvel utilisateur
php artisan tinker
> User::create(['firstname' => 'John', 'lastname' => 'Doe', 'email' => 'john@example.com', 'password' => Hash::make('password123')])

# Générer la documentation API
php artisan scribe:generate

# Lancer les tests
php artisan test
```

### React

```bash
# Format du code
npm run format

# Linting
npm run lint

# Build de développement
npm run build

# Prévisualiser le build production
npm run preview
```

## Dépannage

### Erreur de connexion à la base de données

Vérifier la configuration dans `.env` et que PostgreSQL est en cours d'exécution.

### Erreurs de migration

```bash
# Rollback et re-migration
php artisan migrate:refresh --seed
```

### Problèmes CORS

S'assurer que `ALLOWED_ORIGINS` dans `.env` inclut l'URL du frontend.

### Port déjà utilisé

Utiliser un port différent:
```bash
# Laravel
php artisan serve --port=8001

# React
npm run dev -- --port 5174
```

## Déploiement sur Azure

Voir la documentation spécifique Azure pour le déploiement en production.

## Support

Pour toute question ou problème, consulter la documentation complète ou ouvrir une issue.
