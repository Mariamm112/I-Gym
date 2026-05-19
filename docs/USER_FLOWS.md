# Parcours Utilisateurs Principaux - I-Gym

## 1. Parcours d'Inscription et Première Connexion (Adhérent)

```
[Accueil] → [Clic "S'inscrire"]
    ↓
[Formulaire d'inscription]
    ├─ Prénom, Nom
    ├─ Email, Téléphone
    ├─ Date de naissance
    ├─ Adresse (optionnel)
    └─ Mot de passe
    ↓
[Validation des données]
    ↓
[Création du compte + rôle "member"]
    ↓
[Génération du QR code]
    ↓
[Redirection vers le dashboard]
    ↓
[Affichage du QR code + conseils]
```

**Durée estimée**: 2-3 minutes

---

## 2. Parcours de Réservation d'un Cours (Adhérent)

```
[Dashboard] → [Clic "Cours"]
    ↓
[Liste de tous les cours actifs]
    ├─ Filtres: Catégorie, Difficulté
    └─ Affichage: Nom, Coach, Horaires, Places restantes
    ↓
[Clic sur un cours]
    ↓
[Détails du cours + horaires]
    ├─ Description
    ├─ Coach (Bio, spécialité)
    └─ Créneaux disponibles
    ↓
[Sélection d'un créneau]
    ↓
[Vérification]
    ├─ Abonnement actif? ✓
    ├─ Capacité disponible? ✓
    └─ Pas de conflit d'horaire? ✓
    ↓
[Confirmation de la réservation]
    ↓
[Notification de confirmation]
    ↓
[Ajout au calendrier personnel]
```

**Durée estimée**: 1-2 minutes

---

## 3. Parcours d'Annulation de Réservation (Adhérent)

```
[Dashboard] → [Clic "Mes réservations"]
    ↓
[Liste des réservations actives]
    ↓
[Clic sur une réservation]
    ↓
[Détails + bouton "Annuler"]
    ↓
[Clic "Annuler"]
    ↓
[Confirmation + Raison (optionnel)]
    ↓
[Suppression de la réservation]
    ↓
[Place libérée]
    ↓
[Notification au coach]
    ↓
[Notification de confirmation à l'adhérent]
```

**Durée estimée**: 30 secondes

---

## 4. Parcours de Consultation et Renouvellement d'Abonnement (Adhérent)

```
[Dashboard] → [Clic "Abonnement"]
    ↓
[Affichage de l'abonnement actif]
    ├─ Type (Monthly, Annual, etc.)
    ├─ Date de début
    ├─ Date d'expiration
    ├─ Montant
    └─ Statut (Actif, Expirant bientôt)
    ↓
[Option 1: Abonnement actif - Bouton "Renouveler"]
    ├─ Clic "Renouveler"
    ├─ Sélection du type (même ou différent)
    ├─ Confirmation
    └─ Paiement
    ↓
[Option 2: Abonnement absent]
    ├─ Affichage des forfaits disponibles
    ├─ Sélection d'un forfait
    ├─ Processus de paiement
    └─ Activation immédiate
    ↓
[Historique des paiements] (visible en bas)
```

**Durée estimée**: 2-3 minutes

---

## 5. Parcours de Commande à la Boutique (Adhérent)

```
[Dashboard] → [Clic "Boutique"]
    ↓
[Affichage des produits]
    ├─ Grille de produits
    ├─ Filtres: Catégorie
    └─ États: Disponible, Bientôt épuisé, Rupture
    ↓
[Ajouter au panier]
    ├─ Clic "Ajouter"
    ├─ Quantité (s'il n'y a pas de stock)
    └─ Confirmation
    ↓
[Visualisation du panier (côté droit)]
    ├─ Liste des articles
    ├─ Total
    └─ Bouton "Passer la commande"
    ↓
[Clic "Passer la commande"]
    ↓
[Formulaire de commande]
    ├─ Date de retrait
    ├─ Notes (optionnel)
    └─ Confirmation
    ↓
[Création de la commande]
    ↓
[Stock déduit]
    ↓
[Notification de confirmation]
    ↓
[Suivi de la commande possible via "Mes commandes"]
```

**Durée estimée**: 3-5 minutes

---

## 6. Parcours de Présence au Cours (Adhérent + Système)

```
[Adhérent arrive au complexe]
    ↓
[Scanner son QR code à l'entrée]
    ↓
[Vérification du QR code]
    ├─ QR code valide?
    ├─ Abonnement actif?
    └─ Accès autorisé
    ↓
[Enregistrement de l'accès]
    ↓
[Notification "Accès autorisé"]
    ↓
[Au début du cours]
    ├─ Coach scanne le QR des participants
    └─ OU adhérent valide sa présence via l'app
    ↓
[Enregistrement automatique de la présence]
    ↓
[Fin du cours]
    ├─ Check-out automatique (après durée du cours)
    └─ OU manuel par le coach
    ↓
[Historique de présence mis à jour]
```

