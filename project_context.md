# Project Context: Dynamic VIP Portal

## Active Architecture (3-File Modular)

```
index.php         42 lines   — PHP declaration + semantic HTML shell + container ID tags
css/style.css    215 lines   — All styles + container ID tags
js/app.js        230 lines   — Sakura physics, cursor repulsion, checkName(), form handlers + container ID tags
                 ─────────
Total            487 lines   (zero-waste core UI + ID annotation)
```

### Entry Point (`index.php`)
- PHP strict declaration
- `<canvas id="blossoms-canvas">` — Sakura particle layer
- `<div class="scene">` — Glass panel with name input form
- Links: `css/style.css?v=<?=time()?>` + `<script src="js/app.js" defer>`

### Styles (`css/style.css`)
- Root custom properties (pink gradient palette, glass defaults)
- Body: radial + linear gradient background
- `#blossoms-canvas` — fixed fullscreen, `z-index: -10`, `pointer-events: none`
- `.scene` / `.panel` / `.glass-ui` — centered glassmorphism card
- `.input` / `.label` / `.btn` — form controls with focus glow
- Phase transition: `body[data-phase="transition"]` (panel expands, canvas fades)
- Route phase: `body[data-phase="route"]` (dark background, scene hidden)

### Logic (`js/app.js`)
- `createBlossomsCanvas()` — Adaptive particle system (28–52 petals), cursor repulsion physics (90px radius, inverse-proportional force), frame-skipping scheduler
- `checkName(name)` — POST to `api/check_name.php`, returns route data
- `grandTransitionToRoute(route)` — Sets `body.dataset.phase` to 'transition' then 'route' after 950ms
- DOMContentLoaded: Initializes blossoms canvas, visibility pause/resume, clear button, form submit -> checkName -> transition

---

## 🏛️ Centralized Code Container ID Map & Workflow Standards

### 1. Code Container Tags (<id=xxx>)
All code modules within the repository must be strictly enclosed inside unified structural containers to ensure sequential alignment and prevent feature scatter.
- **HTML/PHP Shell**: `` ... ``
- **CSS Styles**: `/* === <id=TAG_NAME> === */` ... `/* === </id=TAG_NAME> === */`
- **JavaScript/API**: `/* === <id=TAG_NAME> === */` ... `/* === </id=TAG_NAME> === */`

### 2. Automated Interactive Dialogue Archive (cli_chat/)
Every interaction causing structural modifications or code iterations must instantly output a comprehensive markdown log inside `cli_chat/` using compound context-driven extensions:
- **Naming Rule**: `<action-summary>.<domain>.md` (e.g., `sakura-physics-refactor.ui.md`)
- **Required Hierarchy**:
  1. Line 1: Strict Process metadata descriptor header.
  2. Section 1: `## 🧠 AGENT INTELLECT & THOUGHT PROCESS` (Chronological steps).
  3. Section 2: `## 💬 THE INTERACTIVE DIALOGUE TRANSCRIPT` (Full verbatim blockquotes).
  4. Section 3: `## 📊 LINE-BY-LINE REFACTORING LEDGER (DIFF MAP)` (Explicit `+`, `-`, `~` git signatures).

---

## Overview

Building a dynamic website specifically for VIP users, combining mystery, comedy and memes with advanced visual interactivity. The project is divided into two phases: first, focusing on the backend (session and state management and data storage), followed by frontend development (glass design and animation effects).

---

## Backend Architecture

- **Technologies:** PHP (XAMPP Local Server) + MySQL Database.
- **State Management:** Tracking user progress across sessions/local storage and the database to prevent manipulation via page refresh.

---

## Breakdown of Paths and Scenarios

### 1. Entry Portal (Homepage)

- A pink background with a glass-like square (glassmorphism) in the center containing a name input field.
- A reserved space (placeholder) for a 2B 3D model character will be merged later using Three.js.
- **Condition:** The entered name must be one of the four options. If the name "Batoul" is exhausted, it cannot be used again until the other options are exhausted.

