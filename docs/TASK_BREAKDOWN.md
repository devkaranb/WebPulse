# WebPulse Task Breakdown

## How to use this file

- Work in task number order unless a task is marked as optional follow-up work.
- For each task, copy the prompt under **Prompt** into the coding session.
- Start with `Status: Not started`.
- After implementation, perform the **Manual check** before asking for code changes.
- Only change the status after you have personally checked the task:
  - `Not started`
  - `Ready for review`
  - `Done`
  - `Blocked`
- Do not mark a task done based only on automated test output.
- Add blockers or notes under the task's **My notes** section.

## Project rules that apply to every task

- Laravel 13, PHP 8.3+, Blade, Livewire, Tailwind, and Alpine only.
- Google-only authentication with Socialite.
- MySQL and the Laravel database queue.
- No deployment, Docker, CI, teams, Stripe, Redis, Horizon, or unnecessary packages.
- `SafeHttp` and `UrlGuard` must protect every outbound request involving a user-supplied URL.
- Keep the UI mobile-first at 360px and ensure 44px tap targets.
- Never show invented results. Checker failures and unavailable services must become `not_checked`.
- Use config/environment variables rather than scattered magic values or browser-side secrets.
- Run the smallest relevant tests after implementation and `vendor/bin/pint` only on changed PHP files.
- Keep only real user data in production views; landing-page sample reports must be clearly labelled.

---

## Task 01 - Verify environment and scaffold Laravel

**Status:** Done

**Depends on:** None

**Prompt:**
```text
Check that PHP 8.3+, Composer, Node/npm, and MySQL are available. Scaffold a fresh Laravel 13 application in the current project, then configure it for MySQL using local environment variables. Do not build deployment files or add extra packages. Run migrations successfully and confirm the default Laravel page loads locally.
```

**Manual check:**
1. Confirm `php -v` reports PHP 8.3 or newer.
2. Confirm Composer and Node/npm are installed.
3. Confirm MySQL is running and a local WebPulse database exists.
4. Confirm `.env` contains local database settings and `APP_URL` for the local server.
5. Run `php artisan migrate`; confirm no migration error.
6. Open the app in a browser and confirm it loads.

**My notes:**

---

## Task 02 - Install frontend foundations and shared app shell

**Status:** Not started

**Depends on:** Task 01

**Prompt:**
```text
Install Livewire and Tailwind in the fresh Laravel app. Create the WebPulse design tokens in resources/css/app.css, shared fonts/layout styles, and the Blade app shell. Build the desktop fixed sidebar and mobile top/bottom bars only. Create the reusable Blade components listed in UI_SPEC.md: score-ring, grade-chip, status-chip, card, stat-card, button, modal, toast, empty-state, skeleton, sparkline, and category-icon. Do not build feature pages yet.
```

**Manual check:**
1. Open the app at 360px, 390px, 768px, 1024px, and 1280px.
2. Confirm there is no horizontal page scroll.
3. Confirm navigation targets are at least 44px tall.
4. Confirm the dark tokens, typography, surfaces, focus ring, and reduced-motion behavior look as specified.
5. Confirm desktop sidebar and mobile top/bottom navigation swap at the correct viewport.

**My notes:**

---

## Task 03 - Google authentication

**Status:** Not started

**Depends on:** Task 01

**Prompt:**
```text
Install laravel/socialite and add Google-only redirect/callback/logout routes. Update or add the users migration/model for google_id and avatar_url. Implement callback behavior that matches google_id, then email, or creates a user, and never stores Google access tokens. Guest app pages must redirect to the landing page. Add focused Socialite-mocked tests and remove password-based flows.
```

**Manual check:**
1. Set real Google OAuth credentials in `.env`.
2. Open `/` and sign in with Google.
3. Confirm a user is created and callback redirects to `/dashboard`.
4. Sign out and confirm the login session ends.
5. Visit `/dashboard`, `/settings`, and `/up` unauthenticated where appropriate.
6. Confirm protected pages redirect to `/` or landing/auth flow; no password login exists.

**My notes:**

---

## Task 04 - Landing, privacy, and terms pages

**Status:** Not started

**Depends on:** Tasks 02 and 03

