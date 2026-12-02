# Motif 27: Company Profile

Company-profile website for **Motif 27**, a creative event organizer based in Mataram, Lombok, working across Indonesia. Built as a Laravel 13 application (Blade, server-side rendering) with Tailwind CSS and Alpine.js.

## Requirements

- PHP 8.3+
- Composer
- Node.js 20+ and npm
- SQLite for local development, or MySQL 8 for production. The database is only used for WhatsApp lead clicks.

## Setup

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
composer run dev
```

Open `http://localhost:8000`.

Set the lead dashboard credentials in `.env`:

```sh
LEADS_USER=admin
LEADS_PASSWORD=
```

## Database

Local development uses SQLite by default. Production on the VPS should use MySQL 8:

```sh
cp .env.production.example .env
# fill DB_PASSWORD and LEADS_PASSWORD
php artisan key:generate --force
php artisan migrate --force
```

Create the database and user:

```sql
CREATE DATABASE motif27 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'motif27'@'127.0.0.1' IDENTIFIED BY 'your-password';
GRANT ALL PRIVILEGES ON motif27.* TO 'motif27'@'127.0.0.1';
FLUSH PRIVILEGES;
```

The site copy and albums are static PHP arrays. Only the `whatsapp_leads` table is written at runtime.

## Commands

| Command | Purpose |
|---|---|
| `composer run dev` | App server, queue worker, and Vite together |
| `npm run dev` | Vite only |
| `npm run build` | Production assets |
| `composer test` | Clear config cache and run feature tests |
| `./vendor/bin/pint` | PHP formatting |
| `php artisan migrate` | Create or update the leads table |
| `php artisan optimize:clear` | Clear config, route, view, and app caches |

## Content

All site copy lives in **`app/Support/Content.php`**:

- `nav()`, `hero()`, `marquee()`, `about()`
- `stats()`, `values()`, `process()`
- `services()`, `clients()`, `testimonials()`, `faqs()`
- `cities()`, `contact()`

Albums and gallery data live in **`app/Support/Albums.php`**. Each album has a title, category, city, year, and four photo bases. `Content::albums()`, `Content::album()`, `Content::gallery()`, and `Content::categories()` delegate to it. Replacing content does not require editing Blade files.

### Media

- Album photos: `public/images/albums/{slug}/{slug}-{n}-{width}.{jpg,webp,avif}`.
- Hero video: `public/video/hero.mp4`, poster `public/video/hero-poster.jpg`.
- Current photos and video are licensed Pexels stock. Sources are listed in `SOURCES.md`. Replace them with real Motif 27 event photography before launch and update the paths in `Albums.php`.

The site ships with sample clients, testimonials, stats, and city coverage. They may carry `is_placeholder` in code, but no placeholder, mockup, demo, or sample label is rendered in the UI. Never publish sample client names, logos, or metrics as real.

## Pages

| Route (ID / EN) | Page |
|---|---|
| `/` · `/en` | Home: hero video, proof, about, albums, testimonials, FAQ |
| `/work` · `/en/work` | Portfolio index with category filter |
| `/work/{slug}` · `/en/work/{slug}` | Album: four photos, city, year, WhatsApp CTA |
| `/services` · `/en/services` | Services |
| `/about` · `/en/about` | About |
| `/contact` · `/en/contact` | Contact details, cities, and FAQ |
| `/internal/leads` | Basic-auth lead dashboard |

## WhatsApp leads

Every WhatsApp button points to `GET /wa` with a `source`, `locale`, and `page` query. The route records source, page, locale, referrer, user-agent, IP hash, and UTM fields, then redirects to `wa.me`. There is no contact form.

Leads are visible at `/internal/leads` with the single Basic Auth account from `LEADS_USER` and `LEADS_PASSWORD`.

## Design

The layout language follows `bitwip.fr/en` (dark hero, paper sections, numbered labels, accordion services, album mosaics, city clocks). Identity tokens and components live in `resources/css/app.css`. Typography uses Archivo variable only, self-hosted in `public/fonts` under the SIL Open Font License. Copy uses the original brand editorial voice, without em dashes.

## Before launch

- Replace stock album photos and the hero video with real Motif 27 documentation.
- Confirm the operating-city list and next-city list.
- Supply four headline stats.
- Add client logos with written permission.
- Replace testimonial initials with real names once approved.
- Confirm legal name, address, email, and WhatsApp.
- Set a strong `LEADS_PASSWORD`.
- Point a domain at the app and set `APP_ENV=production`, `APP_DEBUG=false`.
- Run `php artisan migrate`, `php artisan optimize`, and `npm run build`.

## Tests

```sh
composer test
```

`tests/Feature/SiteTest.php` covers both locales, all pages, album pages, the WhatsApp lead redirect, the protected lead dashboard, and the sitemap. `composer test` clears the config cache first; running `php artisan test` directly while config is cached can use the wrong environment.
