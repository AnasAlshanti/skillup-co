# SkillUp Training & Development — Learning Management Platform 🎓

منصة أكاديمية تعليمية متكاملة (LMS) — **Laravel 13 + MySQL + Bootstrap 5** — ثنائية اللغة (عربي RTL / English LTR) مع نظام شهادات موثقة برموز QR.

A complete bilingual (Arabic RTL / English LTR) educational academy platform with a QR-verified certificate system.

---

## ✨ Features | المميزات

| Feature | الميزة |
|---|---|
| Public website (hero, about, vision/mission, featured courses, categories, instructors, testimonials, stats, FAQ, contact) | موقع عام كامل بجميع الأقسام |
| Courses catalog with search + category/level filters | صفحة دورات مع بحث وتصفية |
| Course details (curriculum, requirements, reviews, enrollment) | تفاصيل الدورة والمنهج والتسجيل |
| **Certificate verification by ID or QR code** | **التحقق من الشهادات برقم الشهادة أو QR** |
| Printable A4 landscape certificates with QR | شهادات قابلة للطباعة بتصميم رسمي |
| Auth: register / login / logout / forgot password | نظام مصادقة كامل |
| 3 roles: Admin / Instructor / Student | ثلاثة أدوار بصلاحيات منفصلة |
| Student dashboard: courses, progress tracking, lessons, quizzes, certificates, profile | لوحة الطالب مع تتبع التقدم |
| Instructor dashboard: courses CRUD, lessons, quizzes, students | لوحة المدرب |
| Admin panel: stats + Chart.js, users, courses, categories, instructors, certificates (auto QR), settings, content (about/vision/mission/FAQ/testimonials/blog), reviews moderation, contact messages | لوحة إدارة شاملة |
| AR/EN switch, RTL/LTR, saved per session | نظام لغتين كامل |
| Dark mode (persisted) | وضع داكن |
| JWT REST API (`/api/*`) | واجهة API بتوثيق JWT |

## 🔑 Demo Accounts | حسابات تجريبية

| Role | Email | Password |
|---|---|---|
| Admin | `admin@skillup.ps` | `password` |
| Instructor | `instructor@skillup.ps` | `password` |
| Student | `student@skillup.ps` | `password` |

---

## 🚀 Run Locally | التشغيل محلياً

### Requirements
- PHP ≥ 8.2 with extensions: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`
- Composer
- MySQL / MariaDB (e.g. XAMPP)

### Steps

```bash
# 1. Install dependencies
composer install

# 2. Environment
copy .env.example .env      # then edit DB_* values
php artisan key:generate

# 3. Create the database (MySQL)
#    CREATE DATABASE skillup_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 4. Migrate + seed demo data (users, courses, certificates with QR...)
php artisan migrate --seed

#    — OR import the ready SQL dump instead:
#    mysql -u root skillup_academy < database/skillup_academy.sql

# 5. Serve
php artisan serve
# → http://127.0.0.1:8000
```

`.env` essentials:

```env
APP_URL=http://127.0.0.1:8000   # used inside certificate QR links
DB_CONNECTION=mysql
DB_DATABASE=skillup_academy
DB_USERNAME=root
DB_PASSWORD=
```

> **Note:** QR codes embed `APP_URL`. If you change the domain, regenerate QRs from Admin → Certificates → 🔄.

---

## 📁 Project Structure | هيكلية المشروع

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Dashboard, Users, Courses, Categories, Instructors,
│   │   │                   # Certificates, Settings, Content (FAQ/testimonials/posts/reviews/messages)
│   │   ├── Api/            # JWT REST API
│   │   ├── Auth/           # Login / Register / Password reset
│   │   ├── Instructor/     # Courses, lessons, quizzes, students
│   │   └── Student/        # Learning, progress, quizzes, certificates, profile
│   └── Middleware/         # SetLocale (ar/en), EnsureRole, JwtAuth
├── Models/                 # User, Course, Category, Instructor, Lesson, Enrollment,
│                           # Certificate, Quiz, Review, Testimonial, Faq, Post, Setting...
└── Services/QrCodeService.php   # QR generation (chillerlan/php-qrcode → SVG)

resources/views/
├── layouts/                # app (public) + dashboard (role panels)
├── partials/               # navbar, footer, course-card
├── home / courses / verify / certificates(print) / auth
├── student/  instructor/  admin/

lang/ar/ui.php  lang/en/ui.php    # all interface strings
database/
├── migrations/             # full schema (16 tables)
├── seeders/DatabaseSeeder  # real SkillUp content (from the project document)
└── skillup_academy.sql     # ready-to-import dump
public/
├── css/style.css  js/app.js
├── images/ (logo.svg, course covers)
└── uploads/ (qrcodes, course images, logos)
```

## 🗄️ Database | قاعدة البيانات

`users` (roles) · `categories` · `instructors` · `courses` · `lessons` · `enrollments` · `lesson_completions` · `quizzes` · `quiz_questions` · `quiz_attempts` · `certificates` (unique number + QR + status) · `reviews` · `testimonials` · `faqs` · `posts` · `settings` · `contact_messages`

## 🔌 REST API (JWT)

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| POST | `/api/login` | — | `{email, password}` → `{token, user}` |
| GET | `/api/me` | Bearer | Current user |
| GET | `/api/courses` | — | Paginated, `?q=&category_id=` |
| GET | `/api/courses/{id}` | — | Course + lessons |
| GET | `/api/my-courses` | Bearer | Enrolled courses |
| GET | `/api/verify/{number}` | — | Certificate verification |

## 🔒 Security | الأمان

- Password hashing (bcrypt) — تشفير كلمات المرور
- CSRF protection on all forms
- Role middleware (`role:admin` …) — صلاحيات حسب الدور
- Server-side validation on every input
- JWT (HS256, 7-day expiry) for the API
- Instructors can only manage their own courses

## 🌍 Deploy | النشر على استضافة

1. Upload the project; point the domain's document root to `/public`.
2. `composer install --no-dev --optimize-autoloader`
3. Set `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.com`, real DB credentials.
4. Import `database/skillup_academy.sql` **or** run `php artisan migrate --seed`.
5. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
6. Make `storage/` and `bootstrap/cache/` writable.
7. Regenerate certificate QRs (Admin → Certificates) so they point to the new domain.
8. For shared hosting without SSH: upload a local `vendor/` folder and run the cache commands via a temporary route or hosting terminal.

---

**SkillUp Training & Development** — من الخيمة إلى المهارة… ومن المهارة إلى المستقبل 🚀
📞 WhatsApp: +970594148171
