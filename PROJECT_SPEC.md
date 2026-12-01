# WebPulse project specification

## Product

WebPulse lets a user sign in with Google, add public websites, request a health scan, and review a scored report with findings and recommendations. Version one is free; site and scan limits are configurable. The app is for local development only. Do not add deployment, Docker, CI, billing, teams, an API layer, or a separate frontend SPA.

## Technology

- Laravel 13; PHP 8.3 or newer.
- Blade and Livewire with Tailwind; use Alpine only through Livewire.
- Google OAuth through Socialite. No passwords or registration form.
- MySQL with Laravel's database session/cache/queue drivers as configured locally.
- Website scans run in queued jobs.
- Laravel AI SDK is configured for Gemini and may be enabled through `WEBPULSE_AI_ENABLED`; it is disabled by default. Keep the existing advisor code available, but never call AI while disabled.

## Main user flow

1. A guest views the landing, privacy, and terms pages and may start Google sign-in.
2. The signed-in owner sees the dashboard, current plan limits, websites, score summaries, and scan states.
3. The owner adds a normalized HTTP(S) URL. Duplicate URLs and plan limits are enforced server-side.
4. The owner starts a scan, subject to daily, concurrency, and cooldown limits.
5. A queued job fetches the homepage once and runs the configured checkers.
6. The report shows only checks that ran. A failed/unavailable category is “Not checked” with a reason and contributes no score.
7. The owner may inspect website history, retry eligible AI advice when enabled, or delete their website/account.

## Data and authorization

- `User` owns websites. Websites own scans. Scans own findings; deleting an owner cascades through owned data.
- Website and scan queries must be owner-scoped and guarded by their policies. Never trust a browser-supplied owner ID.
- Keep the current database schema and migrations aligned. The existing local MySQL database is valuable; do not run `migrate:fresh` against it without explicit approval.
- Plan configuration lives in `config/webpulse.php`: free site limit, daily scan limit, active-scan limit, cooldown, weights, category list, and grade thresholds.

## Scanning and safety

All outbound requests derived from a submitted website URL must flow through `UrlGuard` and `SafeHttp`, including homepage fetches, redirects, SEO resources, and broken-link checks.

`UrlGuard` must reject invalid schemes, embedded credentials, non-80/443 ports, localhost and local names, IP literals that are not public, and resolved private, loopback, link-local, reserved, multicast, or metadata-service addresses for IPv4 and IPv6. Revalidate every redirect target. Pin validated DNS results for the request to mitigate rebinding. Do not follow redirects automatically in a way that bypasses validation.

`SafeHttp` must apply bounded timeouts, response-size limits, a limited redirect count, and a clear WebPulse user agent. Do not send application cookies, session data, Google tokens, or provider credentials to scanned sites. Make failures explicit and safe; never turn a failed request into a success-shaped result.

## Health categories

The configured categories are performance, accessibility, SEO, security, links, and mobile.

- SEO: inspect homepage metadata and markup, including title, description, heading, language, canonical, social metadata, robots directives, image alt coverage, favicon, structured data, and relevant robots/sitemap resources.
- Security: inspect HTTPS/TLS, redirects, headers, mixed content, and exposed server details.
- Links: check a bounded set of homepage links only; skip non-web schemes and never request an unsafe target.
- Mobile: inspect real mobile viewport basics and related available audit data.
- Performance and accessibility: use Google PageSpeed Insights when configured; without a usable response, show “Not checked.”

Checkers should return structured results and stable finding keys. Never show invented scores, findings, or metrics.

## Scores and AI

- Score and grade calculations are deterministic PHP code, not AI output.
- Only available categories contribute; renormalize their configured weights so a partial scan remains meaningful, and label partial scans.
- Keep grade thresholds and weights in config and test their boundaries.
- AI is an optional explanation/prioritization layer. When enabled, send compact structured findings and scores only.
- Validate AI output, cap lengths and recommendation counts, and drop recommendations that reference unknown finding keys.
- AI failure must not fail the scan or change its score. When disabled, do not call the provider and show a clear disabled/unavailable state.

## Local verification

Follow `README.md` for local setup. The project task checklist is `docs/TASK_BREAKDOWN.md`. Use automated tests with faked HTTP/provider responses; tests must not call real Google, PageSpeed, arbitrary websites, or AI.

When safe for the configured database, verify migrations, tests, Blade compilation, and the Vite build. Do not wipe a non-disposable database. Manual verification with real OAuth and public-site scans requires the user's local credentials and approval.