**Prompt:**
```text
Build the public landing page and static privacy/terms pages from UI_SPEC.md. Use real v1 claims and values from config. The landing report card and recommendations must be clearly labelled sample content. Wire the primary CTA to Google login and add an existing user return to dashboard behavior. Add no fake testimonials, logos, prices, or statistics.
```

**Manual check:**
1. Confirm `/` has a real Google login CTA.
2. Confirm sample report content is clearly labelled.
3. Confirm `/privacy` and `/terms` contain clearly marked placeholder text.
4. Check landing sections at 360px and 1280px with no overlap or horizontal scroll.
5. Confirm only site count and scan count values from real config are shown.

**My notes:**

---

## Task 05 - Database models, migrations, policies, and configuration

**Status:** Not started

**Depends on:** Task 03

**Prompt:**
```text
Create WebPulse migrations/models for users, websites, scans, and findings, including fields and cascade deletes described in PROJECT_SPEC.md. Add WebsitePolicy and ScanPolicy. Add config/webpulse.php for plan limits, category weights, scoring thresholds, and relevant scan limits. Implement PlanLimits for site count, scans today, one active scan, and cooldown. Scope all website/scan queries to the logged-in user.
```

**Manual check:**
1. Run `php artisan migrate:fresh`; confirm all tables and indexes are created.
2. Confirm user deletion cascades to websites, scans, and findings.
3. Confirm each user's website list contains only their own sites.
4. Confirm direct access to another user's `/sites/{id}` or `/scans/{id}` is denied.
5. Confirm the free plan limits match config.

**My notes:**

---

## Task 06 - URLGuard and SafeHttp

**Status:** Not started

**Depends on:** Task 05

**Prompt:**
```text
Implement UrlGuard and SafeHttp exactly as specified in PROJECT_SPEC.md. Reject bad schemes, credentials, ports, localhost, private/link-local/reserved IP ranges, multicast, carrier-grade NAT, IPv6 variants, and redirect targets. Pin DNS with CURLOPT_RESOLVE. Implement manual redirect following with a five-hop limit, timeouts, size limits, HTML content checking, and WebPulseBot identification. Add focused Http-fake and guard unit tests.
```

**Manual check:**
1. Test `http://localhost`, `127.0.0.1`, `169.254.169.254`, and a `.local` hostname.
2. Confirm each returns a friendly validation error, not a crash.
3. Test a nonexistent public domain.
4. Test a public URL that times out or returns a redirect loop if a safe test endpoint is available.
5. Confirm no cookie, app auth token, or secret header is sent to scanned websites.

**My notes:**

---

## Task 07 - Scan context and SEO checker

**Status:** Not started

**Depends on:** Task 06

**Prompt:**
```text
Create ScanContext to hold a single homepage response and implement the Checker interface plus SeoChecker. Cover title, description, H1, html lang, canonical, Open Graph/Twitter tags, robots meta, robots.txt, sitemap.xml, image alt coverage, favicon, and JSON-LD according to PROJECT_SPEC.md. All robots, sitemap, favicon, and other outbound requests must use SafeHttp. Save stable finding keys and add a small Http-fake fixture test.
```

**Manual check:**
1. Scan `https://example.com`.
2. Review SEO findings and confirm they reflect real page markup.
3. Scan a larger public site and verify no hard crash or duplicate result.
4. Confirm a fixture HTML test passes.
5. Confirm every displayed SEO value is escaped/truncated.

**My notes:**

---

## Task 08 - Security checker

**Status:** Not started

**Depends on:** Task 07

**Prompt:**
```text
Implement SecurityChecker. Verify HTTPS, HTTP-to-HTTPS redirect behavior, TLS certificate validity, certificate expiry thresholds, required security headers, mixed-content resources, and exposed server/version headers. Use UrlGuard before TLS socket access and keep all thresholds configurable. Add a focused Http-fake test.
```

**Manual check:**
1. Scan a known HTTPS site and inspect returned headers.
2. Confirm valid certificates do not report false expiry failures.
3. Confirm `HSTS`, CSP, and other missing headers are actual findings.
4. Confirm mixed-content findings only come from real `http://` resources.
5. Confirm inaccessible TLS details become `not_checked`, not fabricated findings.

**My notes:**

---

## Task 09 - Mobile and links checkers

**Status:** Not started

**Depends on:** Tasks 07 and 08