### 2. "Batoul's" Path (Stubbornness Scenario and Hanging System)

- **Question 1 (Name):** A b-magic welcome message and a "Yes" button only.
- **Question 2 (First Encounter):** - Yes -> Message: "I still laugh about that day."
- No -> Angry cat meme with the text: "We're chasing you."
- **Question 3 (Time):** Any answer -> "That's right." No -> "Wow!!!!! (Even I forgot it ToT)" which then changes after a few seconds to: "I don't keep track of time when I'm happy, ;)".
- **Question 4 (Tlemcen Trap and the Hell of the No Button):**
  - Attempt 1: Pressing "No" -> The system crashes (fake crash). A refresh is required to replay the questions.
  - Attempt 2: Pressing "No" -> It displays "Damn it" and crashes again with the warning "Try what you did and you'll be fine."
  - Attempt 3: Pressing "No" -> The screen goes black, the "No" button disappears with a motion graphic, and the status is programmatically locked `is_trapped = true`.
- **The Stuck System:** If you exit and return, you remain stuck on the black screen with the question "Do you want to retrieve the No button?"
  - Pressing "Yes" -> "Know what to do now" -> The No button appears -> The screen gradually goes black.
- **Stickman Animation:** Door opening scene: A camera zooms in on a sad Stickman boy in the corner of the room. He then gets up, kicks the camera, and closes the door. This is followed by an eye blink animation until the black disappears, and then we return to the final question.
- **Random No Button Phase:** Repeatedly pressing the No button triggers custom messages ("Don't blame me, my sun is far away," "I wish you'd work this summer..."). With each press, the button refreshes and its behavior changes (it disappears, becomes unpressable, explodes, transforms into a swimming stickman, etc.).

### 3. Sunshine Path (Sunrise and Poetic Message)

- Black screen -> An animation of a sunrise emerging from behind mountains in a cheerful color.
- An old piece of paper (between brown and pink) appears with a red wax seal containing a poem.
- The message is folded naturally and floating. When the mouse hovers over it, it gently wobbles with a glow effect. Pressing the seal opens the message, and the text is embossed with a glow effect before settling into black (as if written with light).
- Undo option available when shaking the phone (Shake Event/DeviceMotion).

### 4. "Flawla" Track (Audio Evaluation)

- A custom voice plays, followed by a song.
- The question "Do you think you're pretty?" is followed by a beauty rating out of 10. Regardless of whether the entered number is below 10, the consistent response is: "I'm giving you a 37 as an objective rating... Have you seen yourself in the mirror? Go away, go away, said [entered number]." The return button becomes available when the song ends.

### 5. "Mazina" Track (Escape Game)

- A series of affirmation questions.
- The question "Would you be my Mazina?": The "No" button avoids the mouse. If pressed accidentally: the first two times only the background changes, and on the third time, the text "Don't you hate it?" appears, and the "No" button changes position three times randomly before returning to its original position. After that, whenever the mouse approaches "No," it avoids it, leaving no option but to press "Yes."

---

## VIP Gateway and Final Interaction

- After completing the four paths, the glowing gold (VIP) button opens.
- Pressing it activates audio recording (MediaRecorder API).
- The audio is sent to the backend and appears in the admin dashboard (you) for approval or rejection. Upon approval, the next secret page opens.

---

## Centralized Code Container ID Map

