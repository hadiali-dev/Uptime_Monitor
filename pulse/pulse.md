# Pulse — Build Roadmap

Production-grade uptime monitoring system. Laravel learning vehicle + portfolio anchor.

**Status legend:** `[x]` done · `[ ]` not started

---

## 1. Project Vision

Pulse checks whether URLs are up, on a schedule, at scale, without blocking the web server, and tells someone the moment something breaks. That's the whole product. The value isn't the idea — it's proving you can build the unglamorous 80%: reliable background processing, correct state transitions, alerting that doesn't spam, and a system that keeps working when a target is slow or hanging.

This is the same distributed-systems problem you scoped in the original BullMQ/Node version. Laravel just gives you Queue and Scheduler as first-class framework features instead of you wiring Bull + node-cron yourself.

| Node/BullMQ concept | Laravel equivalent |
|---|---|
| node-cron trigger | Task Scheduling (`app/Console/Kernel.php` or `routes/console.php`) |
| BullMQ Job | Queued Job (`php artisan make:job`) |
| BullMQ Worker process | `php artisan queue:work` |
| Redis (required) | Queue driver — `database` first, `redis` later (same optional-adapter pattern as Warden) |
| Mongoose model | Eloquent model |
| Express middleware | Laravel Middleware |
| Express route handler | Controller method |
| EventEmitter | Laravel Events + Listeners |
| Bull Board (queue dashboard) | Laravel Horizon (Phase 12) |

---

## 2. System Architecture

Three separate processes, same codebase. This separation is the single most important architectural idea in Pulse — internalize it now.

```
                    ┌─────────────────┐
                    │   Web Process    │  php artisan serve (dev)
                    │  (Controllers,    │  nginx + php-fpm (prod)
                    │   Livewire, API)  │
                    └────────┬─────────┘
                             │ reads/writes
                             ▼
                    ┌─────────────────┐
                    │    Database      │  SQLite (dev) → Postgres (prod)
                    │ monitors, checks,│
                    │  incidents, ...  │
                    └────────▲─────────┘
                             │ reads/writes
              ┌──────────────┴───────────────┐
              │                               │
     ┌────────┴────────┐           ┌─────────┴────────┐
     │   Scheduler       │  pushes  │   Queue Worker     │
     │ schedule:run       │────────▶│   queue:work        │
     │ (cron, every min)  │  jobs   │ (long-running proc)  │
     └────────────────────┘         └──────────┬───────────┘
                                                │ HTTP request
                                                ▼
                                        ┌───────────────┐
                                        │ Target website │
                                        └───────────────┘
```

**Why this matters:** the web process must never block on an HTTP check to some random third-party site. If it did, one slow target would freeze your entire dashboard for every user. The scheduler's only job is to say "these monitors are due" and hand off. The worker does the actual slow work, isolated, retryable, and horizontally scalable (run more workers if you have more monitors). This is the same reason you isolated detection logic from response handling in BotShield.

---

## 3. Data Model

```
users
 └─┬─ monitors (user_id FK, nullable until Phase 7)
   │    ├── id
   │    ├── name
   │    ├── url
   │    ├── interval_seconds     (default 60)
   │    ├── timeout_seconds      (default 10)
   │    ├── is_active            (boolean)
   │    ├── last_status          (enum: pending|up|down) — denormalized for fast dashboard reads
   │    ├── last_checked_at      (nullable timestamp)
   │    └── timestamps
   │
   ├─┬─ checks (monitor_id FK) — immutable event log, one row per check performed
   │    ├── id
   │    ├── status               (enum: up|down)
   │    ├── status_code          (nullable int)
   │    ├── response_time_ms     (nullable int)
   │    ├── error_message        (nullable text)
   │    └── checked_at
   │
   └─┬─ incidents (monitor_id FK) — derived: one row per down period
        ├── id
        ├── started_at
        ├── resolved_at          (nullable — null = still ongoing)
        ├── duration_seconds     (nullable, filled on resolve)
        └── timestamps

status_pages (Phase 9, user_id FK)
 └── status_page_monitor (pivot: status_page_id, monitor_id)
```

**Design decisions worth knowing the "why" of:**

- `checks` has no `updated_at` — a check is an immutable fact that happened once. Giving it mutable timestamps would be modeling it wrong.
- `last_status` on `monitors` is denormalized (duplicated) from `checks`. Pure relational design would compute "current status" by querying the latest check every time. We cache it instead because the dashboard reads this constantly and recomputing per request doesn't scale. This is a deliberate read-speed-vs-normalization trade-off — the kind of call you'll be asked to defend in a system design interview.
- `incidents` are derived data (built from consecutive `down` checks via an Event Listener in Phase 5), not something a user creates directly.

---

## 4. Build Phases

### Cut 1 — Core Loop (must work end-to-end before touching anything else)

- [x] **Phase 0 — Environment + `Monitor` migration/model**
  Fedora + PHP + Composer + SQLite set up. `monitors` table exists. Basic `Monitor` model with `$fillable` and `casts()`.

- [ ] **Phase 1 — CRUD (Controllers, Form Requests, Routes, Blade)**
  *Concepts:* Resource controllers, route model binding, Form Request validation, Blade templating.
  *Build:* Create/list/edit/delete monitors through a real web UI, not tinker.
  *Why it matters:* Form Requests teach you to validate at the edge, not inside controllers — same instinct as validating input in Express middleware before it touches business logic.

