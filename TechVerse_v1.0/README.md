# TechVerse — Technology News & Editorial Publishing Service

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-orange.svg)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com/)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED.svg)](https://www.docker.com/)

> **Curated News. Deeper Insights. A Smarter Tomorrow.**

TechVerse is a lightweight, high-performance web service and content management platform for technology news, research, and long-form editorial coverage. Built using modern PHP with PDO prepared statements, MySQL, and a clean Bootstrap 5 interface, TechVerse delivers fast page loads, rock-solid security, and an intuitive editorial administration workflow.

---

## 1. System Architecture

```text
TechVerse/
├── assets/                     # Static frontend assets
│   ├── css/styles.css          # Core custom styles & typography rules
│   └── js/app.js               # Client-side interactivity & bookmarking
├── db/                         # Database migrations and seed scripts
│   ├── schema.sql              # Production MySQL schema (DDL & indexes)
│   └── seed.sql                # Production seed data (topics, admin, stories)
├── src/                        # Core Application Source (Controllers & Views)
│   ├── config/database.php     # Environment parser & PDO connection singleton
│   ├── includes/               # Reusable server-side components
│   │   ├── auth.php            # Authentication guard, session management & CSRF
│   │   ├── header.php          # Global HTML head, meta tags, and responsive navbar
│   │   ├── footer.php          # Global footer, mobile bottom bar, drawer & scripts
│   │   └── helpers.php         # Security sanitization (XSS), formatting, and slugify
│   ├── index.php               # Public Home feed (Hero story, Top news, Latest grid)
│   ├── category.php            # Topic explorer & category-filtered stories
│   ├── article.php             # Article reader view with action stack
│   ├── search.php              # Parameterized search engine with dynamic tab counts
│   ├── saved.php               # Personal reading list and bookmarked stories
│   ├── login.php               # Editorial administration sign-in portal
│   ├── logout.php              # Session destruction & sign-out handler
│   ├── admin-articles.php      # Editorial management dashboard & KPI metrics
│   ├── article-form.php        # Story authoring & editing with file upload
│   └── delete-article.php      # CSRF-protected deletion endpoint
├── tests/                      # Automated test suites
│   ├── test-service.php        # Native PHP automated diagnostic test suite
│   └── test-http-e2e.php       # Full HTTP & session end-to-end test suite
├── uploads/                    # User-uploaded featured story images
│   └── .gitkeep                # Tracks uploads directory in version control
├── .env                        # Local active environment variables (ignored by git)
├── .env.example                # Template configuration for production deployments
├── .gitignore                  # Git repository exclusion rules
├── .htaccess                   # Apache URL rewriting & security headers
├── Dockerfile                  # Production container definition
├── docker-compose.yml          # Container orchestration (PHP 8.2 + Apache + MySQL 8)
├── index.php                   # Production Front Controller & Router
├── package.json                # Convenience run scripts
└── router.php                  # Development server router
```

---

## 2. Security Architecture

TechVerse implements security best practices across all layers:

- **100% Parameterized Queries**: Every database interaction uses PDO prepared statements with native parameter binding (`ATTR_EMULATE_PREPARES => false`). Input data is completely isolated from the SQL query syntax, providing total immunity against SQL injection attacks.
- **Cryptographic Password Hashing**: Passwords are saved using standard `PASSWORD_BCRYPT` with automated salt generation. Authentication uses timing-safe `password_verify()`.
- **Session Hijacking & Fixation Defense**: Sessions are regenerated upon successful authentication (`session_regenerate_id(true)`), and private management routes strictly verify active authenticated sessions via `require_login()`.
- **Cross-Site Request Forgery (CSRF) Mitigation**: Destructive operations (such as article deletions) require a cryptographically generated session token (`bin2hex(random_bytes(32))`) validated with `hash_equals()`.
- **Strict File Upload Validation**: The image upload handler enforces:
  1. Whitelisted file extensions (`jpg`, `jpeg`, `png`, `webp`, `gif`).
  2. Binary MIME type inspection via PHP `finfo` (`image/jpeg`, `image/png`, etc.) to prevent polyglot payloads.
  3. File size cap of 5MB.
  4. Unique non-guessable storage names (`art_<uniqid>.<ext>`) preventing directory traversal and file overwrites.
- **Cross-Site Scripting (XSS) Prevention**: All dynamic outputs are sanitized using `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` via the global `e()` helper.

---

## 3. Quick Deployment Options

### Option A: Docker Deployment (Recommended)

Run the entire stack with one command without installing local dependencies:

```bash
# Clone the repository and enter directory
cd TechVerse

# Start PHP 8.2 Apache and MySQL 8 containers
docker-compose up -d
```

- Web Service: [http://localhost:8000](http://localhost:8000)
- Database: `localhost:3307` (`techverse`)

To stop the containers:

```bash
docker-compose down
```

---

### Option B: Local Web Server (XAMPP / WAMP / Apache / Nginx)

1. **Configure MySQL**:
   - Ensure MySQL is active on port `3306`.
   - Import the schema and seed data:
     ```bash
     mysql -u root -p < db/schema.sql
     mysql -u root -p < db/seed.sql
     ```

2. **Configure Environment**:
   - Copy `.env.example` to `.env` and adjust credentials if needed:
     ```env
     DB_HOST=localhost
     DB_PORT=3306
     DB_NAME=techverse
     DB_USER=root
     DB_PASS=
     ```

3. **Start the Service**:
   ```bash
   # Using PHP's built-in web server:
   php -S 0.0.0.0:8000 router.php
   ```
   Or place the project inside your web server's document root (e.g. `htdocs/TechVerse`). Apache rewriting is preconfigured via `.htaccess`.

---

## 4. Default Administrator Credentials

| Role                        | Email                | Password   | Access Level                       |
| --------------------------- | -------------------- | ---------- | ---------------------------------- |
| **Editorial Administrator** | `admin@techverse.io` | `admin123` | Full CRUD, Publishing & Management |

Sign in at: [http://localhost:8000/login.php](http://localhost:8000/login.php)

---

## 5. Automated Diagnostics & Testing

The service includes zero-dependency automated test suites verifying database drivers, schema tables, password verification, public feeds, search queries, upload directory permissions, the full CRUD lifecycle, and real HTTP session flows:

```bash
# 1. Service and database diagnostics:
php tests/test-service.php

# 2. End-to-end HTTP, authentication, and CSRF test suite:
php tests/test-http-e2e.php
```

Sample output:

```text
=========================================================
 TECHVERSE DEPLOYABLE SERVICE VERIFICATION TEST SUITE
=========================================================

1. Testing Database & PDO Drivers...
 [PASS] PDO connection successfully established
 [PASS] Database driver is MySQL (active driver: mysql)

2. Testing Database Tables & Schema...
 [PASS] Table 'topics' exists
 [PASS] Table 'articles' exists
 [PASS] Table 'users' exists
 [PASS] Topics populated (found 6 topics)
 [PASS] Articles populated (found 6 articles)

3. Testing User Authentication & Security...
 [PASS] Admin user 'admin@techverse.io' found
 [PASS] Bcrypt password hash matches 'admin123'

4. Testing Public Prepared Statement Feeds...
 [PASS] Hero query returned: "AI Agents Are Moving From Chat to Action"
 [PASS] Top news sidebar returned 3 stories

5. Testing Search Engine...
 [PASS] Search for '%AI%' returned 3 matching stories

6. Testing Admin CRUD Lifecycle (Create, Read, Update, Delete)...
 [PASS] Article inserted with ID #10
 [PASS] Article read back from database matches title
 [PASS] Article updated and persisted
 [PASS] Article deleted and purged from database

7. Testing Storage Directory...
 [PASS] Uploads directory exists: /var/www/html/uploads
 [PASS] Uploads directory has write permissions

=========================================================
✅ ALL SERVICE DIAGNOSTICS PASSED 100% SUCCESFULLY!
The TechVerse service is ready for production deployment.
=========================================================
```

---

## 6. Endpoints Reference

| Route                | Method        | Description                                                           | Access        |
| -------------------- | ------------- | --------------------------------------------------------------------- | ------------- |
| `index.php`          | `GET`         | Home feed: Featured Hero story, Top news sidebar, Latest news grid    | Public        |
| `category.php`       | `GET`         | Topic categories 4x2 grid and category-filtered feed (`?topic=...`)   | Public        |
| `article.php`        | `GET`         | Article reader by ID (`?id=...`) or Slug (`?slug=...`)                | Public        |
| `search.php`         | `GET`         | Search articles by keyword (`?q=...`) with dynamic tab counts         | Public        |
| `saved.php`          | `GET`         | My Library: Bookmarked and saved reading list                         | Public        |
| `login.php`          | `GET`, `POST` | Editorial administrator login portal                                  | Public        |
| `logout.php`         | `GET`         | Terminates active session and redirects to login                      | Authenticated |
| `admin-articles.php` | `GET`         | Editorial dashboard, KPI metrics cards, and articles management table | Admin         |
| `article-form.php`   | `GET`, `POST` | Create or Edit story with validation & image upload (`?id=...`)       | Admin         |
| `delete-article.php` | `GET`         | Deletes article by ID with CSRF token (`?id=...&token=...`)           | Admin         |

---

## 7. License

This project is licensed under the MIT License.