```
index.php:
  <id=HTML_HEAD>        <meta>, <title>, <link> head block
  <id=SAKURA_CANVAS>    <canvas id="blossoms-canvas">
  <id=GLASS_PANEL>       .scene > .panel > form / input / buttons / #route-viewport
  <id=ROUTE_TEMPLATES>   <template id="panel-batoul|flawla|maizina|sunshine">
  <id=SCRIPT_INCLUDE>    <script src="js/app.js"> inclusion point

css/style.css:
  <id=ROOT_VARS>         :root custom properties (pink palette, glass defaults)
  <id=GLOBAL>            *, html, body reset + radial gradient background
  <id=SAKURA_CANVAS>     #blossoms-canvas fixed fullscreen rules
  <id=GLASS_PANEL>       .scene / .panel / .glass-ui / ::before / .panel-inner
  <id=FORM_CONTROLS>     .headline / .sub / .field / .input / .label / .actions / .btn
  <id=BATOUL_UI>         .batoul-bubble / .batoul-actions / .batoul-btn / #q3-input / #angry-cat-meme
  <id=FLAWLA_UI>         .flawla-bubble / .flawla-actions / .flawla-btn / .flawla-btn.glow / .flawla-input
  <id=MAIZINA_UI>        .maizina-bubble / .maizina-actions / .maizina-btn / #maizina-no-btn / .maizina-accepted
  <id=PHASE_TRANSITIONS> body[data-phase="transition|route"] state rules

js/app.js:
  <id=DOM_HELPER>        $() shortcut
  <id=SAKURA_SYSTEM>     createBlossomsCanvas() — full particle engine
  <id=NAME_ROUTING>      checkName() — session gateway call
  <id=TRANSITION>        grandTransitionToRoute() — phase state machine
  <id=BATOUL_CONTROLLER> initBatoulRoute() — q1-q4 state machine, dynamic rendering, Tlemcen trap
  <id=FLAWLA_CONTROLLER> initFlawlaRoute() — audio pipeline, narcissistic 37 rating trap, return gateway
  <id=MAIZINA_CONTROLLER> initMaizinaRoute() — confirmation chain, evasion state machine, AI persona cursor escape
  <id=INIT>              DOMContentLoaded — canvas init, form wiring

api/_http.php:
  <id=HTTP_HELPERS>      respond(), json_header(), require_method()

api/check_name.php:       <id=CHECK_NAME>
api/batoul_handler.php:   <id=BATOUL_HANDLER>
api/batoul_trap_manager.php: <id=BATOUL_TRAP>
api/flawla_handler.php:   <id=FLAWLA_HANDLER>
api/maizina_handler.php:  <id=MAIZINA_HANDLER>
api/sunshine_handler.php: <id=SUNSHINE_HANDLER>
api/update_progress.php:  <id=UPDATE_PROGRESS>
api/upload_vip_audio.php: <id=UPLOAD_VIP_AUDIO>
admin/dashboard.php:      <id=ADMIN_DASHBOARD>
admin/change_status.php:  <id=CHANGE_STATUS>
session_init.php:         <id=SESSION_INIT>
config.php:               <id=DB_CONFIG>
init_dynamic_vip_db.sql:  <id=DB_SCHEMA>
```

## Update and Progress Log (Continuously updated by the CLI)

