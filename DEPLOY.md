# Deploying to Hostinger

Everything below works **without Node on the server**. The frontend is built on your computer and `public/build` ships with the code.

## 0. Build the release (on your computer)

```bash
scripts/build-release.sh        # creates dist/aibt-release.zip
```

The zip contains the code, `vendor/` (production only) and `public/build/`. It does not contain `.env`.

## 1. Create the database

hPanel → **Databases → MySQL Databases** → create a database + user. Note the database name, user and password.

## 2. Upload the code

You have two layouts. Use **A** if your plan lets you change the document root (VPS, or Cloud/Business plans with "Domain → Document root"), otherwise **B**.

### A. Document root can point to `public/`

1. Upload `aibt-release.zip` to `/home/USER/domains/aibraintechnologies.com/aibt-app/` and extract it.
2. Set the domain's document root to `.../aibt-app/public`.

### B. Shared hosting with a fixed `public_html`

1. Extract the zip into `/home/USER/aibt-app/` (outside `public_html`).
2. Copy everything inside `aibt-app/public/` into `public_html/` (including the hidden `.htaccess`).
3. Replace `public_html/index.php` with `deploy/public_html-index.php` from this repo (it points to `../aibt-app`).
4. Create the storage link by hand: `ln -s /home/USER/aibt-app/storage/app/public /home/USER/public_html/storage`
   (or run `php artisan storage:link` and move the link).

## 3. Configure `.env` (in `aibt-app/`)

```bash
cp .env.example .env
nano .env
```

Fill in `DB_*`, `MAIL_USERNAME` / `MAIL_PASSWORD`, `ADMIN_EMAIL`, a **strong** `ADMIN_PASSWORD`. Keep `APP_URL=https://aibraintechnologies.com`, `APP_DEBUG=false`.

## 4. Install and migrate (SSH, in `aibt-app/`)

```bash
php -v                         # must be 8.3 (hPanel → Advanced → PHP Configuration)
composer install --no-dev -o   # skip if you used the release zip (vendor/ is already inside)
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force    # first time ONLY (services, projects, FAQs, settings, admin user)
php artisan storage:link       # layout A only
php artisan config:cache && php artisan route:cache && php artisan view:cache
chmod -R 775 storage bootstrap/cache
```

> Re-running the seeders is safe (they never overwrite edited content), but you only need them once.
> After the first login, remove `ADMIN_PASSWORD` from `.env` and change the password in the admin panel if you like.

## 5. SSL and redirects

- hPanel → **Security → SSL** → install the free SSL for the domain, then enable **Force HTTPS**.
- `public/.htaccess` already redirects `http://` → `https://` and `www.` → non-www for `aibraintechnologies.com`.
- Test: `http://www.aibraintechnologies.com` should end at `https://aibraintechnologies.com`.

## 6. Test mail

1. Open `/contact`, send a message.
2. Check `aibraintechnologies@gmail.com` (and spam). The message is saved in **Admin → Messages** even if mail fails; failures are logged in `storage/logs/laravel.log`.
3. Hostinger SMTP: `smtp.hostinger.com`, port `465`, `MAIL_SCHEME=smtps`, with a mailbox created in hPanel → Emails.
   Gmail: `smtp.gmail.com`, port `465`, `MAIL_SCHEME=smtps`, with an **App Password**.

Quick CLI test: `php artisan tinker --execute="Mail::raw('test', fn(\$m)=>\$m->to('aibraintechnologies@gmail.com')->subject('SMTP test'));"`

## 7. After launch

- Log in at `https://aibraintechnologies.com/admin`, review **Settings**, projects, FAQs.
- Google Search Console → add the property → **Sitemaps** → submit `https://aibraintechnologies.com/sitemap.xml`.
- Replace the sample screenshots in **Admin → Projects** if you want different ones (dummy data only).

## Updating later

Build a new zip, upload and extract over the old code (keep `.env` and `storage/`), then:
`php artisan migrate --force && php artisan config:cache route:cache view:cache`.

## Docker (optional, VPS)

`docker compose -f docker-compose.prod.yml --env-file .env up -d --build`, with a reverse proxy (Caddy/Traefik/Cloudflare) in front for HTTPS. See `README.md`.
