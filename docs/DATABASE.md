# Modèle de Données PostgreSQL - I-Gym

## Vue d'ensemble

Le modèle de données I-Gym est conçu de manière normalisée pour supporter tous les rôles utilisateurs et fonctionnalités de la plateforme.

## Diagramme Entité-Relation

```
users --< role_user >-- roles
  |                       |
  +-- memberships         +-- permissions
  |-- payments            
  |-- reservations        
  |-- attendances         
  |-- qr_codes            
  |-- accesses            
  |-- notifications       
  |-- orders              
  +-- coaching_sessions   

courses --< course_schedules >-- reservations
  |                                   |
  |                                   +-- attendances
  +-- course_categories

coaches --< coaching_sessions
  |-- coach_clients >-- users
  +-- courses

products --< order_items >-- orders
  |-- stock_movements

```

## Description des Tables

### 1. users
Stocke tous les utilisateurs du système.

| Colonne | Type | Notes |
|---------|------|-------|
| id | BIGINT PK | |
| firstname | VARCHAR(100) | Prénom |
| lastname | VARCHAR(100) | Nom |
| email | VARCHAR(150) UNIQUE | |
| phone | VARCHAR(20) | Téléphone optionnel |
| date_of_birth | DATE | |
| gender | ENUM | male, female, other |
| address | VARCHAR(255) | |
| city | VARCHAR(100) | |
| postal_code | VARCHAR(20) | |
| country | VARCHAR(100) | |
| password | VARCHAR(255) | Hachage bcrypt |
| avatar_url | VARCHAR(255) | |
| is_active | BOOLEAN | Par défaut: true |
| email_verified_at | TIMESTAMP | |
| last_login_at | TIMESTAMP | |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### 2. roles
Définit les rôles disponibles.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| name | VARCHAR(50) UNIQUE |
| description | VARCHAR(255) |

**Rôles prédéfinis:**
- admin
- manager
- coach
- member

### 3. role_user (Pivot)
Associe les utilisateurs aux rôles.

### 4. memberships
Gère les abonnements des adhérents.

| Colonne | Type | Notes |
|---------|------|-------|
| id | BIGINT PK | |
| user_id | BIGINT FK | Reference users |
| membership_type | ENUM | monthly, quarterly, annual, premium, personal_coaching |
| start_date | DATE | |
| end_date | DATE | |
| status | ENUM | active, expired, suspended, cancelled |
| auto_renew | BOOLEAN | Renouvellement automatique |
| price | DECIMAL(10,2) | Montant payé |
| freeze_until | DATE | Date jusqu'à laquelle gelé |
| freeze_reason | VARCHAR(255) | Raison du gel |

### 5. payments
Historique des paiements.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK |
| membership_id | BIGINT FK |
| amount | DECIMAL(10,2) |
| currency | VARCHAR(3) |
| method | ENUM |
| status | ENUM |
| transaction_id | VARCHAR(100) UNIQUE |
| paid_at | TIMESTAMP |

### 6. qr_codes
Codes QR personnalisés des adhérents.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK UNIQUE |
| code | VARCHAR(255) UNIQUE |
| path | VARCHAR(255) |
| is_active | BOOLEAN |
| expires_at | TIMESTAMP |

### 7. accesses
Historique des accès physiques.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK |
| qr_code_id | BIGINT FK |
| accessed_at | TIMESTAMP |
| facility | VARCHAR(100) |
| ip_address | VARCHAR(45) |

### 8. course_categories
Catégories de cours.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| name | VARCHAR(100) |
| description | TEXT |
| icon | VARCHAR(100) |
| color | VARCHAR(20) |

### 9. coaches
Profils des coachs.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK |
| specializations | JSON |
| bio | TEXT |
| experience_years | INT |
| certifications | JSON |
| hourly_rate | DECIMAL(10,2) |
| availability_status | ENUM |
| profile_image_url | VARCHAR(255) |

### 10. courses
Cours disponibles.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| name | VARCHAR(150) |
| description | TEXT |
| course_category_id | BIGINT FK |
| coach_id | BIGINT FK |
| capacity | INT |
| duration_minutes | INT |
| difficulty_level | ENUM |
| room | VARCHAR(100) |
| is_active | BOOLEAN |