| Date | Change | Impact |
|------|--------|--------|
| May 28 | Encoding eradication: emoji mojibake fix (`\u{1F338}`), charset attributes on link/script tags, UTF-8 BOM normalization | Cross-browser petal rendering, encoding-safe static assets |
| May 28 | State machine wiring: `grandTransitionToRoute()` now calls `api/update_progress.php` via async fetch | VIP status progression pipeline active |
| May 28 | Error resilience: empty catch blocks replaced with `console.warn` + UI button label feedback | Graceful degradation on network failure |
| May 28 | Dynamic Sakura density: particle upper bound 52 -> 120, density divisor 35000 -> 18000 | Cinematic petal storm at 60fps |
| May 28 | Architectural code separation: CSS -> `css/style.css`, JS -> `js/app.js` | Monolithic 442-line index.php -> 3-file 443-line modular tree |
| May 28 | Absolute purge of 3D model engine, model-viewer library, speech bubble | -139 lines (23.9% reduction), zero-waste core UI |
| May 27 | Frontend deployment: cloud bubble, Sakura physics, cursor repulsion | Cinematic petal density, 60fps uninterrupted |
| May 27 | Backend optimization: 6 proposals applied (redundant SELECTs, DRY helpers) | -48 lines, 2 DB calls eliminated |
| May 27 | Frontend entry portal upgraded: index.php (model-viewer GLB 2b_model.glb with mouse-linked camera orbit + state-driven animation hook; blossoms refactored to cached sprite drawImage with adaptive particle budget; speech bubble remains the only messaging surface) | Full frontend operational |
| May 27 | Admin dashboard added: admin/dashboard.php (session monitoring + audio preview) and admin/change_status.php (approve/lock vip_status JSON endpoint) | Admin backend live |
| May 27 | VIP audio upload endpoint added: api/upload_vip_audio.php + storage uploads/audio/ | Audio pipeline ready |
| May 27 | Sunshine backend handler added: api/sunshine_handler.php | Sunrise + wax-sealed poem contract defined |
| May 27 | Maizina backend handler added: api/maizina_handler.php | No-click escalation + AI persona evasion |
| May 27 | Flawla backend handler added: api/flawla_handler.php | Rating validation + fixed "37" response |
| May 27 | Batoul trap manager added: api/batoul_trap_manager.php | Black-screen recovery, stickman sequence, No-button phase |
| May 27 | Batoul backend state handler added: api/batoul_handler.php | q1-q4 + anti-refresh trap logic |
| May 27 | Blueprint added: q1_no-loop.md | 20-trap roadmap for infinite No loop |
| May 27 | Backend scaffolding: config.php, session_init.php | DB connection + session auto-create |
| May 27 | Database initialization: init_dynamic_vip_db.sql | dynamic_vip_db + vip_sessions table |
| Jun 04 | Infrastructure rules integration: Mandatory_Skills + Forbidden extensions injected into opencode, container ID section codified at end of project_context.md | Permanent architectural governance layer active |
| Jun 04 | Batoul interactive interface: template scaffold, initBatoulRoute() controller, BATOUL_UI styles, Tlemcen trap wiring | Frontend q1-q4 state machine live |
| Jun 04 | Flawla audio & rating UI: template scaffold, initFlawlaRoute() audio pipeline, 37 rating trap, FLAWLA_UI styles | Audio + rating engine live |
| Jun 04 | Maizina confirmation loop & evasion gameplay: template scaffold, initMaizinaRoute() confirmation chain, escalating No-evasion trap, AI persona cursor escape | Evasion state machine live |
| Jun 04 | Transition freeze fix: grandTransitionToRoute() restructured — template injection + route init moved before 950ms timeout, progress sync parallelized, form elements hidden on phase=route | Defensive immediate init, no freeze |

---

## 🏛️ Centralized Code Container ID Map & Workflow Standards

### 1. Code Container Tags (<id=xxx>)
All code modules within the repository must be strictly enclosed inside unified structural containers to ensure sequential alignment and prevent feature scatter.
- **HTML/PHP Shell**: `` ... ``
- **CSS Styles**: `/* === <id=TAG_NAME> === */` ... `/* === </id=TAG_NAME> === */`
- **JavaScript/API**: `/* === <id=TAG_NAME> === */` ... `/* === </id=TAG_NAME> === */`

### 2. Automated Interactive Dialogue Archive (cli_chat/)
Every interaction causing structural modifications or code iterations must instantly output a comprehensive markdown log inside `cli_chat/` using compound context-driven extensions:
- **Naming Rule**: `<action-summary>.<domain>.md` (e.g., `sakura-physics-refactor.ui.md`)
- **Required Hierarchy**:
  1. Line 1: Strict Process metadata descriptor header.
  2. Section 1: `## 🧠 AGENT INTELLECT & THOUGHT PROCESS` (Chronological steps).
  3. Section 2: `## 💬 THE INTERACTIVE DIALOGUE TRANSCRIPT` (Full verbatim blockquotes).
  4. Section 3: `## 📊 LINE-BY-LINE REFACTORING LEDGER (DIFF MAP)` (Explicit `+`, `-`, `~` git signatures).
