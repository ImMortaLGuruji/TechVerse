# TechVerse — Web Technologies Project (`ECS303`)

This repository contains the two progressive builds of the **TechVerse** technology news platform developed for **ECS303: Web Technologies**:

- **`TechVerse_v1.0/`** — Mid-semester build: semantic HTML5 + Bootstrap 5 wireframe screens and a plain PHP + MySQL (PDO) News App with public feeds, search, category/article CRUD, and session authentication.
- **`TechVerse_v2.0/`** — Final build: redeveloped in **CodeIgniter 4 MVC** with database migrations/seeders, 4-role access control (`reader`, `reporter`, `editor`, `admin`), comment moderation, pagination, a versioned **`/api/v1` REST API** (Bearer token auth), and a **jQuery 3 AJAX** client.

## Student Details

| Field | Details |
| --- | --- |
| **Student Name** | `Vaibhav K Joshi` |
| **Registration Number** | `24UG00388` |

---

## Repository Structure

```text
.
├── TechVerse_v1.0/                 # Plain PHP + MySQL build & HTML wireframes
│   ├── wireframes/                 # 7 linked HTML5 + Bootstrap 5 wireframe screens
│   ├── src/                        # Procedural PHP pages, PDO config, auth & helpers
│   ├── db/                         # schema.sql and seed.sql
│   ├── tests/                      # Service & HTTP E2E tests
│   └── router.php                  # PHP built-in dev server router
├── TechVerse_v2.0/                 # CodeIgniter 4 MVC + REST API + jQuery build
│   ├── app/
│   │   ├── Controllers/            # Web MVC controllers + Api/V1 REST controllers
│   │   ├── Models/                 # ArticleModel, TopicModel, UserModel, CommentModel, ApiTokenModel
│   │   ├── Filters/                # AuthFilter, RoleFilter, ApiAuthFilter
│   │   ├── Database/               # Migrations & Seeds (NewsSeeder)
│   │   └── Views/                  # Shared layouts, public views, auth & admin views
│   ├── public/                     # Document root (CSS, JS, jQuery API client, uploads)
│   ├── tests/                      # CI4 service & HTTP/API E2E tests
│   ├── TechVerse_API_v1.postman_collection.json
│   ├── BUILD_COMPARISON.md         # Plain PHP vs. CodeIgniter 4 vs. REST API comparison
│   └── SECURITY_CHECKLIST.md       # Security controls summary
└── .gitignore
```

---

## Prerequisites

- **PHP 8.2+** (`pdo_mysql`, `mysqli`, `mbstring`, `intl`, `fileinfo`, `curl`)
- **MySQL 8.0+ / MariaDB**
- **Composer** (for `TechVerse_v2.0` dependencies)

---

## Database Setup

1. Start MySQL on port `3306` and import the base schema and seed data:
   ```bash
   mysql -u root -p < TechVerse_v1.0/db/schema.sql
   mysql -u root -p < TechVerse_v1.0/db/seed.sql
   ```
2. Run CodeIgniter 4 migrations and seeders in `TechVerse_v2.0/` to add the `comments` and `api_tokens` tables and all four user roles:
   ```bash
   cd TechVerse_v2.0
   php spark migrate
   php spark db:seed NewsSeeder
   ```

---

## Running the Applications

### TechVerse v1.0 (Plain PHP + Wireframes)

```bash
php -S 127.0.0.1:8001 -t TechVerse_v1.0 TechVerse_v1.0/router.php
```

- **App:** `http://127.0.0.1:8001/`
- **HTML Wireframes:** `http://127.0.0.1:8001/wireframes/index.html`

### TechVerse v2.0 (CodeIgniter 4 + REST API + jQuery)

```bash
php -S 127.0.0.1:8000 -t TechVerse_v2.0/public TechVerse_v2.0/router.php
```

- **App:** `http://localhost:8000/` *(matches `app.baseURL` in `TechVerse_v2.0/.env`)*
- **REST API Base:** `http://localhost:8000/api/v1`
- **Postman Collection:** `TechVerse_v2.0/TechVerse_API_v1.postman_collection.json`

---

## Demo Accounts

| Role | Email | Password | Access |
| --- | --- | --- | --- |
| **Admin** | `admin@techverse.io` | `admin123` | Full article, category & comment management |
| **Editor** | `editor@techverse.io` | `editor123` | Publish/unpublish articles & moderate comments |
| **Reporter** | `reporter@techverse.io` | `reporter123` | Create drafts & edit/delete own articles only |
| **Reader** | `reader@techverse.io` | `reader123` | Read, bookmark & post comments |

---

## Running Tests

Each version includes a service diagnostic suite and an HTTP end-to-end suite (run against a live local server on port `8000`):

```bash
# TechVerse v1.0
php TechVerse_v1.0/tests/test-service.php
php TechVerse_v1.0/tests/test-http-e2e.php

# TechVerse v2.0 (includes /api/v1 REST API tests)
php TechVerse_v2.0/tests/test-service.php
php TechVerse_v2.0/tests/test-http-e2e.php
```

---

## Documentation

- [TechVerse v1.0 README](TechVerse_v1.0/README.md)
- [TechVerse v2.0 README](TechVerse_v2.0/README.md)
- [Build Comparison (Plain PHP vs. CI4 vs. REST API)](TechVerse_v2.0/BUILD_COMPARISON.md)
- [Security Checklist](TechVerse_v2.0/SECURITY_CHECKLIST.md)
- [Changelog](TechVerse_v2.0/CHANGELOG.md)