- [ ] **Phase 2 — `Check` model + relationship**
  *Concepts:* Eloquent relationships (`hasMany` / `belongsTo`), migrations with foreign keys.
  *Build:* `checks` table + model. `Monitor::checks()` relationship. Seed some fake checks via a factory to sanity-check queries.

- [ ] **Phase 3 — Task Scheduling**
  *Concepts:* `routes/console.php` scheduling, artisan commands, cron.
  *Build:* An artisan command `pulse:dispatch-checks` that finds monitors due for a check (based on `interval_seconds` + `last_checked_at`) and queues a job for each. Scheduled to run every minute via cron.
  *Why it matters:* this replaces node-cron. Same idea, framework-native.

- [ ] **Phase 4 — Queues + the actual check Job**
  *Concepts:* Jobs, the Queue system, Laravel's HTTP client, job timeouts/retries.
  *Build:* `CheckMonitorJob` — makes the HTTP request with a timeout, records a `Check` row, updates `monitor.last_checked_at` and `last_status`.
  *Why it matters:* this is the direct BullMQ-worker equivalent. Get retry/timeout/failure handling right here — it's the core reliability piece of the whole project.

- [ ] **Phase 5 — Events + Listeners + Incidents**
  *Concepts:* Domain events, listeners, state machines.
  *Build:* When a check's status differs from the monitor's previous `last_status`, fire `MonitorStatusChanged`. A listener opens a new `Incident` on down, resolves the open one on recovery (fills `resolved_at` + `duration_seconds`).
  *Why it matters:* this is the most "senior engineer" phase — modeling state transitions correctly (debouncing flapping, not double-opening incidents) is a real skill, not boilerplate.

- [ ] **Phase 6 — Notifications**
  *Concepts:* Laravel Notifications, mail channel, custom notification channels.
  *Build:* Email alert on incident open/resolve. Stretch: a custom webhook channel (Discord/Slack-style POST) — good for showing you can extend the framework, not just consume it.

**Checkpoint: Cut 1 done = a monitor can be created, gets checked on schedule, detects downtime, and emails you. This alone is a demoable product.**

### Cut 2 — Portfolio Extensions

- [ ] **Phase 7 — Auth + Policies (multi-user)**
  *Concepts:* Laravel's built-in auth, Policies, authorization.
  *Build:* `monitors.user_id`, a `MonitorPolicy` so users can only see/edit their own monitors.

- [ ] **Phase 8 — Livewire dashboard**
  *Concepts:* Livewire components, reactive PHP without leaving the backend.
  *Build:* Monitor list that updates status live (polling or Livewire's wire:poll) without a page refresh or a separate JS frontend framework.
  *Why it matters:* Livewire is heavily used in the Laravel/PHP job market you're targeting locally — showing it demonstrates you're not just "Laravel as an API," you know the ecosystem's actual dominant pattern.

- [ ] **Phase 9 — Public Status Pages**
  *Concepts:* Public (unauthenticated) routes, many-to-many relationships, route model binding by slug.
  *Build:* `/status/{slug}` — a public page showing uptime % for a chosen set of monitors. This is the feature that makes Pulse recognizable as "a real uptime monitor" instead of a CRUD demo — every commercial tool (UptimeRobot, Better Stack) has this.

- [ ] **Phase 10 — API layer (Sanctum)**
  *Concepts:* Token-based API auth, API resources (JSON shaping), rate limiting on API routes.
  *Build:* `/api/monitors` mirroring the web routes, token-authenticated. Directly demonstrates API design skills for remote job applications.

### Hardening & Shipping

- [ ] **Phase 11 — Testing pass (Pest)**
  Should happen *alongside* every phase above, not just here — but use this phase to fill gaps: feature tests for the check job (mock HTTP responses), the incident state machine (this is the highest-value thing to test — get the up/down transition logic wrong and the whole product lies to users).

- [ ] **Phase 12 — Redis + Horizon**
  *Concepts:* Swapping queue drivers, Laravel Horizon (queue monitoring dashboard).
  *Build:* Move from `database` queue driver to `redis`, add Horizon for a live dashboard of job throughput/failures. Direct parallel to your Redis-optional adapter pattern in Warden — same lesson, this time from the framework's side.

- [ ] **Phase 13 — Deployment**
  *Concepts:* Docker Compose (app + Postgres + Redis + worker + scheduler as separate services), GitHub Actions CI, VPS deployment (Hetzner, matching your existing sanctions-aware infra strategy).
  *Build:* `docker-compose.yml` bringing up the full stack with one command. CI running Pest on every push. A live deployed URL — this is what turns "I built this" into a link a recruiter can click.

- [ ] **Phase 14 — Portfolio packaging**
  README with the architecture diagram from this doc, screenshots, the live demo link, and a short "what I'd improve with more time" section (multi-region checks, TCP/ping monitor types, Slack integration). That last section signals seniority — it shows you know the edges of what you built.

---

## 5. Deployment Target

Hetzner VPS (matches your existing constraint-aware infra strategy) or Fly.io as a free-tier alternative. Full stack in `docker-compose.yml`: `app`, `postgres`, `redis`, `worker` (queue:work), `scheduler` (cron running schedule:run). GitHub Actions runs Pest on every push before allowing merge to main.

---

## 6. Ground Rules (carried over from earlier discussion)

- Pint runs on every commit — no style debates.
- A test gets written the same day as the feature, not after.
- Controllers stay thin — business logic lives in Jobs/Actions/Listeners, not controller methods.
- Don't build a phase before the previous one actually works. "100% pro from the start" means good habits applied consistently, not maximum structure on day one.