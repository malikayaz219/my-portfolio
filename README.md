# AI Brain Technologies: portfolio website

Laravel 13 · Inertia 3 · Vue 3 · Tailwind 4 · Filament 5 (admin at `/admin`) · MySQL · Pest.

## Quick start (Docker)

```bash
docker compose up -d --build            # site: http://localhost:8080, mail inbox: http://localhost:8025
docker compose --profile dev up -d      # optional: Vite hot reload on :5173
```

First start runs migrations and seeders automatically (`RUN_SEEDERS=1`).
Admin: `http://localhost:8080/admin`, login `admin@example.test` / `password` (override with `ADMIN_EMAIL`, `ADMIN_PASSWORD` env vars).

Useful: `docker compose exec app php artisan test` · `docker compose exec app vendor/bin/pint`

## Quick start (without Docker)

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate   # set DB_CONNECTION=sqlite (or MySQL) for local use
php artisan migrate --seed
composer dev    # or: php artisan serve + npm run dev
```

## Commands

| | |
|---|---|
| `php artisan test` | Pest tests (routes, contact form, admin access) |
| `npm run build` | Production assets into `public/build` |
| `npm run lint` / `npm run format` | ESLint / Prettier |
| `vendor/bin/pint` | PHP style |
| `scripts/build-release.sh` | Deploy zip for Hostinger, see `DEPLOY.md` |

## Content rules

No real project names or live links, no personal contact details, screenshots with dummy data only. Contact info and flags (`show_client_name`, `show_current_job`) are editable in **Admin → Site settings**.
