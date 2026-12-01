# WebPulse Project Architecture

## 1. What WebPulse is

WebPulse is a local-first website health-check application. An account owner signs in with Google, registers public websites, queues scans, and reviews a scored report with findings and recommendations. The current product is a single-user-per-account, free-plan prototype for local development; it is not a deployed SaaS service.

The active app is a server-rendered Laravel application. Blade renders pages, Livewire handles interactive page actions, Tailwind styles the UI, and Laravel's database queue runs website scans asynchronously. There is no separate frontend SPA or public application API in the active runtime.

## 2. Technology and runtime

| Area | Current implementation |
|---|---|
| Server | Laravel 13 (`laravel/framework`), PHP 8.3+ |
| Interactive UI | Blade, Livewire 4, Tailwind CSS 4, Vite |
| Authentication | Google OAuth via Laravel Socialite; no password login or signup form |
| Database | MySQL, configured through local environment variables |
| Queue, cache, sessions | Laravel database drivers in the local setup |
| Website fetching | Laravel HTTP client/Guzzle plus `UrlGuard` and `SafeHttp` |
| External performance/accessibility data | Google PageSpeed Insights, only when configured |
| Optional AI explanations | Laravel AI SDK with Gemini configuration; disabled by default |
| Automated tests | PHPUnit through `php artisan test`, with faked external responses |

[README.md](../README.md) contains short installation steps and the environment-variable inventory. Keep credential values in the local `.env`, never in source control or browser code. Do not run destructive migrations against a valuable local MySQL database.

## 3. System map

```text
Browser
  |
  | HTTP routes ([routes/web.php](../routes/web.php))
  v
Laravel middleware and Google OAuth controller
  |
  +--> Public Blade pages: landing, privacy, terms
  |
  +--> Authenticated Livewire pages
  |      Dashboard --> Websites --> Website detail/history --> Scan report
  |      Settings
  |
  +--> Eloquent models, policies, and MySQL
  |
  +--> PlanLimits creates a queued Scan
          |
          v
      Database queue --> RunScan job --> ScanRunner
                                    |
                                    +--> UrlGuard / SafeHttp
                                    +--> SEO, security, mobile, links checkers
                                    +--> PageSpeed performance/accessibility
                                    +--> ScoreCalculator
                                    +--> Persist category results and findings
                                    +--> Optional GenerateScanSummary job
                                               |
                                               +--> AiAdvisor / ScanAdvisor
```

### Request and scan lifecycle

1. A guest can load the public pages and begin the Google redirect. Authenticated product routes require Laravel's `auth` middleware.
2. The signed-in owner submits a website URL. The server validates and normalizes it, enforces the owner's site limit, and rejects duplicate normalized URLs.
3. A scan request passes per-IP action throttling and `PlanLimits`. Within a database transaction, a `Scan` is created as `queued`, the website's latest scan pointer is updated, and `RunScan` is dispatched after commit.
4. A Laravel queue worker executes `RunScan`. `ScanRunner` marks progress, fetches the homepage through `SafeHttp`, calls the relevant checkers, calculates the score in PHP, and stores category results and findings.
5. The report page polls while a scan (or enabled AI summary) is still running. Once complete, the owner can inspect category results, filter findings, review website history, or request a new eligible scan.
6. If AI is explicitly enabled, scan completion queues `GenerateScanSummary`. AI failures update the AI status but do not change the scan's findings or score.

## 4. Active routes and pages

Routes are declared in [routes/web.php](../routes/web.php). The table below describes the application routes (Laravel also exposes its configured health endpoint).

| Route | Access | Purpose |
|---|---|---|
| `/` | Public | Landing page and Google sign-in entry point |
| `/privacy` | Public | Local-product privacy placeholder |
| `/terms` | Public | Local-product terms placeholder |
| `/auth/google/redirect` | Public, throttled | Starts Socialite Google OAuth |
| `/auth/google/callback` | Public, throttled | Validates Google identity and starts the session |
| `POST /logout` | Authenticated, throttled | Logs out and invalidates the session |
| `/dashboard` | Authenticated | Usage summary, site cards, scan activity, and add-site action |
| `/websites` | Authenticated | All websites, add-site flow, and history/report entry points |
| `/sites/{website}` | Authenticated | One website's score trends, scan history, scan action, and deletion flow |
| `/scans/{scan}` | Authenticated | Live scan progress or detailed report and finding filters |
| `/settings` | Authenticated | Account/plan details and confirmed account deletion |

The main navigation flow is **Dashboard → Websites → Website → Scan report**. Dashboard cards also link directly to website history and the latest scan report.

## 5. Application layers and important code

### HTTP and presentation

