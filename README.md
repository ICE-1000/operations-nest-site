# NEST website

The public site for NEST, built with Laravel 12 and a Filament 5 admin. Every word, image and list on the page lives in the database and is edited at `/admin`.

## Run it locally

Requires PHP 8.2+ (XAMPP's PHP works) and Composer.

```bash
composer install
cp .env.example .env          # skip if .env already exists
php artisan key:generate      # then set APP_DEBUG=true in .env while developing
php artisan migrate --seed    # creates the tables, the launch content and the first admin
php artisan storage:link      # makes uploaded images public
php artisan serve
```

- Site: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin

The seeder creates the admin `admin@nest.local` (or `ADMIN_EMAIL` from `.env`). Its password comes from
`ADMIN_PASSWORD` in `.env`, or is generated and printed once. Change it under **Settings → Administrators**.

## What the admin edits

| Admin screen | What it controls on the site |
| --- | --- |
| Sections & order | Every block's heading, introduction and image; drag to reorder, toggle to hide. Item lists (facts, privacy points, statistics, proofs, audiences) are edited inside their section. Section-specific settings (buttons, calculator figures, diagnosis example, form text) appear on its edit screen. |
| Capabilities | The lifecycle tabs (Understand, Advise, Prove…) and the intro strip |
| Principles, Safeguards, Architecture, Comparison table, Status, FAQ | Those sections' rows |
| Sources | The numbered references; `[n]` links on the page point here |
| Inbox → Briefing requests | Requests sent from the private briefing form |
| Settings → Site settings | Wordmark, logo, tab icon, page title, search description, sharing image, footer |
| Settings → Administrators | Who can sign in |

## Going live

On the production host keep `APP_ENV=production` and `APP_DEBUG=false` in `.env`, so visitors never see error details,
and set `APP_URL` to the real address.

## Database

SQLite (`database/database.sqlite`) by default. For MySQL, set `DB_CONNECTION=mysql` and the `DB_*` values in `.env`,
then run `php artisan migrate --seed`.

## Tests

```bash
php artisan test
```

## Layout

- `app/Http/Controllers/SiteController.php` – the page and the briefing form
- `resources/views/home.blade.php`, `resources/views/sections/*` – one partial per section key
- `public/css/site.css`, `public/js/site.js`, `public/js/nest-scene.js` – styles, interactions, and the three.js nest
- `app/Filament` – the admin
- `database/seeders/ContentSeeder.php` – launch content (only runs on an empty database)
- `docs/static-prototype.html` – the original single-file page
