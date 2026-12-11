# TechVerse — Technology News & Editorial Publishing Service

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://www.php.net/)
[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4444.svg)](https://codeigniter.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-orange.svg)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com/)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED.svg)](https://www.docker.com/)

> **Curated News. Deeper Insights. A Smarter Tomorrow.**

TechVerse is a high-performance web service and content management platform for technology news, research, and long-form editorial coverage. Built on the **CodeIgniter 4 MVC framework**, MySQL, and Bootstrap 5, TechVerse delivers fast page loads, rock-solid security, an intuitive editorial administration workflow, and dual-compatible routing (clean modern URLs & backward-compatible `.php` routes).

---

## 1. System Architecture

```text
TechVerse/
├── app/                        # CodeIgniter 4 Application Domain
│   ├── Common.php              # Global helpers (e, slugify, article_image, format_date, auth)
│   ├── Config/                 # Framework & application configurations
│   │   ├── App.php             # Base URL, locales, security flags
│   │   ├── Database.php        # MySQL connection configuration
│   │   ├── Filters.php         # Request filter aliases & pipeline bindings
│   │   └── Routes.php          # Declarative URL routing table
│   ├── Controllers/            # Application Controllers
│   │   ├── Home.php            # Public Home feed (Hero, Top news, Latest grid)
│   │   ├── Category.php        # 4x2 topic tiles grid & topic-filtered stories
│   │   ├── Article.php         # Reader view, verified badge & discussion comments
│   │   ├── Search.php          # Parameterized search engine with tab counts
│   │   ├── Saved.php           # Library bookmarks, history, collections, preferences
│   │   ├── Auth.php            # Editorial login (bcrypt) & session regeneration
│   │   └── Admin.php           # Dashboard KPIs, table filters, CRUD & image upload
│   ├── Filters/                # Security guards & route interceptors
│   │   └── AuthFilter.php      # Redirects unauthenticated users to /login.php
│   ├── Models/                 # Database Models (Query Builder)
│   │   ├── ArticleModel.php    # Article data access, KPI aggregations & search
│   │   ├── TopicModel.php      # Category taxonomy queries
│   │   └── UserModel.php       # Editorial user accounts & authentication
│   └── Views/                  # Presentation Layer
│       ├── layouts/            # Header, footer, navigation & offcanvas drawer
│       ├── home.php            # Homepage view
│       ├── category.php        # Topics explorer view
│       ├── article.php         # Article reader view
│       ├── search.php          # Search results view
│       ├── saved.php           # Library view
│       ├── auth/login.php      # Sign-in portal
│       └── admin/              # Management dashboard & article authoring form
├── db/                         # Database migrations and seed scripts
│   ├── schema.sql              # Production MySQL schema (DDL & indexes)
│   └── seed.sql                # Production seed data (topics, admin, stories)
├── public/                     # Web Document Root
│   ├── assets/                 # Local CSS, JS bundles, icons, and SVG illustrations
│   ├── uploads/                # User-uploaded featured story images
│   ├── .htaccess               # Apache URL rewriting & security headers
│   ├── favicon.ico             # Site favicon
│   ├── robots.txt              # Search engine crawler policies
│   └── index.php               # CodeIgniter 4 Front Controller
├── tests/                      # Automated test suites
│   ├── test-service.php        # CodeIgniter 4 service diagnostics & Model verification
│   └── test-http-e2e.php       # End-to-end HTTP user journey test suite (All 9 tests)
├── writable/                   # Framework cache, logs, sessions, and debugbar data
├── .env                        # Local active environment variables (ignored by git)
├── .env.example                # Template configuration for production deployments
├── .gitignore                  # Git repository exclusion rules
├── CHANGELOG.md                # Detailed changelog of changes and migrations
├── composer.json               # PHP dependency specifications
├── composer.lock               # Deterministic dependency lockfile
├── Dockerfile                  # Container image definition
├── docker-compose.yml          # Container orchestration (PHP 8.2 + Apache + MySQL 8)
├── index.php                   # Root forwarder to public/index.php
├── package.json                # Convenience scripts
├── router.php                  # Development server router
└── spark                       # CodeIgniter 4 CLI tool
```

---

## 2. Security Architecture

TechVerse implements security best practices across all layers:

- **Query Builder & Parameterized Queries**: Every database query is mediated by CodeIgniter 4's Query Builder with automatic parameter binding. User input is completely isolated from SQL syntax, guaranteeing immunity against SQL injection.
- **Bcrypt Password Security**: Passwords are saved using standard `PASSWORD_BCRYPT`. Authentication uses timing-safe `password_verify()`.
- **Session Security & Fixation Defense**: Sessions are stored in CodeIgniter's encrypted cookie store, regenerated upon login (`session->regenerate(true)`), and protected via `AuthFilter`.
- **Cross-Site Request Forgery (CSRF) Mitigation**: Sensitive actions (such as article deletion) require a valid session CSRF token validated with `hash_equals()`.
- **Strict File Upload Validation**:
  1. Whitelisted extensions (`jpg`, `jpeg`, `png`, `webp`, `gif`).
  2. File size ceiling of 5MB.
  3. Unique random filenames (`art_<uniqid>.<ext>`) stored in `public/uploads/`.
- **Cross-Site Scripting (XSS) Prevention**: All view outputs are escaped using `e()` helper (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).

---

## 3. Quick Start & Deployment

### Option A: Local Development (Spark CLI)

```bash
# Ensure MySQL is running on port 3306
php spark serve --port 8000

# Using XAMPP
"C:\xampp\php\php.exe" spark serve --port 8000
```

Visit: [http://localhost:8000](http://localhost:8000)

### Option B: PHP Built-in Router

```bash
php -S 0.0.0.0:8000 router.php
```

Visit: [http://localhost:8000](http://localhost:8000)

### Option C: Docker Deployment

```bash
docker-compose up -d
```

- Web Service: [http://localhost:8000](http://localhost:8000)
- Database: `localhost:3307` (`techverse`)

---

## 4. Default Admin Credentials

- **Sign In URL**: [http://localhost:8000/login.php](http://localhost:8000/login.php)
- **Email**: `admin@techverse.io`
- **Password**: `admin123`

---

## 5. Automated Verification Suites

Run the automated test suites anytime:

```bash
# Service & Model Diagnostic Suite
php tests/test-service.php

# Complete HTTP End-to-End Suite (requires running server)
php tests/test-http-e2e.php
```
