# Commonplace — Multi-User Blog

| Student information | Value |
| --- | --- |
| Full name | [Add your full name here] |
| Matric number | 10MSS060 |
| Course | TAU-SEN 305 — Advanced Web Application Development |
| PHP | 8.3 or later (developed with PHP 8.4) |
| Laravel | 13.17 |

Commonplace is a multi-user blog where visitors can browse and search published stories, and registered writers can manage their own posts and comments. The same content is available through a versioned REST API protected by JWT bearer tokens.

## Features

- Public paginated story feed with category and full-text search filters.
- Registration and sign-in for the Blade application.
- Writers can create, edit, publish, unpublish, and delete their own posts.
- Signed-in readers can comment on published stories and delete their own comments.
- JSON API under `/api/v1` with public category/story reads and JWT-protected write operations.
- Eloquent relationships, validation, API resources, ownership policies, factories, seed data, and feature tests.

## Requirements

- PHP 8.3+ with `pdo_sqlite` and `sodium` enabled.
- Composer 2.7+.
- Node.js 20+ and npm.

On Windows, enable the PHP sodium extension in the `php.ini` used by the CLI by uncommenting `extension=sodium`, then open a new terminal. Check the setup with `php -m` and confirm `sodium` is listed.

## Local setup

From the project directory:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
npm install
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

The Postman-compatible collection is [`docs/api_collection.json`](docs/api_collection.json). Import it into Postman, set `base_url` to `http://127.0.0.1:8000/api/v1`, then register or log in to save a bearer token in the collection variables.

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

## Screenshots and submission

Save genuine screenshots of the running web interface and successful Postman JWT requests in [`screenshots/`](screenshots/). Do not include `.env`, access tokens, or other credentials in screenshots or commits. The API collection is included as the reproducible API proof.

Before submitting the public repository URL, replace the full-name placeholder above and confirm the screenshots are present.
