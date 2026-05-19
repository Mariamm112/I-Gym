# Architecture Technique - I-Gym

## Vue d'ensemble globale

```
┌─────────────────────────────────────────────────────────────────┐
│                       CLIENT (React 18)                         │
│  ┌──────────────┬──────────────┬──────────────┬──────────────┐  │
│  │  Adhérent    │   Coach      │   Manager    │  Admin       │  │
│  │  (Mobile)    │  (Desktop)   │  (Desktop)   │ (Desktop)    │  │
│  └──────────────┴──────────────┴──────────────┴──────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                            │ HTTPS/API REST
┌─────────────────────────────────────────────────────────────────┐
│              BACKEND (Laravel 11 - REST API)                    │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │              Route Layer (api.php)                        │ │
│  │  - /api/auth      /api/courses    /api/reservations     │ │
│  │  - /api/qr-codes  /api/memberships  /api/shop           │ │
│  │  - /api/notifications   /api/dashboard                   │ │
│  └────────────────────────────────────────────────────────────┘ │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │          Controllers Layer (Http/Controllers/Api)        │ │
│  │  - AuthController      - CourseController                 │ │
│  │  - ReservationController  - QRCodeController             │ │
│  │  - MembershipController   - ShopController               │ │
│  │  - DashboardController    - NotificationController       │ │
│  └────────────────────────────────────────────────────────────┘ │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │  Business Logic Layer (Services)                          │ │
│  │  - QRCodeService        - ReservationService             │ │
│  │  - MembershipService    - PaymentService                 │ │
│  │  - NotificationService  - AnalyticsService               │ │
│  └────────────────────────────────────────────────────────────┘ │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │           Models Layer (Eloquent ORM)                     │ │
│  │  - User          - Course       - Reservation             │ │
│  │  - Membership    - Payment      - QRCode                  │ │
│  │  - Product       - Order        - Notification            │ │
│  │  - Coach         - Access       - etc.                    │ │
│  └────────────────────────────────────────────────────────────┘ │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │     Middleware (Authentification, Validation, etc.)       │ │
│  │  - auth:sanctum        - throttle                         │ │
│  │  - cors               - role-based permissions            │ │
│  └────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
                            │ SQL
┌─────────────────────────────────────────────────────────────────┐
│           DATABASE (PostgreSQL 15)                              │
│  ┌──────────────┬──────────────┬──────────────┬──────────────┐  │
│  │   Utilisateurs│   Cours      │   Réservations│ Boutique    │  │
│  │  & Rôles     │   & Planning │   & Présences│ & Commandes  │  │
│  │              │              │              │              │  │
│  │  users       │  courses     │ reservations │  products   │  │
│  │  roles       │  categories  │ attendances  │  orders     │  │
│  │  membership  │  schedules   │ accesses     │  stock_move │  │
│  │  payments    │  coaches     │              │  order_items│  │
│  │  qr_codes    │              │              │              │  │
│  │  notify      │              │              │              │  │
│  └──────────────┴──────────────┴──────────────┴──────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                            │ File Storage
┌─────────────────────────────────────────────────────────────────┐
│              FILE STORAGE (Storage/QR Codes)                    │
│  - storage/app/qrcodes/{user_id}_{timestamp}.png              │
│  - storage/app/products/images/                                │
│  - storage/logs/                                               │
└─────────────────────────────────────────────────────────────────┘
```

## Stack Technologique Détaillé

### Frontend (Client-side)

**Framework & Librairies:**
- **React 18.2** - UI framework
- **React Router v6** - Navigation
- **Vite 5.0** - Bundler et dev server
- **Tailwind CSS 3.4** - Styling
- **Zustand 4.4** - State management
- **Axios 1.6** - HTTP client
- **Date-fns 2.30** - Date manipulation
- **Framer Motion 10.16** - Animations
- **React Icons 4.12** - Icon library
- **React Hot Toast 2.4** - Notifications
- **QR Code Styling** - QR code generation
- **Recharts 2.10** - Graphiques

**Build & Tooling:**
- ES Modules
- TypeScript support
- ESLint + Prettier
- Hot Module Replacement (HMR)

### Backend (Server-side)

**Framework & Librairies:**
- **Laravel 11** - Framework PHP
- **Laravel Sanctum 4.0** - API authentication
- **Spatie Permission 6.0** - Role management
- **Endroid QR Code 5.0** - QR generation
- **Laravel CORS 2.0** - CORS support
- **PHPUnit 11** - Testing
- **Pest 2.0** - Testing framework

**Base de Données:**
- **PostgreSQL 15+**
- **Eloquent ORM** - Query builder

**Serveur:**
- PHP 8.2+
- Apache/Nginx
- Composer