**Durée estimée**: 10 secondes (accès) + 30 secondes (présence)

---

## 7. Parcours du Coach - Gestion de Cours

```
[Coach se connecte]
    ↓
[Dashboard Coach]
    ├─ Cours du jour
    ├─ Participants attendus
    └─ Taux de présence
    ↓
[Clic sur un cours]
    ↓
[Détails du cours]
    ├─ Liste des participants
    ├─ Capacité
    ├─ Durée
    └─ Salle
    ↓
[Gérer la présence]
    ├─ Scanner QR codes des participants
    ├─ Cocher présence manuelle
    └─ Enregistrer absences
    ↓
[Fin du cours]
    ├─ Clic "Terminer le cours"
    ├─ Rapport de fin
    └─ Sauvegarde
    ↓
[Notification aux participants]
```

**Durée estimée**: 5-10 minutes par cours

---

## 8. Parcours du Manager - Vue Globale

```
[Manager se connecte]
    ↓
[Dashboard Admin]
    ├─ Statistiques globales
    ├─ Alertes importantes
    ├─ Tendances
    └─ Rapports
    ↓
[Option 1: Gestion des utilisateurs]
    ├─ Voir tous les adhérents
    ├─ Gérer les rôles
    ├─ Créer manuellement des comptes
    └─ Désactiver des comptes
    ↓
[Option 2: Gestion des cours]
    ├─ Créer un nouveau cours
    ├─ Éditer les cours
    ├─ Planifier les horaires
    └─ Assigner des coachs
    ↓
[Option 3: Gestion de la boutique]
    ├─ Ajouter des produits
    ├─ Gérer le stock
    ├─ Voir les commandes
    └─ Marquer prêt pour retrait
    ↓
[Option 4: Génération de rapports]
    ├─ Rapport d'activité
    ├─ Rapport financier
    ├─ Rapport d'adhésion
    └─ Export CSV/Excel
```

**Durée estimée**: Varie selon les actions

---

## 9. Parcours de Gestion des Alertes de Surfréquentation

```
[Coach/Adhérent réserve un cours]
    ↓
[Vérification de la capacité]
    ├─ Capacité < 90% → Confirmation
    ├─ Capacité 90-100% → Alerte visuelle
    └─ Capacité = 100% → Refus + message
    ↓
[Si 90% atteint]
    ├─ Notification au manager
    ├─ Badge d'alerte sur le cours
    └─ Affichage en rouge
    ↓
[Manager peut]
    ├─ Augmenter la capacité
    ├─ Créer un cours supplémentaire
    └─ Fermer les réservations
```

**Durée estimée**: Actions instantanées

---

## 10. Parcours du QR Code

```
[Adhérent reçoit un QR code]
    ├─ À l'inscription
    ├─ Page "Mon QR Code"
    └─ Email (optionnel)
    ↓
[Consultation du QR code]
    ├─ Visualisation directe dans l'app
    └─ Téléchargement/impression
    ↓
[Utilisation]
    ├─ Scan à l'entrée (contrôle d'accès)
    ├─ Scan au début du cours (présence)
    └─ Validation rapide
    ↓
[Historique des utilisations]
    ├─ Accès tracés
    ├─ Présences enregistrées
    └─ Consulté dans le profil
    ↓
[Gestion]
    ├─ Régénération si perdu
    ├─ Désactivation manuelle
    └─ Expiration automatique annuelle
```

---

## Flux de Données Critiques

### Flux 1: Réservation → Présence
```
Réservation créée
    → Confirmation envoyée
    → Présence potentielle marquée
    → Historique de l'adhérent mis à jour
    → Statistiques du coach mises à jour
    → Taux d'occupation du cours mis à jour
```

### Flux 2: Paiement → Abonnement
```
Paiement effectué
    → Validation
    → Abonnement créé
    → Notifications envoyées
    → QR code généré (si nouveau)
    → Accès activé
```

### Flux 3: Commande → Livraison
```
Commande créée
    → Stock déduit
    → Notification au manager
    → Status: "Preparing"
    → Status: "Ready"
    → Notification à l'adhérent
    → Pickup par adhérent
    → Status: "Picked up"
```

---

## Temps d'exécution typiques

| Action | Durée |
|--------|-------|
| Inscription | 2-3 min |
| Réservation | 1-2 min |
| Accès (QR scan) | 5-10 sec |
| Commande boutique | 3-5 min |
| Renouvellement abonnement | 2-3 min |
| Consultation profil | 1 min |
