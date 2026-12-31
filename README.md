# Commonplace — Multi-User Blog

| Student information | Value |
| --- | --- |
| Full name | Isaac Ayomikun |
| Matric number | 24/10MSS060 |
| Course | TAU-SEN 305 — Advanced Web Application Development |
| PHP | 8.3 or later (tested on PHP 8.4.22) |
| Laravel | 13.50.0 |
| Database | MySQL |
| API testing | Postman Desktop |

Commonplace is a multi-user blog where visitors can browse and search published stories, and registered writers can manage their own posts and comments. The same content is available through a versioned REST API protected by JWT bearer tokens.

## Features

- Browse published stories by category or search their titles and bodies.
- Registration and sign-in for the Blade application.
- Writers can create, edit, publish, unpublish, and delete their own posts.
- Signed-in readers can comment on published stories and delete their own comments.
- JSON API under `/api/v1` with public category/story reads and JWT-protected write operations.
- Eloquent relationships, validation, API resources, ownership policies, factories, seed data, and feature tests.

## Requirements

- PHP 8.3+ with `pdo_mysql` and `sodium` enabled. Enable `pdo_sqlite` for the automated tests.
- MySQL running locally.
- Composer 2.7+.
- Node.js 22.12+ and npm.

On Windows, enable the PHP sodium extension in the `php.ini` used by the CLI by uncommenting `extension=sodium`, then open a new terminal. Check the setup with `php -m` and confirm `sodium` is listed.

## Local setup

Start MySQL and create an empty database in your MySQL client.

```sql
CREATE DATABASE commonplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

For a fresh clone, run these commands from the project directory in PowerShell.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

Set `DB_USERNAME` and `DB_PASSWORD` in `.env` to your local MySQL credentials. The example uses `commonplace` on `127.0.0.1:3306`. Adjust the database name, host and port if needed. Generate keys only for a new installation.

```powershell
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. Register an account through the site to create and manage posts. The seed command adds sample categories, public posts, and comments; it does not create a shared default-password account.

The feature tests use an isolated in-memory SQLite database. Run them from the project directory.

```powershell
php artisan test
```

## REST API

The Postman collection is [`docs/api_collection.json`](docs/api_collection.json). Import it into Postman, set `base_url` to `http://127.0.0.1:8000/api/v1`, and run the entire collection in order against a seeded development database. Register generates a unique demo account. Login and refresh save the active bearer token for subsequent requests. The collection creates and removes a post and comment before logging out. The demo account remains in the development database.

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

## Screenshots

### Web application

#### Published stories, search and category filter

![Desktop homepage with the search bar, topic filter and published stories](screenshots/home.png)

#### Mobile layout

<img src="screenshots/mobile.png" alt="Mobile homepage with responsive navigation and filters" width="390">

#### Story and comments

![A published story with its reader comments](screenshots/post-comments.png)

#### Author dashboard

![My writing dashboard with options to view, edit and delete a post](screenshots/my-writing.png)

### JWT authentication in Postman Desktop

These screenshots show requests made with Postman Desktop's Lightweight API Client against an isolated test server on port 18765. The collection uses port 8000 by default.

#### Access without a token

![GET /auth/me returns 401 Unauthorized without a bearer token](screenshots/postman-unauthorized.png)

#### Login and token checks

The Tests tab shows all three checks passing without displaying the token.

![POST /auth/login returns 200 OK and passes the bearer token and JWT format checks](screenshots/postman-login.png)

#### Authenticated profile

![GET /auth/me returns 200 OK and the signed-in user's profile](screenshots/postman-authenticated.png)

#### Logout

![POST /auth/logout returns 200 OK and confirms sign-out](screenshots/postman-logout.png)

#### Access after logout

![GET /auth/me returns 401 Unauthorized when the revoked token is reused](screenshots/postman-after-logout.png)
