# Documentation API REST - I-Gym

## Base URL

```
http://localhost:8000/api
```

## Authentification

L'API utilise les tokens Bearer (Sanctum).

```
Authorization: Bearer {token}
```

## Réponses

### Format de réussite
```json
{
  "data": { /* données */ },
  "message": "Message de succès"
}
```

### Format d'erreur
```json
{
  "message": "Message d'erreur",
  "errors": { /* détails d'erreur */ }
}
```

## Endpoints

### Authentification

#### POST /auth/register
Inscription d'un nouvel utilisateur.

**Body:**
```json
{
  "firstname": "John",
  "lastname": "Doe",
  "email": "john@example.com",
  "phone": "0612345678",
  "password": "password123",
  "password_confirmation": "password123",
  "date_of_birth": "1990-01-01",
  "gender": "male"
}
```

**Response:** 201
```json
{
  "message": "Inscription réussie",
  "user": { /* user object */ },
  "token": "token_string"
}
```

#### POST /auth/login
Connexion utilisateur.

**Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:** 200
```json
{
  "message": "Connexion réussie",
  "user": { /* user object */ },
  "token": "token_string"
}
```

#### GET /auth/profile
Récupérer le profil de l'utilisateur connecté.

**Response:** 200
```json
{
  "user": { /* user object */ }
}
```

#### PUT /auth/profile
Mettre à jour le profil.

**Body:**
```json
{
  "firstname": "Jane",
  "phone": "0612345679"
}
```

#### POST /auth/change-password
Changer le mot de passe.

**Body:**
```json
{
  "current_password": "old_password",
  "new_password": "new_password",
  "new_password_confirmation": "new_password"
}
```

#### POST /auth/logout
Déconnecter l'utilisateur.

---

### Cours

#### GET /courses
Lister tous les cours.

**Query Parameters:**
- `category` (optional): ID de la catégorie
- `difficulty` (optional): beginner, intermediate, advanced
- `page` (optional): Numéro de page

**Response:** 200
```json
{
  "data": [ /* courses array */ ],
  "meta": { "total": 10, "per_page": 15 }
}
```

#### GET /courses/:id
Détails d'un cours.

#### GET /courses/categories
Liste des catégories.

#### GET /courses/:id/capacity-status
Statut de remplissage d'un cours.

**Response:**
```json
{
  "course_id": 1,
  "capacity": 20,
  "current_registrations": 18,
  "availability": 2,
  "percentage": 90.0,
  "is_full": false,
  "is_near_capacity": true
}
```

---

### Réservations

#### GET /reservations/my
Mes réservations.

**Response:** 200
```json
{
  "data": [ /* reservations */ ],
  "meta": { "total": 5, "per_page": 15 }
}
```

#### POST /reservations
Créer une nouvelle réservation.

**Body:**
```json
{
  "course_id": 1,
  "course_schedule_id": 5
}
```

**Response:** 201

#### POST /reservations/:id/cancel
Annuler une réservation.

**Body:**
```json
{
  "reason": "Raison de l'annulation"
}
```

#### GET /reservations/available-slots?course_id=1
Créneaux disponibles pour un cours.

---

### Abonnements

#### GET /memberships/my
Mes abonnements.

#### GET /memberships/active
Mon abonnement actif.

**Response:**
```json
{
  "membership": { /* membership object */ },
  "days_remaining": 30,
  "is_expiring": false
}
```

#### POST /memberships
Créer un nouvel abonnement.

**Body:**
```json
{
  "membership_type": "monthly",
  "start_date": "2024-01-01",
  "auto_renew": false
}
```

**Types d'abonnement:**
- monthly: 49.99€
- quarterly: 129.99€
- annual: 449.99€
- premium: 99.99€
- personal_coaching: 199.99€

#### POST /memberships/:id/renew
Renouveler un abonnement.

#### POST /memberships/:id/freeze
Geler un abonnement.

**Body:**
```json
{
  "freeze_until": "2024-03-01",
  "reason": "Blessure"
}
```

#### GET /memberships/payments/history
Historique des paiements.

---

### QR Codes

#### GET /qr-codes/my
Mon QR code.

**Response:**
```json
{
  "user_id": 1,
  "code": "IGYM-1-abc123",
  "path": "/storage/qrcodes/1_1234567890.png",
  "is_active": true,
  "expires_at": "2025-01-01"
}
```

#### POST /qr-codes/regenerate
Régénérer mon QR code.

#### POST /qr-codes/verify
Vérifier un QR code (scan d'accès).

**Body:**
```json
{
  "code": "IGYM-1-abc123"
}
```

**Response:**
```json
{
  "user_id": 1,
  "full_name": "John Doe",
  "membership_active": true,
  "membership_expires": "2024-12-31",
  "access_granted": true
}
```

#### GET /qr-codes/download
Télécharger le QR code en image.

---

### Boutique

#### GET /shop/products
Lister les produits.

**Query Parameters:**
- `category` (optional)
- `status` (optional)

#### GET /shop/categories
Lister les catégories.

#### POST /shop/orders
Créer une commande.

**Body:**
```json
{
  "items": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 3, "quantity": 1 }
  ],
  "pickup_date": "2024-01-15",
  "notes": "Notes optionnelles"
}
```

**Response:** 201
```json
{
  "message": "Commande créée",
  "order": { /* order object */ }
}
```

#### GET /shop/orders/my
Mes commandes.

#### POST /shop/orders/:id/cancel
Annuler une commande.

---

### Notifications

#### GET /notifications?page=1
Mes notifications.

#### POST /notifications/:id/read
Marquer une notification comme lue.

#### POST /notifications/read-all
Marquer toutes les notifications comme lues.

---

### Tableaux de Bord

#### GET /dashboard/member
Dashboard membre.

#### GET /dashboard/coach
Dashboard coach.

#### GET /dashboard/admin
Dashboard administrateur (admin seulement).

---

## Codes de Statut

| Code | Signification |
|------|---|
| 200 | Succès |
| 201 | Créé |
| 204 | Pas de contenu |
| 400 | Mauvaise requête |
| 401 | Non authentifié |
| 403 | Non autorisé |
| 404 | Non trouvé |
| 422 | Entité non traitée |
| 429 | Trop de requêtes |
| 500 | Erreur serveur |

## Rate Limiting

- Limite: 60 requêtes par minute par utilisateur
- Headers: `X-RateLimit-Limit`, `X-RateLimit-Remaining`

## Pagination

Les endpoints listant des ressources supportent:
- `page`: Numéro de page (défaut: 1)
- `per_page`: Éléments par page (défaut: 15)

Response:
```json
{
  "data": [ /* items */ ],
  "meta": {
    "current_page": 1,
    "from": 1,
    "to": 15,
    "total": 100,
    "per_page": 15,
    "last_page": 7
  }
}
```

## Filtrage

Les endpoints LIST acceptent des paramètres de filtrage:
- `?filter[name]=value`
- `?sort=field`
- `?sort=-field` (descendant)
