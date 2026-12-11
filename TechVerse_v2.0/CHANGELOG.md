# TechVerse Changelog

All notable changes to the **TechVerse** editorial publishing platform are documented in this file.

## [2.1.0] - 2026-12-11

### REST API v1, RBAC, Migrations & jQuery Client

- Added CodeIgniter 4 database migration (`2026-10-24-000001_CreateNewsSchema`) and seeder (`NewsSeeder`) for `topics`, `users`, `articles`, `comments`, and `api_tokens`.
- Implemented 4-role access control (`reader`, `reporter`, `editor`, `admin`) via `RoleFilter` and reporter ownership checks (IDOR protection) in `Admin` and `Api\V1\ArticlesController`.
- Added reader registration (`/register`), database-backed moderated comments (`/article/{id}/comment`, `/admin/comments`), and CI4 pagination (`paginate(10)`).
- Enabled global CI4 CSRF protection (`except: ['api/*']`) and upload MIME-type verification (`getMimeType()`).
- Built versioned REST API under `/api/v1` (`AuthController`, `ArticlesController`, `TopicsController`, `CommentsController`) with SHA-256 Bearer token authentication (`ApiAuthFilter`), CORS, and Postman collection (`TechVerse_API_v1.postman_collection.json`).
- Added jQuery 3 AJAX client (`public/assets/js/api-client.js`) for live comment posting and API consumption.
- Added `SECURITY_CHECKLIST.md` and `BUILD_COMPARISON.md`.

## [2.0.0] - 2026-11-20

### Migration from Procedural PHP to CodeIgniter 4 MVC

- Migrated legacy procedural scripts in `src/` to CodeIgniter 4.7 MVC (`app/Controllers`, `app/Models`, `app/Views`, `app/Filters`, `public/`).
- Replaced raw PDO queries with CodeIgniter 4 Query Builder models (`ArticleModel`, `TopicModel`, `UserModel`).
- Configured declarative routing in `app/Config/Routes.php` with backward-compatible `.php` routes.
- Updated `tests/test-service.php` and `tests/test-http-e2e.php` for CodeIgniter 4.