**Prompt:**
```text
Implement MobileChecker and LinksChecker. Mobile checks must include viewport, zoom disabling, and graceful optional PageSpeed audit handling. LinksChecker must extract homepage links, resolve/deduplicate/cap at 50 internal-first, skip non-web schemes, use SafeHttp and UrlGuard, and use HEAD with a GET fallback. Report broken links, skipped private targets, timeouts, and redirect chains. Add Http-fake or pool-fake tests.
```

**Manual check:**
1. Scan `https://example.com` and confirm homepage-only link behavior.
2. Confirm more than 50 links never cause an unbounded request count.
3. Confirm mailto, tel, javascript, and anchors are skipped.
4. Confirm private or localhost links are reported as skipped, not requested.
5. Confirm mobile viewport findings match real page markup.

**My notes:**

---

## Task 10 - PageSpeed checker and score calculator

**Status:** Not started

**Depends on:** Task 09

**Prompt:**
```text
Implement PageSpeedChecker for performance and accessibility using the PSI v5 endpoint, mobile strategy, repeated category query parameters, PAGESPEED_API_KEY, a 60-second timeout, and one 5xx retry. Extract scores, lab metrics, and present accessibility audits safely. Implement the global hourly PSI safety valve. Implement the pure PHP ScoreCalculator with config weights, available-category re-normalization, deterministic category scores, grade boundaries, and partial-scan behavior. Add focused tests.
```

**Manual check:**
1. Run with a real PageSpeed API key and confirm real scores appear.
2. Break or remove the key and confirm both PSI categories become `not_checked`.
3. Simulate a quota/timeout condition if possible and confirm the rest of the report remains useful.
4. Verify grade boundaries: 90+, 75-89, 50-74, below 50.
5. Verify unavailable category weights are re-normalized and fewer than three categories show partial scan.

**My notes:**

---

## Task 11 - Scan runner and queue job

**Status:** Not started

**Depends on:** Tasks 07 through 10

**Prompt:**
```text
Implement RunScan and ScanRunner. Create queued scans, set running timestamps/progress, fetch the homepage once through SafeHttp, run all checkers in required order, catch each checker independently, update progress/current_step, calculate score, update website summary fields, and finish or fail correctly. Ensure a deleted website exits quietly and a scan older than five minutes can be surfaced as timed out. Add a small queue/job test if practical without real network calls.
```

**Manual check:**
1. Start `php artisan queue:work`.
2. Add and scan `https://example.com`.
3. Confirm progress moves and current-step text is honest.
4. Confirm a completed report appears and every category is checked or `not_checked`.
5. Try a nonexistent domain and a timeout/non-HTML page; confirm a calm failed state.
6. Confirm leaving the progress page does not stop the scan.

**My notes:**

---

## Task 12 - Optional AI ScanAdvisor

**Status:** Not started

**Depends on:** Task 11

**Prompt:**
```text
Keep the ScanAdvisor implementation available behind WEBPULSE_AI_ENABLED, defaulting to false. Verify Laravel AI SDK APIs from official docs before changing them. While disabled, do not call the provider and show a clear disabled/unavailable state. When explicitly enabled, send only compact real findings and scores; validate output, remove unknown finding references, clamp lengths, cap recommendations, and keep AI failure from failing or changing the scan score. Add/update tests with the SDK fake; never call real AI in tests.
```

**Manual check:**
1. Confirm with AI disabled that a scan completes without a provider call and shows no AI-generated claims.
2. Confirm the score and findings are still available with AI disabled.
3. Only if the user later enables AI intentionally, verify a real summary uses actual findings and unknown finding references are dropped.
4. Break the AI key only during that optional enabled-mode check; confirm the scan remains complete and the AI state is clear.

**My notes:**

---

## Task 13 - Dashboard and add website flow

**Status:** Not started

**Depends on:** Tasks 04, 05, 06, and 11

**Prompt:**
```text
Implement the Dashboard Livewire page and add-website modal. Show live config-based limits, average/latest scores, open issue counts, recent scan sparklines, running status, cooldown, and a mobile bottom sheet. Validate and normalize entered URLs, prevent duplicates, enforce PlanLimits server-side, and offer Scan now after successful creation. Build dashboard empty/loading/error states.
```