### 11. course_schedules
Horaires des cours.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| course_id | BIGINT FK |
| day_of_week | INT | 0-6 (dimanche-samedi) |
| start_time | TIME |
| end_time | TIME |
| is_active | BOOLEAN |

### 12. reservations
Réservations des adhérents.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK |
| course_id | BIGINT FK |
| course_schedule_id | BIGINT FK |
| status | ENUM | confirmed, cancelled, no-show |
| reserved_at | TIMESTAMP |
| cancelled_at | TIMESTAMP |
| cancellation_reason | VARCHAR(255) |

### 13. attendances
Présences enregistrées.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK |
| course_id | BIGINT FK |
| course_schedule_id | BIGINT FK |
| reservation_id | BIGINT FK |
| check_in_time | TIMESTAMP |
| check_out_time | TIMESTAMP |
| duration_minutes | INT |
| check_in_method | ENUM | qr_code, manual, api |

### 14. coaching_sessions
Sessions de coaching personnel.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| coach_id | BIGINT FK |
| client_id | BIGINT FK |
| scheduled_date | DATE |
| scheduled_time | TIME |
| duration_minutes | INT |
| status | ENUM |
| notes | TEXT |
| completed_at | TIMESTAMP |

### 15. coach_clients (Pivot)
Relation coach-client.

| Colonne | Type |
|---------|------|
| coach_id | BIGINT FK PK |
| client_id | BIGINT FK PK |
| start_date | DATE |
| end_date | DATE |
| status | ENUM |

### 16. products
Produits de la boutique.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| name | VARCHAR(150) |
| description | TEXT |
| category | VARCHAR(100) |
| price | DECIMAL(10,2) |
| image_url | VARCHAR(255) |
| stock_quantity | INT |
| status | ENUM |
| reorder_level | INT |
| is_available | BOOLEAN |

### 17. orders
Commandes.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK |
| order_number | VARCHAR(50) UNIQUE |
| total_amount | DECIMAL(10,2) |
| status | ENUM |
| pickup_date | DATE |
| ordered_at | TIMESTAMP |
| pickup_at | TIMESTAMP |
| notes | TEXT |

### 18. order_items
Articles d'une commande.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| order_id | BIGINT FK |
| product_id | BIGINT FK |
| quantity | INT |
| unit_price | DECIMAL(10,2) |
| subtotal | DECIMAL(10,2) |

### 19. stock_movements
Mouvements de stock.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| product_id | BIGINT FK |
| movement_type | ENUM |
| quantity | INT |
| reference_id | VARCHAR(100) |
| notes | TEXT |
| recorded_by | BIGINT FK |

### 20. notifications
Notifications utilisateur.

| Colonne | Type |
|---------|------|
| id | BIGINT PK |
| user_id | BIGINT FK |
| title | VARCHAR(200) |
| message | TEXT |
| type | ENUM |
| related_id | BIGINT |
| is_read | BOOLEAN |
| read_at | TIMESTAMP |
| sent_at | TIMESTAMP |

### 21. personal_access_tokens
Tokens Sanctum pour authentification API.

## Indexs

Les indexes sont créés sur:
- users.email
- users.is_active
- memberships.user_id, status, end_date
- payments.user_id, status, paid_at
- qr_codes.user_id, code
- accesses.user_id, accessed_at
- courses.coach_id, is_active
- course_schedules.course_id
- reservations.user_id, course_id, status
- attendances.user_id, course_id, check_in_time
- coaching_sessions.coach_id, client_id, scheduled_date
- products.status, category
- orders.user_id, status, ordered_at
- order_items.order_id, product_id
- stock_movements.product_id, movement_type
- notifications.user_id, is_read, sent_at
- personal_access_tokens.tokenable_id
- sessions.user_id, last_activity

## Relations Importantes

1. **Un utilisateur peut avoir plusieurs rôles** (role_user est une table de liaison)
2. **Un adhérent peut avoir plusieurs abonnements** (actifs et expirés)
3. **Un cours peut avoir plusieurs horaires**
4. **Un utilisateur peut avoir plusieurs réservations** pour différents cours
5. **Un coach peut avoir plusieurs clients**
6. **Les mouvements de stock tracent chaque changement**

## Considérations de Performance

- Utiliser les indexes pour les recherches fréquentes
- Archiver les vieilles notifications et accès
- Les préagrégations peuvent être calculées périodiquement
- Considérer la partitioning pour les grandes tables
