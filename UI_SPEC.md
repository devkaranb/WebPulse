# WebPulse UI specification

## Visual direction

Create a dark, premium SaaS dashboard with restrained indigo accents, near-black page backgrounds, layered surfaces, fine borders, clear score colors, and compact mono labels for technical values. Use the existing WebPulse CSS tokens and Blade/Tailwind classes rather than adding a component library. Use real app data only; clearly label any landing-page sample report as illustrative.

## Shared design requirements

- Start at 360px wide and scale through 390px, 768px, 1024px, and 1280px.
- Prevent horizontal scrolling and content clipping at every width.
- Interactive targets should be at least 44px tall/wide where practical.
- Maintain readable contrast, visible keyboard focus, and semantic headings/labels.
- Use reduced-motion-aware transitions. Essential information must not depend on animation.
- Escape scanned/user content and constrain long URLs, titles, and finding text so they wrap or truncate safely.
- Keep loading, empty, failed, and “Not checked” states explicit and calm.

## Public pages

- Landing page: concise value proposition, Google sign-in CTA, truthful v1 capabilities/limits, how-it-works content, and an illustrative report card labelled “Sample report” / “Preview only.”
- Privacy and terms pages: clearly marked local-product placeholder text, not legal advice.
- Guests return to the landing/sign-in flow; signed-in users can reach the dashboard.

## Authenticated shell

- Desktop: fixed/anchored navigation sidebar, top content header, and a constrained main content column.
- Mobile: compact top bar and bottom navigation; account and primary actions remain reachable.
- Shared components: score ring, grade/status chips, card/stat card, buttons, modal, toast, empty state, skeleton, sparkline, and category icon.
- Loading actions should prevent accidental duplicate submissions and communicate progress.

## Dashboard

Show plan name and live configurable site/daily-scan usage; latest and average scores; open issue counts; each website with latest score/history sparkline, running/failed status, and cooldown; and a clear add-website action.

The add flow should work as a mobile bottom sheet, normalize a hostname to HTTPS when appropriate, validate input, explain duplicates/limits, and offer “Scan now” after successful creation.

## Website and scan report

- Website detail: score history, category trends, recent scans, status, and confirmed deletion.
- Scan in progress: prominent score/progress ring, honest step labels, and polling only while queued/running.
- Completed report: overall score/grade, partial-scan disclosure, category cards, findings, and optional AI summary/recommendations only when enabled and available.
- Finding controls: category/severity filters and accessible expand/collapse details. Distinguish fail, warning, info, and not-checked states.
- Failed scan: explain failure and provide a safe retry action where permitted.

## Settings

Show account details, Google identity/avatar when available, free-plan usage, and a friendly cancelable account-deletion flow requiring typed confirmation.

## Implementation note

Tailwind utilities provide responsive layout and component styling. `resources/css/app.css` owns theme tokens, base styles, the custom WebPulse card/hero/ring styles, and reduced-motion behavior. Alpine is supplied by Livewire; do not add another JS framework.