**Manual check:**
1. Add a valid public website.
2. Try entering `example.com` and confirm `https://` normalization.
3. Try adding the same URL twice; confirm a friendly duplicate error.
4. Confirm limit and cooldown restrictions cannot be bypassed by repeated actions.
5. Confirm a running scan has a visible status chip.
6. Check dashboard at 360px and 1280px.

**My notes:**

---

## Task 14 - Website detail and live scan/report pages

**Status:** Not started

**Depends on:** Tasks 11, 12, and 13

**Prompt:**
```text
Implement Livewire pages for website detail and scan. Build the signature live progress ring/stepper, wire:poll.2s only while queued/running, failed state, report header/category cards, AI summary/recommendations, and full finding filters/accordions. Add score history and category trend data to website detail, deletion confirmation, scan cooldown, and report retry AI behavior. Use reusable components and escape all scanned content.
```

**Manual check:**
1. Start a real scan and watch live progress for every step.
2. Confirm polling stops after completion or failure.
3. Confirm report category cards and findings reflect real scan data.
4. Open all finding filters and expand/collapse accordions.
5. Confirm failed/`not_checked` categories are visually clear and never score.
6. Delete a website only after confirmation and confirm its scan/findings are removed.

**My notes:**

---

## Task 15 - Settings and account deletion

**Status:** Not started

**Depends on:** Task 05

**Prompt:**
```text
Implement the Settings Livewire page with account information, plan usage, and typed-confirmation account deletion. Deletion must honor the user policy and cascade-delete the user's data. Show clear plan counts, a free-plan label, and a friendly confirmation/cancel flow.
```

**Manual check:**
1. Confirm name, email, avatar, plan, site usage, and scan usage are correct.
2. Confirm account deletion requires the expected typed confirmation.
3. Cancel once and confirm no data is deleted.
4. Delete a test account and confirm all owned websites/scans/findings disappear.

**My notes:**

---

## Task 16 - Security, throttles, and responsive hardening

**Status:** Not started

**Depends on:** Tasks 03 through 15

**Prompt:**
```text
Add per-IP throttles to login routes and scan actions, Livewire loading states, duplicate-submit protection, failure/empty states, and exact authorization scopes. Review all dynamic scanned content for escaping and overflow. Complete the 360/390/768/1024/1280 responsive pass and reduced-motion behavior. Do not add deployment configuration.
```

**Manual check:**
1. Trigger repeated login or scan actions and confirm throttling works.
2. Confirm one active scan per user.
3. Inspect code evidence and confirm dynamic scanned content is escaped.
4. Check all pages at 360px, 390px, 768px, 1024px, and 1280px.
5. Confirm no horizontal page scroll and no overlapping fixed bars/modals.
6. Enable reduced motion and confirm animations stop or render final states.

**My notes:**

---

## Task 17 - README and final local verification

**Status:** Not started

**Depends on:** All implementation tasks

**Prompt:**
```text
Write a README under 40 lines with short local setup steps and the complete .env variable list. Run php artisan migrate:fresh, php artisan test, npm run build, and all local end-to-end and bad-target checks in PROJECT_SPEC.md and AGENTS.md. Fix failures yourself. Do not add deployment setup.
```

**Manual check:**
1. Clone or reset to a clean local copy and follow README only.
2. Confirm web server, Vite, MySQL, and queue worker all start locally.
3. Sign in with Google and sign out.
4. Add and scan both `https://example.com` and one larger real site.
5. Try all bad targets listed in the project verification requirements.
6. Break the AI key and confirm the report still completes.
7. Run the app at all required viewport sizes.
8. Check `storage/logs` for PHP errors and browser console for runtime errors.

**My notes:**

---

## Final verification matrix

| Area | Required result |
|---|---|
| Database | `php artisan migrate:fresh` succeeds |
| Tests | `php artisan test` passes |
| Frontend | `npm run build` succeeds |
| Authentication | Google login/logout and guest protection work |
| Scanning | Real public scans complete through a queue worker |
| Safety | Private, loopback, metadata, timeout, DNS, and redirect cases fail safely |
| AI | Success and unavailable-key paths both work |
| Ownership | Users cannot access another user's data |
| Limits | Site, daily scan, concurrency, and cooldown limits work |
| Responsive | No horizontal overflow at 360, 390, 768, 1024, and 1280px |
| Setup | README steps reproduce a fresh local setup |
