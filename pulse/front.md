# Pulse — Frontend Guidelines

Living document. Read this before touching any UI.

## Hard rules

1. **No mock data. No dead buttons.**
   - If a button doesn't do anything, don't add it.
   - If a number / status / label is shown, it must be real (sourced from the DB / a real signal). Never invent a stat.
   - If a feature isn't wired, ship the page without it — not with a placeholder.

2. **One accent color, used everywhere.**
   - Primary accent: **indigo-500** (`#6366f1`). Hover: indigo-400. Active: indigo-600.
   - Backgrounds: **slate-950 / #05060f** (page base), **slate-900/60** (cards, translucent), **slate-950/60** (inputs).
   - Text: **white** (headings), **slate-300** (labels), **slate-400** (secondary), **slate-500** (hints).
   - Borders: **slate-700/60** or **slate-800**.
   - Error / destructive: **rose-500** family, used **only** for actual errors.
   - **Do not** use fuchsia, cyan, purple, emerald, or any other accent in the UI. No rainbow gradients. No multicolor text.

3. **No generic AI clutter. Cut anything that screams "demo".**
   - "All systems operational" badges → no.
   - "Remember me" checkboxes / toggles → no (not wired to anything useful in this app).
   - "Forgot password?" links → no (no reset flow exists).
   - Live ticking counters / fake stats → no.
   - "Welcome to <Brand>" with a gradient brand-name → no.
   - "Signing in…" loading labels → no (the request is fast enough; the button just disables).
   - Social-login buttons (GitHub / Google / etc.) → **only** if the OAuth flow is real. Otherwise omit entirely.

4. **Form pages stay focused on the form.**
   - Header: page title + one short sentence. Nothing more.
   - Body: the form, error messages, and the primary submit button. That's it.
   - Footer: exactly one link (the alternate action, e.g. "Sign up" / "Sign in").

## Visual system (consistent across every page)

- **Background**: `.bg-aurora` — single indigo-tinted radial gradient on `#05060f`. Subtle, not a rainbow.
- **Decorative layer**: floating indigo orb + faded dot grid. No fuchsia, no cyan.
- **Logo**: indigo gradient square (`from-indigo-500 to-indigo-600`) with two staggered pulse rings.
- **Cards**: `bg-slate-900/60 border border-slate-700/60 backdrop-blur-2xl`, rounded-2xl, subtle top-edge highlight (`from-white/10 to-transparent`).
- **Inputs**: icon-prefixed, `bg-slate-950/60 border-slate-700`, focus ring `ring-4 ring-indigo-500/20` + border-indigo-500.
- **Buttons**: solid indigo-500 with hover indigo-400 and a shimmer sweep on hover. No gradient, no multicolor.
- **Motion**: fade-in-up on header and card, pulse on logo rings, ping on a single status indicator *only if* it reflects real state.
- **Sparkline (on monitor show page)**: pure SVG, indigo stroke, indigo-to-transparent fill, no JS library.

## Destructive actions

- **Never** rely on the browser's `confirm()` dialog alone for destructive actions.
- Use the shared `partials/confirm-modal.blade.php`:
  ```html
  <form id="form-id" method="POST" action="…">@csrf @method('DELETE')</form>
  <button data-confirm-trigger
          data-form="form-id"
          data-confirm-title="Delete monitor?"
          data-confirm-body="…"
          data-confirm-ok="Delete">Delete</button>
  ```
- The modal already lives in `layouts/app.blade.php` — pages just need a trigger and a target form. Works for sign-out, delete monitor, revoke token, delete account.

## Settings page (when extending)

Located at `/settings?tab={profile|password|notifications|tokens|danger}`. Tabs are query-string driven; the controller's `index()` resolves which one to render. When adding a new section:
- Add the tab to the `$items` array in `resources/views/settings/index.blade.php`.
- Add the case in the template's `if/elseif` block.
- Add the route + controller method.
- Keep the same indigo-only palette.


## Animation budget

- Keep it short and quiet. No 14-second orbs, no multiple competing motion sources.
- Pulse ring: 2.2s.
- Fade-in: 0.4s, ease-out, 80ms stagger max.
- Shimmer sweep on button hover: 0.6s.
- No bouncing, no scaling on form fields.

## Copy

- Short, direct, lowercase where it reads naturally. No exclamation marks. No emojis.
- Error messages come from the server via `@error` / `$errors` — do not invent client-side ones.
