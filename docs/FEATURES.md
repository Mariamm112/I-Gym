# Guide des Fonctionnalités - I-Gym

## 1. Authentification et Gestion des Utilisateurs

### Inscription
- Création de compte adhérent
- Validation des données
- Vérification d'email (optionnel)
- Attribution du rôle "member"

### Connexion
- Authentification par email/mot de passe
- Génération de token Bearer
- Enregistrement du dernier accès

### Profil
- Consultation des informations personnelles
- Modification du profil (prénom, nom, téléphone, adresse, etc.)
- Changement de mot de passe sécurisé
- Avatar et photo de profil

## 2. Gestion des QR Codes

### Génération
- Création automatique d'un QR code unique par adhérent
- Code format: `IGYM-{user_id}-{random}`
- Image PNG téléchargeable
- Expiration configurable (défaut: 1 an)

### Vérification/Scan
- Vérification rapide du QR code
- Enregistrement automatique de l'accès
- Vérification du statut d'abonnement

### Gestion
- Régénération d'un nouveau QR code
- Désactivation du code actuel
- Historique des accès

## 3. Gestion des Cours et Planning

### Création de Cours (Admin/Manager)
- Nom et description
- Sélection de catégorie
- Assignation du coach
- Capacité maximale
- Durée en minutes
- Niveau de difficulté

### Planification
- Ajout d'horaires récurrents
- Jours de la semaine + heure de début/fin
- Activation/désactivation de créneaux
- Gestion de plusieurs cours en parallèle

### Consultation (Adhérent)
- Liste de tous les cours actifs
- Filtrage par catégorie ou difficulté
- Affichage des horaires disponibles
- Détails du coach et des places restantes

## 4. Système de Réservations

### Réserver un Cours (Adhérent)
- Sélection du cours et créneau
- Vérification de l'abonnement actif
- Vérification de la capacité
- Confirmation de la réservation
- Notification de confirmation

### Annuler une Réservation
- Annulation jusqu'à 24h avant le cours
- Raison optionnelle
- Notification au coach
- Libération de la place

### Gestion de la Présence (Coach)
- Liste des inscrits
- Marquage de présence/absence
- Enregistrement automatique au scan QR

### Historique
- Liste complète des réservations passées
- Filtrage par statut (confirmée, annulée, absente)
- Export possible

## 5. Gestion des Abonnements

### Types d'Abonnements
- **Mensuel**: 49.99€ - Accès illimité 1 mois
- **Trimestriel**: 129.99€ - Accès illimité 3 mois
- **Annuel**: 449.99€ - Accès illimité 12 mois
- **Premium**: 99.99€ - Accès + coaching
- **Coaching Personnel**: 199.99€ - Coaching intensif

### Fonctionnalités
- Activation immédiate
- Renouvellement automatique optionnel
- Gel temporaire (pour blessure, vacation)
- Historique complet des abonnements

### Alertes
- 7 jours avant expiration
- Rappel de renouvellement
- Option de mise à niveau

## 6. Système de Paiement

### Méthodes Acceptées
- Carte bancaire
- Virement bancaire
- PayPal
- Espèces (enregistrement manuel)

### Fonctionnalités
- Paiement sécurisé
- Factures générées
- Historique complet
- Remboursements possibles

## 7. Boutique et Buvette

### Produits
- Compléments alimentaires
- Boissons sportives
- Articles de fitness
- Équipements

### Gestion du Stock
- Suivi en temps réel
- Alertes stock faible
- Mouvements de stock tracés
- Réapprovisionnement

### Commande
- Précommande de produits
- Date de retrait flexible
- Notes pour commande personnalisée
- Suivi du statut

### États des Produits
- Disponible
- Bientôt épuisé (≤ seuil de réapprovisionnement)
- Rupture de stock

## 8. Système de Notifications

### Types
- Confirmation de réservation
- Annulation de cours
- Changement d'horaire
- Expiration d'abonnement
- Commande prête
- Alertes de surfréquentation

### Canaux
- Notification in-app
- Historique dans l'application
- (Email optionnel en v2)

## 9. Contrôle d'Accès et Surfréquentation

### Détection
- Scan QR à l'entrée
- Vérification de l'abonnement
- Enregistrement du timestamp

### Alertes
- Notification quand 90% de capacité
- Alerte critique à 100%
- Dashboard manager en temps réel

## 10. Tableaux de Bord Personnalisés

### Dashboard Adhérent
- Prochains cours réservés
- Abonnement actif (date d'expiration)
- Nombre de séances ce mois
- Progression personnelle
- Notifications non lues
- Bouton d'accès QR code

### Dashboard Coach
- Cours du jour
- Liste des participants
- Taux de présence
- Historique personnel
- Clients suivis
- Statistiques de performance

### Dashboard Manager/Admin
- Statistiques globales
- Taux d'occupation
- Nombre d'adhérents actifs
- Revenus du mois
- Cours les plus populaires
- Alertes de surfréquentation
- Abonnements expirant bientôt
- Stock critique
- Nombre de coachs

## 11. Gestion des Utilisateurs (Admin)

### Création/Modification
- Création manuelle de comptes
- Attribution de rôles
- Activation/désactivation
- Modification des informations

### Rôles
- Admin: Accès complet
- Manager: Gestion courante
- Coach: Ses cours et clients
- Member: Accès membre

## 12. Rapports et Statistiques

### Disponibles
- Rapport d'activité mensuel
- Rapport de fréquentation par cours
- Rapport financier
- Rapport d'adhésion
- Rapport de stock

### Export
- Format CSV/Excel
- Filtrage par date
- Personnalisation

## 13. Interface Responsive

### Mobile (Adhérent)
- Navigation simplifiée
- QR code en avant-plan
- Boutons tactiles larges
- Consultation facile des réservations

### Desktop (Coach/Manager)
- Vue complète du dashboard
- Tableau de gestion plus large
- Statistiques détaillées
- Édition de contenu

## 14. Sécurité

- Authentification par token Bearer
- Hachage bcrypt des mots de passe
- Protection CSRF
- Validation côté serveur et client
- Logs d'activité (v2)
- Permissions par rôle

## Raccourcis de Navigation

### Pour les Adhérents
- Accueil → Réservation rapide
- Cours → Filtrage intelligent
- Abonnement → Renouvellement un clic

### Pour les Coachs
- Dashboard → Vue du jour immédiate
- Mes cours → Gestion facile

### Pour les Managers
- Dashboard → Vue globale
- Alertes → Actions prioritaires
