# 🎓 Formation Platform — Laravel 10

Plateforme bilingue (FR/EN) de gestion de formations professionnelles.

---

## 🚀 Installation rapide

```bash
# 1. Cloner le projet
git clone https://github.com/ysfbhl/formation-platform.git
cd formation-platform

# 2. Installer les dépendances
composer install

# 3. Copier et configurer .env
cp .env.example .env
php artisan key:generate

# 4. Configurer la base de données dans .env
DB_DATABASE=formation_platform
DB_USERNAME=root
DB_PASSWORD=

# 5. Créer la base de données
mysql -u root -e "CREATE DATABASE formation_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Migrations + Seeders
php artisan migrate --seed

# 7. Storage link
php artisan storage:link

# 8. Lancer le serveur
php artisan serve
```

---

## 🔑 Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Super Admin | superadmin@formation.com | password |
| Admin | admin@formation.com | password |
| Formateur | trainer@formation.com | password |

---

## 📁 Structure

```
app/
├── Console/            # Scheduler + Commands
├── Enums/              # FormationStatus, EnrollmentStatus, SessionMode, SessionStatus, FormationLevel
├── Helpers/            # helpers.php (format_price, status_badge, locale_route...)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/      # Dashboard, Formation, Category, User, Session, Enrollment, Post, Contact
│   │   ├── Api/        # Auth, Formation, Enrollment API
│   │   ├── Auth/       # Login, Register, ForgotPassword, ResetPassword, Verification
│   │   └── Public/     # Home, Formation, Post, Contact, Enrollment
│   └── Middleware/     # SetLocale, CheckUserActive, TrackActivity
├── Mail/               # Welcome, EnrollmentCreated/Confirmed/Cancelled, ContactReceived, SessionReminder
├── Models/             # User, Category, Formation, FormationSession, Enrollment, Post, Contact, ActivityLog
├── Providers/
└── Traits/             # HasSlug, HasSeo, LogsActivity
```

---

## ⚙️ Fonctionnalités

- ✅ Auth complète (inscription, connexion, reset password, vérification email)
- ✅ Rôles & permissions (Spatie) : Super Admin / Admin / Formateur / Participant
- ✅ CRUD : Formations, Catégories, Sessions, Inscriptions, Articles, Utilisateurs
- ✅ Interface bilingue FR/EN (layout + contenu + URLs)
- ✅ URLs SEO-friendly avec slugs automatiques (`/fr/formations/marketing-digital`)
- ✅ AJAX : formulaire contact, suppression, changement de statut, recherche instantanée
- ✅ Middlewares : SetLocale, CheckUserActive, TrackActivity
- ✅ Enums : FormationStatus, EnrollmentStatus, SessionMode, SessionStatus, FormationLevel
- ✅ Traits : HasSlug, HasSeo, LogsActivity
- ✅ Helpers : format_price, status_badge, locale_route, t_field, encrypt_id, format_duration
- ✅ Emails : Welcome, EnrollmentCreated, EnrollmentConfirmed, EnrollmentCancelled, ContactReceived, SessionReminder
- ✅ Scheduler : rappels sessions, archivage automatique, rapport hebdomadaire
- ✅ API REST (Sanctum) : formations, catégories, auth, profil, inscriptions
- ✅ Seeders : rôles, permissions, admin, catégories, formations
- ✅ Factories : User, Formation, Enrollment

---

## 🛣️ Routes principales

```
GET  /{locale}/                     → Page d'accueil
GET  /{locale}/formations           → Liste formations
GET  /{locale}/formations/{slug}    → Détail formation
GET  /{locale}/blog                 → Blog
GET  /{locale}/contact              → Contact

GET  /admin                         → Dashboard
GET  /admin/formations              → CRUD Formations
GET  /admin/categories              → CRUD Catégories
GET  /admin/sessions                → CRUD Sessions
GET  /admin/enrollments             → CRUD Inscriptions
GET  /admin/users                   → CRUD Utilisateurs
GET  /admin/posts                   → CRUD Articles

GET  /api/v1/formations             → API formations (public)
GET  /api/v1/categories             → API catégories (public)
POST /api/v1/auth/login             → API login
GET  /api/v1/auth/profile           → API profil (sanctum)
GET  /api/v1/enrollments            → API mes inscriptions (sanctum)
```

---

## 🔧 Stack technique

- **Framework** : Laravel 10
- **Auth** : Laravel Auth + Sanctum (API)
- **Rôles** : Spatie Laravel Permission
- **Frontend** : Bootstrap 5.3 + Bootstrap Icons
- **DB** : MySQL
- **Queue** : Sync (configurable → Redis/DB)
- **Scheduler** : Laravel Task Scheduling

---

## 📝 Notes

- Les slugs FR et EN sont générés automatiquement via le trait `HasSlug`
- Le changement de langue est persisté en session et dans le profil utilisateur
- Les emails sont en queue (`->queue()`) — configurer `QUEUE_CONNECTION=database` en prod
- Activer le scheduler en prod : `* * * * * php /path/to/artisan schedule:run`
