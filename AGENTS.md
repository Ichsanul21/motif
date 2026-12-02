# AGENTS.md: Motif 27

Company-profile site for **Motif 27**, a national creative event organizer based in Mataram, Lombok. The public web footprint is thin; do not infer from search results that the company is small or local-only. Treat the user's facts as authoritative.

## Stack

- Laravel 13.x (PHP 8.3–8.5), Blade, Vite 8, Tailwind CSS v4, Alpine.js.
- **Database only for WhatsApp lead clicks.** Local development uses SQLite; production uses MySQL 8. Content is still static PHP data; there is no auth system beyond HTTP Basic Auth on the lead dashboard.
- Bilingual: Indonesian at `/`, English at `/en`. UI strings live in `lang/{id,en}/site.php`.

## Commands

- `composer run dev`: app server + queue + Vite (Laravel 13 `artisan dev`).
- `npm run build`: production assets.
- `composer test`: clears config cache, then runs the suite (preferred when config is cached).
- `php artisan test`: feature tests; run `php artisan config:clear` first if config was cached.
- `./vendor/bin/pint`: formatting.
- `php artisan optimize:clear`: clear cached routes/config/views.
- `php artisan migrate`: create the `whatsapp_leads` table on a fresh checkout.

## Architecture

- All copy, services, stats, clients, testimonials, cities, FAQ, and contact data: `app/Support/Content.php`. Replacing content must not require editing Blade files.
- Albums and gallery items live in `app/Support/Albums.php`; `Content::albums()`, `Content::album()`, `Content::gallery()`, and `Content::categories()` delegate to it.
- `app/Support/Locale.php` builds locale-aware URLs (`Locale::route('work')`, `Locale::alternate('en')`). It accepts an array **or** a string as route parameters.
- `app/Http/Middleware/SetLocale.php` sets locale from the `en.*` route name.
- Routes are intentionally registered twice in `routes/web.php` (ID and `en` prefix). Do not "deduplicate" them into an empty-prefix group; that produced 404s on this Laravel version.
- Pages: `resources/views/pages`, sections/components: `resources/views/components`.
- `/work` lists albums; `/work/{slug}` is an album page with four photos, no narrative. There are no case studies.
- `GET /wa` logs a `WhatsAppLead` row (source, page, locale, referrer, user-agent, IP hash, UTM) and redirects to `wa.me`. It is the only conversion action; there is no contact form.
- `GET /internal/leads` renders the lead table behind `LeadAccess` HTTP Basic Auth. One account, configured via `LEADS_USER` and `LEADS_PASSWORD`.

## Content

- Sample records may carry `is_placeholder` internally, but **never render** `placeholder`, `contoh`, `mockup`, `demo`, or `sample` labels in the UI.
- Album photos are licensed Pexels stock, optimized to 1600px JPEG plus 800/1200/1600 WebP and AVIF. Sources are logged in `SOURCES.md`. Replace them with real Motif 27 event photography and update the `photos` arrays in `Albums.php` when available.
- **Never** use other organizers' event photos as portfolio. **Never** publish sample client names, logos, or metrics as real.
- Hero video: `public/video/hero.mp4` with poster `public/video/hero-poster.jpg`, both from Pexels (see `SOURCES.md`).

## Design system

Reference: `bitwip.fr/en`, layout language, not identity.

- Tokens in `resources/css/app.css`: ink `#0B0B0B`, paper `#F4EFE7`, accent `#FC622A`, citron/lavender/green categories.
- Typography: **Archivo variable** only, self-hosted in `public/fonts` (`archivo-latin.woff2`, `archivo-latin-ext.woff2`). Display uses `font-stretch: 112%`; body uses 400/500. Do not add a serif accent face again.
- Copy voice: the original brand editorial voice (`Setiap momen punya motif`, `Standar nasional. Naluri lokal`). Keep the motif/reason framing. No em dashes in UI copy; use periods, commas, or a new sentence.
- 12-column grid, max 1680px, section padding `clamp(80px,9vw,152px)`, radius 24px.
- Dark hero → paper content → dark CTA; numbered section labels (`01`, `02`, …).
- No scroll-reveal animation. Content is always visible; motion lives in the hero video, marquee, accordion, and testimonial transitions.
- Services accordion is Alpine-driven (`active` index) with a CSS `grid-template-rows: 0fr → 1fr` transition; closed panels use `inert`. Keep the `<noscript>` fallback.
- Honour `prefers-reduced-motion`; keep the hero video poster, focus states, skip link, and `inert` on the closed mobile menu. Keep the FAQ `<noscript>` fallback.

## Gotchas

- After changing routes, a running `php artisan serve` can serve stale routes. Restart it (`php artisan optimize:clear` first).
- `storage/qa` holds local screenshot artifacts (ignored); use the browser tool or system Chrome for visual checks.
- Routes are controller-based so `php artisan route:cache` works. Avoid adding closure routes.
- Tests use `RefreshDatabase`; the app itself only needs a database for lead clicks.
- `WhatsAppLead` sets `$table = 'whatsapp_leads'` because Laravel pluralizes the class name to `whats_app_leads`.
- Archivo is licensed under the SIL Open Font License; keep `public/fonts/archivo-OFL.txt` when redistributing the font files.
