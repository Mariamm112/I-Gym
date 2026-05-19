# I-Gym - Plateforme Intelligente de Gestion de Complexe Sportif

## Vue d'ensemble

I-Gym est une plateforme web responsive innovante conçue pour moderniser la gestion opérationnelle d'un complexe sportif haut de gamme. L'application permet de fluidifier les opérations quotidiennes, d'optimiser la gestion des coachs, de renforcer la fidélisation des adhérents et d'améliorer l'expérience utilisateur sur tous les appareils.

## 🎯 Objectifs Principaux

- **Authentification sécurisée** avec gestion des rôles (Adhérent, Coach, Manager/Admin)
- **Contrôle d'accès intelligent** via QR codes personnels
- **Planning et réservations** interactifs
- **Gestion des abonnements et paiements**
- **Boutique et buvette sportive** avec gestion de stock
- **Tableaux de bord personnalisés** par rôle utilisateur
- **Système de notifications** en temps réel
- **Analyse et statistiques** avancées

## 🏗️ Architecture Technique

### Stack Technologique
- **Backend** : Laravel 11 (PHP)
- **Frontend** : React 18 avec TypeScript
- **Base de Données** : PostgreSQL 15+
- **API** : REST avec authentification JWT/Sessions
- **Authentification** : Laravel Sanctum / JWT
- **Real-time** : WebSockets optionnel pour notifications

### Structure du Projet
```
I-Gym/
├── backend/              # API Laravel
│   ├── app/
│   ├── routes/
│   ├── database/
│   ├── config/
│   └── ...
├── frontend/             # Application React
│   ├── src/
│   ├── public/
│   └── ...
├── docs/                 # Documentation
│   ├── DATABASE.md
│   ├── API_DOCS.md
│   ├── INSTALLATION.md
│   ├── FEATURES.md
│   └── USER_FLOWS.md
└── README.md
```

## 👥 Rôles Utilisateurs

### 1. Adhérent (Member)
- Accès à son profil personnel
- QR code unique pour accès aux salles
- Réservation de cours
- Suivi des abonnements
- Historique des séances
- Commandes boutique
- Notifications

### 2. Coach
- Gestion de ses cours
- Listes de présence
- Planning personnel
- Suivi des clients
- Statistiques simples

### 3. Manager/Administrateur
- Gestion globale des utilisateurs
- Gestion des coachs et cours
- Gestion des abonnements
- Suivi des paiements
- Gestion de la boutique
- Statistiques complètes
- Alertes de surfréquentation

## 🎨 Charte Graphique

### Palette Couleur
- **Base** : Noir carbone (#1A1A1A) / Anthracite (#2D2D2D)
- **Action** : Vert néon / Lime (#00FF00 / #CCFF00)
- **Technologie** : Bleu électrique (#0099FF)
- **Alertes** : Orange vif (#FF6600) / Rouge dynamique (#FF3333)
- **Lisibilité** : Blanc (#FFFFFF) / Gris clair (#F5F5F5)

### Principes Design
- Design mobile-first
- Responsive sur desktop
- Interface énergique et sportive
- Icônes modernes et adaptées au sport
- Navigation claire et intuitive

## 📋 Fonctionnalités Principales

### Module Authentification
- ✅ Inscription adhérents
- ✅ Connexion sécurisée
- ✅ Gestion des rôles
- ✅ Oubli de mot de passe
- ✅ Authentification multi-niveaux

### Module Contrôle d'Accès
- ✅ Génération QR code par adhérent
- ✅ Pointage automatique aux cours
- ✅ Historique d'accès
- ✅ Détection surfréquentation
- ✅ Alertes en temps réel

### Module Planning
- ✅ Calendrier interactif
- ✅ Réservation de créneaux
- ✅ Affichage de la jauge
- ✅ Annulation de réservation
- ✅ Notifications changements
- ✅ Listes de présence

### Module Abonnements
- ✅ Formules variées (mensuelle, trimestrielle, annuelle, premium)
- ✅ Suivi des abonnements
- ✅ Alertes avant expiration
- ✅ Historique paiements

### Module Boutique
- ✅ Précommande produits
- ✅ Gestion de stock
- ✅ Suivi commandes
- ✅ État des produits

### Tableaux de Bord
- ✅ Dashboard adhérent
- ✅ Dashboard coach
- ✅ Dashboard manager/admin

## 🗄️ Modèle de Données PostgreSQL

Tables principales :
- `users` - Utilisateurs
- `roles` - Rôles
- `memberships` - Abonnements
- `payments` - Paiements
- `courses` - Cours
- `course_categories` - Catégories
- `reservations` - Réservations
- `attendances` - Présences
- `qr_codes` - QR codes
- `coaches` - Coachs
- `notifications` - Notifications
- `products` - Produits
- `orders` - Commandes
- `order_items` - Articles commandes
- `stock_movements` - Mouvements stock

[Voir DATABASE.md pour le schéma complet]

## 🚀 Guide de Démarrage Rapide

### Prérequis
- PHP 8.2+
- Node.js 18+
- PostgreSQL 15+
- Composer
- npm ou yarn

### Installation

1. **Cloner le repo et initialiser**
   ```bash
   cd I-Gym
   ```

2. **Backend (Laravel)**
   ```bash
   cd backend
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

3. **Frontend (React)**
   ```bash
   cd frontend
   npm install
   npm start
   ```

[Voir INSTALLATION.md pour les détails complets]

## 📚 Documentation

- [INSTALLATION.md](docs/INSTALLATION.md) - Guide d'installation détaillé
- [DATABASE.md](docs/DATABASE.md) - Schéma et modèle de données
- [API_DOCS.md](docs/API_DOCS.md) - Documentation API REST
- [FEATURES.md](docs/FEATURES.md) - Dictionnaire des fonctionnalités
- [USER_FLOWS.md](docs/USER_FLOWS.md) - Parcours utilisateurs principaux
- [ARCHITECTURE.md](docs/ARCHITECTURE.md) - Architecture technique

## 📊 État du Projet

### Phase 1 : Structure et Base (En cours)
- ✅ Architecture générale
- ✅ Initialisation Laravel/React
- 🔄 Modèle de données PostgreSQL
- 🔄 API d'authentification

### Phase 2 : Fonctionnalités Principales
- ⏳ Module Planning/Réservations
- ⏳ Système QR codes
- ⏳ Gestion Abonnements
- ⏳ Boutique

### Phase 3 : Tableaux de Bord et Analytiques
- ⏳ Dashboards personnalisés
- ⏳ Statistiques et rapports
- ⏳ Notifications

### Phase 4 : Polish et Déploiement
- ⏳ Tests complets
- ⏳ Performance
- ⏳ Sécurité avancée

## 🔒 Sécurité

- ✅ Authentification JWT/Sessions
- ✅ Validation des permissions par rôle
- ✅ Hachage des mots de passe (bcrypt)
- ✅ Protection CSRF/XSS
- ✅ Validation des formulaires
- ✅ Rate limiting
- ✅ HTTPS/SSL recommandé

## 📝 Contribution

Ce projet a été conçu comme une solution complète pour complexes sportifs modernes.

## 📄 Licence

Propriétaire - Complexe Sportif I-Gym

---

**Version** : 1.0.0  
**Dernière mise à jour** : Mai 2026  
**Status** : 🔄 En développement