- [routes/web.php](../routes/web.php) defines public and authenticated routes.
- [app/Http/Controllers/GoogleAuthController.php](../app/Http/Controllers/GoogleAuthController.php) is the active OAuth controller.
- [app/Livewire/Dashboard.php](../app/Livewire/Dashboard.php) owns the dashboard's add-site and scan actions.
- [app/Livewire/Websites.php](../app/Livewire/Websites.php) renders the full site list and reuses the dashboard's add-site actions.
- [app/Livewire/WebsiteDetail.php](../app/Livewire/WebsiteDetail.php) renders website history and trend data and handles scan/delete actions.
- [app/Livewire/ScanReport.php](../app/Livewire/ScanReport.php) renders progress/results, filters findings, queues eligible scans, and offers AI retry when enabled.
- [app/Livewire/Settings.php](../app/Livewire/Settings.php) renders account/plan details and handles typed account-deletion confirmation.
- [resources/views/livewire/](../resources/views/livewire/) contains the corresponding page templates; [resources/views/layouts/app.blade.php](../resources/views/layouts/app.blade.php) is the signed-in shell.
- [resources/views/components/](../resources/views/components/) contains shared UI pieces such as buttons, cards, score rings, status/grade chips, empty states, skeletons, sparklines, and toasts.
- [resources/views/welcome.blade.php](../resources/views/welcome.blade.php) and [resources/views/pages/](../resources/views/pages/) contain public-facing pages.

Livewire components query the authenticated user's data and call application services. Templates render results and actions; they are not the authority for ownership, limits, or scan validity.

### Domain and persistence

- [User](../app/Models/User.php) owns websites and scans.
- [Website](../app/Models/Website.php) belongs to a user and has many scans. It stores a normalized URL, a URL hash for per-owner duplicate detection, host, and latest score/scan references.
- [Scan](../app/Models/Scan.php) belongs to a user and website, and stores status/progress, overall and category scores, errors, timestamps, and optional AI output/status.
- [Finding](../app/Models/Finding.php) belongs to a scan and stores category, stable check key, status, title/detail, evidence, and severity weight.

Relationship summary:

```text
User 1 ---- * Website 1 ---- * Scan 1 ---- * Finding
  \______________________________/
           Scan.user_id
```

Foreign keys cascade when an account or website is deleted; scan findings cascade with their scan. [PlanLimits](../app/Services/PlanLimits.php) is the central service for site limits, daily scan limits, active scan constraints, cooldowns, and scan queueing. Values live in [config/webpulse.php](../config/webpulse.php) and can be overridden with the matching environment variables.

Core application tables are introduced by migrations under [database/migrations/](../database/migrations/):

- Laravel's users and database-session tables, plus framework cache and queue tables.
- `websites`: owner, normalized URL/hash, hostname, latest score/scan pointer.
- `scans`: owner/site, status/progress, score data, AI state/data, errors, and timestamps.
- `findings`: scan, category, stable key, status, text, evidence, and severity weight.

### Authorization and ownership

- Website and scan pages first load records through the authenticated user's relationship; policies in [app/Policies/](../app/Policies/) also enforce ownership.
- Scan actions re-resolve the website through the current user before queueing.
- Account deletion is authorized against the signed-in user.
- Client-supplied IDs are never treated as proof of ownership.
- User-facing actions are throttled; Google redirect/callback and logout also have route-level throttles.

## 6. Website scan and scoring

### Scan orchestration

[`RunScan`](../app/Jobs/RunScan.php) is the queued job. [`ScanRunner`](../app/Services/ScanRunner.php) fetches the homepage once, then runs the applicable categories. It records progress labels for the report page and persists final scan/category/finding data transactionally. A job-level failure marks the scan failed with a safe report state.

[`CategoryResult`](../app/Services/CategoryResult.php) is the shared result shape: category, `checked`/`not_checked` state, optional score, findings, optional reason, and metadata. Checkers return structured findings with stable keys rather than writing scores directly into the UI.

### Categories currently configured

The six configured categories and implementation roles are:

| Category | Main implementation |
|---|---|
| SEO | [`SeoChecker`](../app/Services/Checkers/SeoChecker.php) parses homepage HTML and checks title, description, H1, viewport, canonical, language, social metadata, robots directives, image alt text, JSON-LD, favicon, robots.txt, and sitemap resources. |
| Security | [`SecurityChecker`](../app/Services/Checkers/SecurityChecker.php) checks HTTP/HTTPS and redirect behavior, TLS certificate validity/expiry, security headers, mixed-content references, and exposed server headers. |
| Links | [`LinksChecker`](../app/Services/Checkers/LinksChecker.php) extracts a bounded set of unique homepage HTTP(S) links, prioritizes same-host links, and uses safe HEAD requests (GET fallback for unsupported HEAD) to classify responses. |
| Mobile | [`MobileChecker`](../app/Services/Checkers/MobileChecker.php) checks viewport width/scale basics, whether zoom appears disabled, and whether page text is present. |
| Performance | [`PageSpeedChecker`](../app/Services/Checkers/PageSpeedChecker.php) reads the mobile PageSpeed Insights result, score, selected audit findings, and available performance metrics. |
| Accessibility | [`PageSpeedChecker`](../app/Services/Checkers/PageSpeedChecker.php) reads the PageSpeed Insights accessibility score and selected audits. |

