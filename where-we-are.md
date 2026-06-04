# Where We Are — Dynamic VIP Portal

## 📍 Current Production State

**Entry Portal (`index.php` + `css/style.css` + `js/app.js`)**
- Glassmorphism name input form (Arabic/RTL) — **working**
- Sakura particle system: adaptive budget (28–120 petals), cursor repulsion, 60fps frame-skipping — **working**
- Phase transition: glass panel expands fullscreen, canvas fades, background darkens — **working**
- Name submission: POSTs to `check_name.php`, receives route, triggers `grandTransitionToRoute()` — **working**
- Progress persistence: `update_progress.php` called during transition, auto-unlocks VIP when all 4 routes visited — **working**
- Error resilience: `console.warn` fallback, 2-second button label reset — **working**

**Session Gateway (`api/check_name.php`)**
- Validates against 4 allowed names (بتول, فلاولة, مايزينة, ماي سانشاين) — **working**
- Rejects exhausted batoul if other routes remain unvisited — **working**
- Detects `is_trapped` and redirects to batoul_trap route — **working**

**Puzzle Handlers (4 independent state machines)**
- **Batoul** (`batoul_handler.php`): q1–q4 yes/no dialogue; fake crash on q4 "no" attempts 1–2; permaban black-screen on attempt 3 — **working**
- **Batoul Trap** (`batoul_trap_manager.php`): recovery dialogue, stickman door-animation sequence, randomized No-button phase with escalating modifiers (hide, disable, explode, swimming stickman) — **working**
- **Flawla** (`flawla_handler.php`): accepts numeric rating, returns fixed "37" response + audio sequence contract — **working**
- **Maizina** (`maizina_handler.php`): q1–q3 affirmations; "no" on q3 triggers theme-cycling, game-over overlay, then infinite AI persona with cursor-evasion — **working**
- **Sunshine** (`sunshine_handler.php`): returns 4-phase JSON contract (mountain sunrise, 3D wax-sealed envelope, light-burning quote, hardware exit trigger) — **working**

**Progress & VIP Pipeline**
- `update_progress.php`: Marks route visited, promotes `vip_status` from `locked` → `pending` when all 4 complete — **working**
- `upload_vip_audio.php`: Validates MIME (webm/ogg) + size (5MB), stores in `uploads/audio/` — **working**
- `admin/dashboard.php`: Lists all sessions with flag status + audio preview — **working**
- `admin/change_status.php`: Approve/lock VIP access — **working**

**Infrastructure**
- `config.php` + `session_init.php`: PDO via env vars, session auto-start, `vip_sessions` row auto-create — **working**
- `init_dynamic_vip_db.sql`: Full schema with path flags, trap lock, attempt counter, VIP enum — **working**
- `api/_http.php`: Shared `respond()`, `json_header()`, `require_method()` — **working**

---

## 🚧 Active Technical Friction Points

**1. No Frontend Puzzle UIs Exist**
All 5 backend puzzle handlers return JSON contracts, but there are zero frontend renderers. `grandTransitionToRoute()` only darkens the background — no per-route panels, no question/answer UI, no audio player, no trap animations. The backend is fully wired but invisible to the user.

**2. `batoul_handler.php` q3 "no" Branch Bug**
When the user answers "no" to "كم مر من الوقت؟", the handler returns a `delayed` sub-object with `ms` and `text` keys — but the `response` key is never set in the JSON payload. The frontend (once built) would have nothing to display in the primary text slot.

**3. Sunshine Handler Is Static**
`sunshine_handler.php` returns the full 4-phase contract on every call regardless of session state. No progression tracking, no phase gating — the user could replay phase 1 indefinitely. Stateful progression logic was never implemented.

**4. Admin Dashboard Has No Authentication**
`admin/dashboard.php` has zero access control. Any visitor who knows the path can view all session tokens, flags, trap statuses, and play uploaded audio. No login, no IP restriction, no session check.

**5. Uploads Directory Bootstrap**
`uploads/audio/` has no `.gitkeep` and no creation logic in the main app flow. If the directory doesn't exist and the first upload attempt's `mkdir()` fails (permissions), the upload silently errors with a 500 response.

**6. No Route-Specific Error States**
If `check_name.php` returns an unexpected route or `update_progress.php` fails mid-transition, the UI permanently stays in the "route" phase (dark background, hidden scene) with no recovery path. The user would see a blank dark screen with no fallback UI.

---

## 🧭 Next Functional Milestones

**Frontend**
- [ ] Build per-route puzzle panels (Batoul dialogue, Flawla audio player with rating input, Maizina game with cursor-evasion "no" button, Sunshine sunrise animation + seal interaction).
- [ ] Wire panel transitions: `grandTransitionToRoute()` should load and display the correct puzzle UI instead of just darkening the screen.
- [ ] Implement VIP gateway button (glowing gold) that appears when `vip_status` reaches `pending`.
- [ ] Build audio recording UI using `MediaRecorder API` to feed `upload_vip_audio.php`.
- [ ] Add error recovery UI: a "العودة" (return) button or auto-timeout that resets `body.dataset.phase` and re-shows the name form when a route fails.

**Backend**
- [ ] Add admin authentication: simple password gate or IP whitelist on `admin/dashboard.php` and `admin/change_status.php`.
- [ ] Fix `batoul_handler.php` q3 "no" path: ensure `response` key is populated along with `delayed`.
- [ ] Add stateful progression to `sunshine_handler.php`: track current phase in session, gate re-entry.

**Database**
- [ ] Write seed SQL for `card_classes` equivalent: insert the 4 name routes as reference data.
- [ ] Create a `bin/migrate.php` script that runs `init_dynamic_vip_db.sql` programmatically (reads file, executes each statement).

**Infrastructure**
- [ ] Add `.env.example` documenting `DYNAMIC_VIP_DB_DSN`, `DYNAMIC_VIP_DB_USER`, `DYNAMIC_VIP_DB_PASS`.
- [ ] Add `uploads/audio/.gitkeep` to preserve directory in fresh clones.
