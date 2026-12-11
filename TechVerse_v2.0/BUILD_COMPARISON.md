# TechVerse Build Comparison: Plain PHP vs. CodeIgniter 4 MVC vs. REST API + jQuery

## 1. Plain PHP + MySQL (`TechVerse_v1.0`)

- **Structure:** Page-per-file scripts (`src/index.php`, `src/article.php`, `src/admin-articles.php`) with shared `includes/` (`header.php`, `footer.php`, `auth.php`, `helpers.php`).
- **Strengths:** Zero framework overhead, easy to trace single request-response flow, direct PDO prepared statements.
- **Limits:** Repeated database/layout boilerplate in every file, SQL queries mixed with HTML templates, manual routing in `index.php`, and manual CSRF/session wiring.

## 2. CodeIgniter 4 MVC (`TechVerse_v2.0` Web)

- **Structure:** Clean separation into `app/Models/` (`ArticleModel`, `TopicModel`, `UserModel`, `CommentModel`), `app/Controllers/` (`Home`, `Category`, `Article`, `Search`, `Admin`, `Auth`), `app/Views/`, `app/Filters/` (`AuthFilter`, `RoleFilter`), and `app/Database/Migrations/`.
- **Gains:** Declarative routing (`Routes.php`), reusable Query Builder & pagination (`paginate()`), automatic global CSRF filter, role-based access control (`reader`, `reporter`, `editor`, `admin`), and CLI tooling (`spark migrate`, `spark db:seed`).
- **Trade-offs:** Higher initial learning curve and framework directory conventions (`composer`, `writable/`, `public/`).

## 3. Versioned REST API + jQuery AJAX (`TechVerse_v2.0` `/api/v1`)

- **Structure:** Stateless JSON endpoints under `/api/v1` (`ResourceController`, `ApiAuthFilter` with SHA-256 Bearer tokens, CORS) consumed asynchronously by `public/assets/js/api-client.js` using jQuery 3 (`$.ajax`, `$.getJSON`).
- **Gains:** Decouples backend data/rules from the frontend: mobile apps, SPAs, and Postman can consume the exact same `/api/v1` contract; interactive UI updates (such as posting comments) happen without full page reloads.
- **Trade-offs:** Requires explicit HTTP status codes (`200`, `201`, `401`, `403`, `404`, `422`), token lifecycle management (`api_tokens`), and careful client-side state/error handling.