Performance and accessibility are unavailable without a usable PageSpeed response/API key. An unavailable category is displayed as **Not checked**, with a reason, and does not contribute to the score. Checker exceptions are reported and become an unavailable category rather than an invented pass.

### Scores and findings

- Category checkers generate category scores from their measured checks.
- [`ScoreCalculator`](../app/Services/ScoreCalculator.php) computes an overall weighted average using only categories marked `checked`, renormalizing by the weights that are available.
- The current configured weights are performance 25, accessibility 20, SEO 20, security 15, links 10, and mobile 10.
- Grade thresholds, weights, category list, and plan/scan limits are configuration in `config/webpulse.php`.
- The report identifies partial scans; checks not run are not silently treated as a zero or a pass.
- Finding statuses include `pass`, `fail`, `warn`, `info`, and `not_checked`. Severity is stored as a numeric weight and exposed through the model.
- PageSpeed metadata and evidence are constrained before persistence/display. Scanned and provider-supplied text must still be escaped in Blade.

## 7. Outbound request safety

Every request derived from a submitted site, including redirects, SEO resources, and discovered links, must use [`UrlGuard`](../app/Services/UrlGuard.php) and [`SafeHttp`](../app/Services/SafeHttp.php).

- [`UrlGuard`](../app/Services/UrlGuard.php) normalizes HTTP(S) URLs and rejects unsupported schemes, embedded credentials, nonstandard ports, malformed/local hostnames, and IP literals. Before a request, it resolves the host and rejects non-public addresses.
- [`SafeHttp`](../app/Services/SafeHttp.php) allows only GET and HEAD, disables automatic redirect following, inspects each redirect destination again, pins a validated resolved address for each request, verifies TLS, uses bounded timeouts and response sizes, and limits redirect count.
- Requests use the configured WebPulse user agent and do not forward the user's app cookies, session, OAuth tokens, or provider keys to target websites.
- The link checker skips non-web schemes and limits the number of links checked. Unsafe or unavailable links are reported as not checked, not healthy.
- HTML/XML parsing disables network access and limits risky external entity behavior.

This boundary is security-critical: do not replace safe fetching with direct URL requests or automatic redirects, and route any new URL-derived request through these services.

## 8. Optional AI advisor

AI is an optional explanation/prioritization layer, not a checker or scoring engine.

- Set `WEBPULSE_AI_ENABLED=true` only when intentionally enabling it. The default is disabled.
- [`GenerateScanSummary`](../app/Jobs/GenerateScanSummary.php) is dispatched only for enabled scans; [`AiAdvisor`](../app/Services/AiAdvisor.php) sends a compact, capped set of structured fail/warning findings to the configured provider/model.
- [`ScanAdvisor`](../app/Ai/Agents/ScanAdvisor.php) instructs the model to treat finding content as untrusted input and return JSON referring only to supplied finding keys.
- The application validates the response, caps lengths/counts, discards invalid recommendations and unknown finding references, and records an AI status.
- AI output never creates scan findings, changes category scores, or changes the overall score. AI failure leaves the scan report intact.
- Provider keys must remain server-side in `.env`; do not render them into Blade/Livewire payloads or log them.

## 9. UI architecture and accessibility

- Tailwind utilities and [resources/css/app.css](../resources/css/app.css) define the dark WebPulse theme, CSS tokens, base styles, custom card/hero/score-ring styles, and reduced-motion behavior.
- `resources/js/` is bundled by Vite; Livewire supplies the interaction layer and Alpine integration. No separate frontend framework is part of the active stack.
- Desktop uses a sidebar-based authenticated shell; mobile uses a compact header and bottom navigation.
- The interface is intended to work from 360px upward, with responsive layouts, 44px touch targets where practical, visible states, and no horizontal overflow.
- Forms/actions include server-side validation, loading/disabled states, and duplicate-submit protection where applicable.
- Empty, failed, queued/running, and “Not checked” states are explicitly represented. Essential information does not rely on animation.
- User and scanned content must be escaped and bounded; long URLs and text should wrap or truncate safely.

