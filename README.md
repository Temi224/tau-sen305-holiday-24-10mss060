# Commonplace — Multi-User Blog

| Student information | Value |
| --- | --- |
| Full name | Isaac Ayomikun |
| Matric number | 2410MSS060 |
| Course | TAU-SEN 305 — Advanced Web Application Development |
| PHP | 8.3 or later (tested on PHP 8.4.22) |
| Laravel | 13.50.0 |

Commonplace is a multi-user blog where visitors can browse and search published stories, and registered writers can manage their own posts and comments. The same content is available through a versioned REST API protected by JWT bearer tokens.

## Features

- Public paginated story feed with category and title and body search filters.
- Registration and sign-in for the Blade application.
- Writers can create, edit, publish, unpublish, and delete their own posts.
- Signed-in readers can comment on published stories and delete their own comments.
- JSON API under `/api/v1` with public category/story reads and JWT-protected write operations.
- Eloquent relationships, validation, API resources, ownership policies, factories, seed data, and feature tests.

## Requirements

- PHP 8.3+ with `pdo_sqlite` and `sodium` enabled.
- Composer 2.7+.
- Node.js 22.12+ and npm.

On Windows, enable the PHP sodium extension in the `php.ini` used by the CLI by uncommenting `extension=sodium`, then open a new terminal. Check the setup with `php -m` and confirm `sodium` is listed.

## Local setup

For a fresh clone, run these commands from the project directory. Keep existing application and JWT keys when updating an existing installation.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan jwt:secret
if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. Register an account through the site to create and manage posts. The seed command adds sample categories, public posts, and comments; it does not create a shared default-password account.

The starter `.env.example` uses SQLite. To use MySQL instead, update `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` before running migrations.

Run the feature suite with:

```powershell
php artisan test
```

## REST API

The Postman-compatible collection is [`docs/api_collection.json`](docs/api_collection.json). Import it into Postman, set `base_url` to `http://127.0.0.1:8000/api/v1`, and run the entire collection in order against a seeded development database. Register generates a unique demo account. Login and refresh save the active bearer token for subsequent requests. The collection creates and removes a post and comment before logging out. The demo account remains in the development database.

| Method | Endpoint | Access |
| --- | --- | --- |
| POST | `/auth/register` | Public |
| POST | `/auth/login` | Public |
| GET | `/auth/me` | JWT |
| POST | `/auth/refresh` | JWT |
| POST | `/auth/logout` | JWT |
| GET | `/categories` | Public |
| GET | `/posts?category=technology&search=laravel` | Public |
| GET | `/posts/{id}` | Public (published posts only) |
| POST | `/posts` | JWT |
| PUT/PATCH | `/posts/{id}` | JWT; owner only |
| DELETE | `/posts/{id}` | JWT; owner only |
| POST | `/posts/{id}/comments` | JWT |
| DELETE | `/comments/{id}` | JWT; comment owner only |

Protected requests use `Authorization: Bearer <access_token>`. Create and update requests accept JSON. Invalid request data returns `422`; unauthenticated requests return `401`; ownership violations return `403`; missing or unpublished public content returns `404`.

The collection also runs with Postman's Newman CLI. With the local server running, use a second terminal.

```powershell
npx --yes newman@6 run docs/api_collection.json
```

## Screenshots

- [Desktop homepage](screenshots/home.png) and [mobile homepage](screenshots/mobile.png)
- [Published story and comments](screenshots/post-comments.png)
- [Author dashboard](screenshots/my-writing.png)
- [Postman collection run with Newman](screenshots/postman-newman-jwt.png) covering JWT registration, login, identity, refresh, protected writes and logout

### Postman Desktop JWT tests

These requests used the Lightweight API Client on port 18765 with disposable accounts. The login screenshot shows the test results so the bearer token stays private.

| Request | Result |
| --- | --- |
| GET /auth/me without a token | [401 Unauthorized](screenshots/postman-unauthorized.png) |
| POST /auth/login | [200 OK, all three JWT checks passed](screenshots/postman-login.png) |
| GET /auth/me with a bearer token | [200 OK, authenticated user](screenshots/postman-authenticated.png) |
| POST /auth/logout | [200 OK, signed out](screenshots/postman-logout.png) |
| GET /auth/me with the revoked token | [401 Unauthorized](screenshots/postman-after-logout.png) |

The screenshots use isolated seeded SQLite databases. The Newman run used a local server on port 18764. The collection defaults to port 8000.
