# WebPulse agent instructions

Read this file, then `PROJECT_SPEC.md`, then `UI_SPEC.md` before changing the app.

## Product and stack

WebPulse is a local-first website health-check SaaS prototype. Use Laravel 13, PHP 8.3+, Blade, Livewire, Tailwind, and Alpine through Livewire. Authenticate with Google only using Socialite. Use MySQL and Laravel's database queue. AI advice uses the Laravel AI SDK with Gemini, but must remain disabled by default until the user explicitly enables it.

## Non-negotiable rules

- Keep changes limited to the requested behavior; do not add deployment files or unnecessary packages.
- Every website URL supplied by a user must be validated by `UrlGuard` and fetched through `SafeHttp`, including links and redirects.
- Scope website and scan reads/writes to the authenticated owner and enforce policies.
- Never store secrets in source or `.env.example`, log credentials/tokens, or expose provider keys to the browser.
- Compute scores in PHP from real checker results. AI may explain findings, never invent or decide them.
- Show unavailable or unrun checks as “Not checked,” explain why, and exclude them from scoring.
- Do not mark manual task statuses complete on the user's behalf. Provide manual steps and wait for the user to confirm.
- Design mobile-first from 360px, maintain 44px touch targets, avoid horizontal overflow, and respect reduced-motion preferences.
- Escape all user/scanned content in Blade and bound untrusted content length.
- Do not reset the existing MySQL database without explicit approval.

## Working and verification

- Inspect the relevant code and existing patterns before editing; preserve unrelated user changes.
- Keep classes small; use config for limits, thresholds, and weights.
- Run Pint only on PHP files changed in the task.
- Use focused automated tests, `php artisan view:cache`, and `npm run build` as applicable.
- Do not claim real OAuth, remote scans, or browser checks unless they were actually exercised.
- Local setup and environment variables are documented in `README.md`.
