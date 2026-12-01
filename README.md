# WebPulse
Local-first website health checks and scored reports built with Laravel 13, Livewire, and Tailwind.
> **Status:** Local-development prototype; no deployment setup is included.
## Features
- Google sign-in; owner-scoped website management and scan history.
- Queued scans for SEO, security, links, and mobile checks.
- Optional PageSpeed checks and AI explanations (AI is disabled by default); deterministic PHP scoring excludes unavailable checks.
See [Project Architecture](docs/PROJECT_ARCHITECTURE.md) for routes, data model, scan flow, safety boundaries, and repository guide. Requirements: [PROJECT_SPEC.md](PROJECT_SPEC.md) · [UI_SPEC.md](UI_SPEC.md).
## Stack
PHP 8.3+ · Laravel 13 · Livewire 4 · Blade · Tailwind CSS 4 · MySQL · database queue · Vite
## Local setup
1. Install PHP 8.3+, Composer, Node.js/npm, and MySQL.
2. Run `composer install` and `npm install`.
3. Copy `.env.example` to `.env`; configure MySQL and credentials as needed.
4. Run `php artisan key:generate` and `php artisan migrate`. Do not run `migrate:fresh` on data you need.
5. Run `npm run build`.
6. In separate terminals, run `php artisan serve`, `php artisan queue:work`, and `npm run dev`.
7. Open `APP_URL`; configure Google OAuth to sign in, then add a public website to scan.
PageSpeed checks need an API key; without it, those categories are **Not checked**. OAuth, PageSpeed, and external scans require local credentials/network access.
## Environment variables
All names from `.env.example` are listed below. Keep secret values in `.env`; never commit them.
`APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, `LOG_CHANNEL`, `LOG_LEVEL`

`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

`SESSION_DRIVER`, `SESSION_LIFETIME`, `CACHE_STORE`, `QUEUE_CONNECTION`

`WEBPULSE_SITE_LIMIT`, `WEBPULSE_DAILY_SCAN_LIMIT`

`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`

`GOOGLE_PAGESPEED_API_KEY`, `WEBPULSE_PAGESPEED_MAX_REQUESTS_PER_HOUR`

`WEBPULSE_AI_ENABLED`, `AI_PROVIDER`, `GEMINI_API_KEY`, `GEMINI_URL`, `AI_MODEL`, `OPENAI_API_KEY`, `OPENAI_URL`, `VITE_APP_NAME`

Set `WEBPULSE_AI_ENABLED=true` only to opt in to AI; provider credentials are needed only when enabling it.

## Verification
Run `php artisan test`, `php artisan view:cache`, and `npm run build`.