### Base de Données

**Système:** PostgreSQL 15+
**Total des tables:** 21
**Relations:** Bien définies avec contraintes d'intégrité
**Indexes:** Stratégiquement placés

## Schéma d'Authentification

```
┌─────────────────┐
│  Client (React) │
└────────┬────────┘
         │
         │ POST /api/auth/login
         ├─ email, password
         │
    ┌────▼────────────────────┐
    │  Laravel Sanctum        │
    │  Generate Token         │
    └────┬────────────────────┘
         │
         │ Bearer Token returned
         │
    ┌────▼──────────────────────┐
    │  Store in Session/Storage │
    └────┬──────────────────────┘
         │
         │ Subsequent requests
         ├─ Authorization: Bearer {token}
         │
    ┌────▼─────────────────────────┐
    │  Middleware auth:sanctum     │
    │  - Verify token             │
    │  - Load user                │
    │  - Check permissions        │
    └────┬─────────────────────────┘
         │
         │ Access granted/denied
```

## Flux de Sécurité

### Authentification
1. Inscription → validation → création utilisateur → token
2. Connexion → validation email/password → token
3. Token stocké côté client (localStorage/sessionStorage)
4. Token inclus dans headers Authorization

### Autorisation (Permissions)
1. Middleware vérifie le rôle de l'utilisateur
2. Middleware Spatie Permission
3. Policies Laravel pour vérification fine

### Protection des Données
- Hachage bcrypt des mots de passe
- HTTPS/SSL recommandé
- CSRF protection via Laravel
- XSS prevention (Blade escaping)
- SQL injection prevention (ORM)

## Flux de Réservation - Détail Technique

```
┌────────────────────────────────────────────────────────┐
│ FRONTEND: User selects course + schedule              │
└────────────────┬─────────────────────────────────────┘
                 │
        POST /api/reservations
        Body: { course_id, course_schedule_id }
                 │
┌────────────────▼─────────────────────────────────────┐
│ BACKEND: ReservationController@store                 │
│  - Validate input                                    │
│  - Find course & schedule                           │
│  - Check capacity                                   │
└────────────────┬─────────────────────────────────────┘
                 │
        ┌────────▼────────┐
        │ Capacity Check  │
        └────────┬────────┘
                 │
         ┌───────┴───────┐
         │               │
    [OK] │               │ [FULL]
        │               │
    ┌───▼──┐       ┌────▼────┐
    │Create│       │Return   │
    │Record│       │Error 422│
    └───┬──┘       └─────────┘
        │
    Create Notification
        │
    Return Reservation
        │
    Update UI
```

## Flux de Paiement

```
┌──────────────────────────────┐
│ User initiates payment       │
│ (via boutique ou abonnement) │
└──────────────┬───────────────┘
               │
        POST /shop/orders
               │
┌──────────────▼───────────────┐
│ Validate cart items          │
│ Check stock availability     │
└──────────────┬───────────────┘
               │
        ┌──────▼──────┐
        │ Payment OK? │
        └──────┬──────┘
               │
        ┌──────┴──────────┐
        │                 │
   [YES]│                 │[NO]
        │                 │
    ┌───▼──┐         ┌────▼──────┐
    │Create│         │Rollback   │
    │Order │         │Return 422 │
    └───┬──┘         └───────────┘
        │
    Deduct Stock
        │
    Create Payment Record
        │
    Send Notification
        │
    Return Order
```

## Optimisations

### Backend
- Lazy loading des relations Eloquent
- Query caching pour statistiques
- Indexs sur colonnes fréquemment cherchées
- Pagination des listes
- Rate limiting

### Frontend
- Code splitting avec React Router
- Lazy loading des images
- Compression gzip
- Cache stratégique
- Debouncing des recherches

### Database
- Indexes sur id, user_id, status, dates
- Constraints d'intégrité référentielle
- Transactions pour cohérence
- Archivage des anciennes données

## Monitoring et Logging

**Laravel:**
- Logs dans storage/logs/
- Queries loggées en développement
- Exception tracking

**Frontend:**
- Console errors
- API error handling
- Erreurs métier gérées

## Déploiement

### Structure Production

```
/var/www/igym/
├── backend/          (Laravel code)
├── frontend/         (React build - dist/)
├── .env              (Secrets)
└── nginx.conf        (Configuration)
```

### Considérations
- Environnement séparé pour prod
- Variables d'environnement sécurisées
- HTTPS obligatoire
- Backups réguliers
- Monitoring de performance

## Evolution Future

- WebSockets pour notifications temps réel
- Payment gateway integration
- Email notifications
- SMS alerts
- Mobile app native
- Analytics avancées
- Versioning de l'API
- GraphQL (alternative REST)