## 10. Configuration and local integrations

See [.env.example](../.env.example) for the variable names and [README.md](../README.md) for local setup. Important groups include:

- **Application:** `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, logging settings.
- **Database/local infrastructure:** `DB_*`, `SESSION_*`, `CACHE_STORE`, `QUEUE_CONNECTION`.
- **Plan limits:** `WEBPULSE_SITE_LIMIT`, `WEBPULSE_DAILY_SCAN_LIMIT`.
- **Google sign-in:** `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`.
- **PageSpeed:** `GOOGLE_PAGESPEED_API_KEY`, `WEBPULSE_PAGESPEED_MAX_REQUESTS_PER_HOUR`.
- **AI:** `WEBPULSE_AI_ENABLED`, `AI_PROVIDER`, `AI_MODEL`, and provider credentials/URLs such as `GEMINI_API_KEY` and `GEMINI_URL`. AI remains disabled unless enabled.
- **Frontend build:** `VITE_APP_NAME`.

The API keys are optional for local startup. Without Google OAuth credentials, real Google sign-in cannot be exercised. Without a PageSpeed key, performance/accessibility report categories should be “Not checked.” Tests fake providers and HTTP requests rather than contacting Google or arbitrary websites.

## 11. Repository guide

| Path | Responsibility |
|---|---|
| [app/Livewire/](../app/Livewire/) | Authenticated UI components and actions |
| [app/Http/Controllers/GoogleAuthController.php](../app/Http/Controllers/GoogleAuthController.php) | Google OAuth callback/identity handling |
| [app/Models/](../app/Models/) | Eloquent account, website, scan, and finding models |
| [app/Policies/](../app/Policies/) | Ownership and account authorization rules |
| [app/Jobs/](../app/Jobs/) | Queued scan and optional AI summary jobs |
| [app/Services/](../app/Services/) | Limits, safe HTTP/URL handling, scoring, parsing, TLS, throttling, and AI |
| [app/Services/Checkers/](../app/Services/Checkers/) | Category-specific website checkers |
| [app/Ai/Agents/](../app/Ai/Agents/) | Laravel AI SDK agent instructions |
| [routes/web.php](../routes/web.php) | Current public/authenticated route map |
| [resources/views/](../resources/views/) | Blade pages, Livewire templates, layouts, and shared components |
| [resources/css/](../resources/css/), [resources/js/](../resources/js/) | Tailwind theme and Vite frontend entrypoints |
| [config/webpulse.php](../config/webpulse.php) | WebPulse limits, categories, weights, grades, PageSpeed, and AI settings |
| [database/migrations/](../database/migrations/), [database/factories/](../database/factories/) | Schema and test data factories |
| [tests/Feature/](../tests/Feature/), [tests/Unit/](../tests/Unit/) | Auth/ownership, limits, checkers, safe URL behavior, AI behavior, and score tests |
| [PROJECT_SPEC.md](../PROJECT_SPEC.md), [UI_SPEC.md](../UI_SPEC.md) | Product and UX requirements |
| [docs/TASK_BREAKDOWN.md](./TASK_BREAKDOWN.md) | User-maintained task checklist |

This checkout also contains `backend/` and `frontend/` prototype folders and older controller/view files. They are not referenced by the active root `routes/web.php` or root `package.json` runtime described above. Treat them as legacy/unwired until a future task explicitly adopts them; do not assume they represent the current production architecture.

## 12. Local development and verification

Follow [README.md](../README.md) for exact local setup. The normal workflow is:

1. Install PHP 8.3+, Composer, Node/npm, and MySQL; install Composer and npm dependencies.
2. Configure a local `.env`, generate the Laravel key, and run migrations without wiping existing data.
3. Build assets with `npm run build`.
4. Run the web server, queue worker, and Vite development server in separate terminals (or use the existing Composer `dev` script).
5. Sign in with Google if credentials are configured, add a public website, queue a scan, and follow the report/history links.

Useful checks:

```powershell
php artisan test
php artisan view:cache
npm run build
```

Use the tests for deterministic checks with fake HTTP/provider responses. Real OAuth, PageSpeed requests, and scans of external sites require local credentials/network access and should only be claimed when actually exercised. [docs/TASK_BREAKDOWN.md](./TASK_BREAKDOWN.md) statuses are manual: the user confirms each task before it is marked complete.

## 13. Product boundaries

The current scope intentionally excludes deployment configuration, Docker, CI, billing, teams, a public API, and a separate SPA. Privacy and terms are local-product placeholder pages, not legal advice. Google OAuth, PageSpeed, real public-site scans, and AI require the relevant local credentials/network access. AI stays disabled by default.
