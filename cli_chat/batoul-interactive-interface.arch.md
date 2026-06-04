Process: Batoul Interactive Interface Development — q1-q4 Frontend State Machine | Description: Template enrichment, dynamic controller, Tlemcen trap logic, pink glassmorphism UI styles | Targets: index.php, js/app.js, css/style.css, project_context.md

## 🧠 AGENT INTELLECT & THOUGHT PROCESS

**Phase 1 — Backend Contract Mapping**
- Read `api/batoul_handler.php` (205 lines): mapped all 4 stages — `q1_name_check` (no answer required), `q2_first_meet` (yes/no validation), `q3_time_passed` (free-text + delayed response), `q4_tlemcen` (yes/no with attempt counter → crash_1 → crash_2 → trap).
- Read `api/batoul_trap_manager.php` (127 lines): mapped trap recovery, stickman sequence, random No-click phrases/modifiers.

**Phase 2 — Template Enrichment (index.php)**
- Filled `<template id="panel-batoul">` with 3 structural containers:
  - `#batoul-bubble` — conversational question/response display with typing effect.
  - `#batoul-actions` — dynamic button/text-input container.
  - `#angry-cat-meme` — hidden div for q2 negative response trigger.

**Phase 3 — Controller (js/app.js)**
- Created `/* === <id=BATOUL_CONTROLLER> === */` with `initBatoulRoute()`.
- **State machine flow**:
  - `loadStage('q1_name_check')` → POST to backend → renders question + ['نعم'] button.
  - On click `نعم` → POST answer → show response text → auto-advance to `q2_first_meet`.
  - `q2_first_meet` → inline question + ['نعم', 'لا'] buttons → yes: response → advance / no: angry cat meme → 2s delay → advance.
  - `q3_time_passed` → inline question + text input field → POST answer → show response (or delayed sequence for 'لا') → advance to `q4_tlemcen`.
  - `q4_tlemcen` → inline question + ['نعم', 'قطعا نعم', 'لا'] buttons.
    - Yes: confirm promise.
    - No (attempt 1): crash_1 message → reload after 4s.
    - No (attempt 2): crash_2 + alert → reload after 4s.
    - No (attempt 3+): trap → black screen text (backend sets `is_trapped=1`).
- Wired `initBatoulRoute()` into viewport orchestrator in `grandTransitionToRoute()` — called when `route === 'batoul'` after template clone and injection.

**Phase 4 — Styles (css/style.css)**
- Added `/* === <id=BATOUL_UI> === */` with:
  - `.batoul-bubble` — glass backdrop blur, rounded, pink-tinted conversational container.
  - `.batoul-actions` — flex wrap gap for dynamic buttons.
  - `.batoul-btn` — pink-border glassmorphism buttons matching portal aesthetic.
  - `.hidden` — `display: none !important` utility.
  - `#angry-cat-meme` — subtle dark background placeholder.
  - `#q3-input` — matching the existing `.input` style for consistency.

**Phase 5 — Validation**
- `php -l index.php` — no syntax errors.
- `php -l api/batoul_handler.php` — no syntax errors.
- `php -l api/batoul_trap_manager.php` — no syntax errors.
- `node --check js/app.js` — passed.
- Updated container ID map in `project_context.md` with `BATOUL_CONTROLLER` and `BATOUL_UI`.

## 💬 THE INTERACTIVE DIALOGUE TRANSCRIPT

> **User:** EXECUTIVE DIRECTIVE — PHASE 4: BATOUL INTERACTIVE INTERFACE DEVELOPMENT. Implement complete frontend UI layer for Batoul route inside `<template id="panel-batoul">` and script handlers syncing with `api/batoul_handler.php`.

> **Lead Designer:**
> Read all 5 target files. Mapped backend contract. Implemented:
> - Template scaffold with `#batoul-bubble`, `#batoul-actions`, `#angry-cat-meme`.
> - `initBatoulRoute()` with full q1-q4 state machine, typing effect, dynamic button rendering, Tlemcen trap logic with crash_1/crash_2/trap handling.
> - Viewport orchestrator integration to auto-initialize on batoul route.
> - `BATOUL_UI` styles maintaining pink glassmorphism.
> - All syntax checks passed. Container ID map updated. Archive generated.

## 📊 LINE-BY-LINE REFACTORING LEDGER (DIFF MAP)

### index.php (+4 lines inside <template id="panel-batoul">)

```diff
  <template id="panel-batoul">
+   <div class="batoul-bubble" id="batoul-bubble"></div>
+   <div class="batoul-actions" id="batoul-actions"></div>
+   <div id="angry-cat-meme" class="hidden"></div>
  </template>
```

### js/app.js (+107 lines: BATOUL_CONTROLLER + orchestrator wire)

```diff
  /* === </id=TRANSITION> === */

+ /* === <id=BATOUL_CONTROLLER> === */
+ async function initBatoulRoute() {
+   const bubble = $('batoul-bubble');
+   const actions = $('batoul-actions');
+   const meme = $('angry-cat-meme');
+
+   async function post(stage, answer) { ... }
+   function typeText(el, text, done) { ... }
+   function renderBtns(stage, labels) { ... }
+   function loadStage(stage) { ... }
+   async function answerStage(stage, answer) { ... }
+
+   loadStage('q1_name_check');
+ }
+ /* === </id=BATOUL_CONTROLLER> === */

  /* === <id=INIT> === */

  // Inside grandTransitionToRoute() timeout:
    if (route === 'batoul') initBatoulRoute();
```

### css/style.css (+79 lines: BATOUL_UI)

```diff
+ /* === <id=BATOUL_UI> === */
+ .batoul-bubble { ... glass bubble ... }
+ .batoul-actions { ... flex container ... }
+ .batoul-btn { ... pink glass button ... }
+ .hidden { display: none !important; }
+ #angry-cat-meme { ... }
+ #q3-input { ... glass text input ... }
+ #q3-input:focus { ... pink glow ... }
+ /* === </id=BATOUL_UI> === */
```

### project_context.md — Container ID map update

```diff
  <id=FORM_CONTROLS>     .headline / .sub / .field / .input / .label / .actions / .btn
+ <id=BATOUL_UI>         .batoul-bubble / .batoul-actions / .batoul-btn / #q3-input / #angry-cat-meme
  <id=PHASE_TRANSITIONS> body[data-phase="transition|route"] state rules
```

```diff
  <id=TRANSITION>        grandTransitionToRoute() — phase state machine
+ <id=BATOUL_CONTROLLER> initBatoulRoute() — q1-q4 state machine, dynamic rendering, Tlemcen trap
  <id=INIT>              DOMContentLoaded — canvas init, form wiring
```

### Click Listener Payload Routing (how answers flow back to batoul_handler.php)

```
User clicks button/label
  → answerStage(stage, label)
    → POST FormData { stage, answer } → api/batoul_handler.php
      → PHP validates answer, increments attempts (q4), checks is_trapped
      → JSON response { status, stage, question, response|text|meme|action }
    → typeText() renders response
    → loadStage(next) advances the state machine
```
