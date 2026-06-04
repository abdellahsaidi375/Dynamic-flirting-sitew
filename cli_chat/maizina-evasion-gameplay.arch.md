Process: Maizina Confirmation Loop & Escalating Evasion Gameplay — Frontend State Machine | Description: Template scaffold, confirmation chain, No-evasion escalation with AI persona cursor escape | Targets: index.php, js/app.js, css/style.css, project_context.md

## 🧠 AGENT INTELLECT & THOUGHT PROCESS

**Phase 1 — Backend Contract Mapping**
- Read `api/maizina_handler.php` (183 lines): 3-step flow —
  - `q1_confirm`: returns static confirmation text + answer.
  - `q2_sure`: returns second confirmation text + answer.
  - `q3_game`: processes yes/no. No path: increments session counter and escalates through 5+ stages (message → theme change → overlay → AI persona with cursor evasion).

**Phase 2 — Template Enrichment (index.php)**
- Filled `<template id="panel-maizina">` with:
  - `#maizina-bubble` — glass dialog container.
  - `#maizina-actions` — dynamic deck with `position: relative` for absolute evasion positioning.

**Phase 3 — Controller (js/app.js)**
- Created `/* === <id=MAIZINA_CONTROLLER> === */` with `initMaizinaRoute()`.
- **Confirmation Chain (Stage 1-2)**:
  - "صحيح لكن متأكدة؟" → POST q1_confirm → "يعني متأكدة ميةمية؟؟؟" → POST q2_sure → game.
- **Core Invitation (Stage 3)**:
  - Shows "وود يو بي ماي زينة؟" with `#maizina-yes-btn` (نعم) and `#maizina-no-btn` (لا).
  - Yes path: renders `.maizina-accepted` placeholder for future expansion.
  - No path: POST q3_game → handles escalation levels:
    1. click 1: message "لازم فرصة ثانية بسيف عليه" → re-show game.
    2. click 2-3: theme-based background gradient alteration → re-show game.
    3. click 4: overlay text → re-show game.
    4. click 5+: AI persona bubble text + `enableEvasion()` — No button escapes cursor on mouseover for `shift_times` iterations, then returns to origin.
- **Evasion Engine (`enableEvasion`)**:
  - Attaches `mouseover` listener to `#maizina-no-btn`.
  - Each mouseover shifts button to random absolute position within `.maizina-actions`.
  - After `shift_times` shifts, restores default positioning.
- Wired orchestrator: `if (route === 'maizina') initMaizinaRoute()`.

**Phase 4 — Styles (css/style.css)**
- Added `/* === <id=MAIZINA_UI> === */` with:
  - `.maizina-bubble` — matching glass aesthetic.
  - `.maizina-actions` — `position: relative; min-height: 48px` for evasion positioning.
  - `.maizina-btn` — pink-glass button.
  - `#maizina-no-btn` — smooth `left/top` transition for evasion sliding.
  - `.maizina-accepted` — full-width acceptance confirmation.

**Phase 5 — Validation**
- `php -l index.php` — no syntax errors.
- `php -l api/maizina_handler.php` — no syntax errors.
- `node --check js/app.js` — pass.
- Container ID map updated with `MAIZINA_CONTROLLER` and `MAIZINA_UI`.

## 💬 THE INTERACTIVE DIALOGUE TRANSCRIPT

> **User:** EXECUTIVE DIRECTIVE — PHASE 6: MAIZINA CONFIRMATION LOOP & ESCALATING EVASION GAMEPLAY. Implement template, evasion engine, persona logic.

> **Lead Designer:**
> - Read maizina_handler.php — 3-step flow with 5-level No-escalation.
> - Injected bubble + actions into `<template id="panel-maizina">`.
> - Built `initMaizinaRoute()` with confirmation chain (q1→q2→q3), Yes placeholder, No escalation handler, and cursor evasion engine.
> - Added themed background alterations for clicks 2-3, overlay for click 4, and full AI persona evasion for click 5+.
> - Wired orchestrator in `grandTransitionToRoute()`.
> - Added `MAIZINA_UI` styles with evasion-ready `#maizina-no-btn` transitions.
> - All syntax checks passed. Container ID map and progress log updated.

## 📊 LINE-BY-LINE REFACTORING LEDGER (DIFF MAP)

### index.php (+3 lines inside <template id="panel-maizina">)

```diff
  <template id="panel-maizina">
+   <div class="maizina-bubble" id="maizina-bubble"></div>
+   <div class="maizina-actions" id="maizina-actions"></div>
  </template>
```

### js/app.js (+112 lines: MAIZINA_CONTROLLER + orchestrator wire)

```diff
  /* === </id=FLAWLA_CONTROLLER> === */

+ /* === <id=MAIZINA_CONTROLLER> === */
+ async function initMaizinaRoute() {
+   const bubble = $('maizina-bubble');
+   const actions = $('maizina-actions');
+
+   function typeText(el, text, done) { ... }
+   function createBtn(id, label, handler) { ... }
+   async function post(stepId, answer) { ... }
+
+   function showGame() { ... render Yes/No buttons ... }
+   function handleMaizinaAcceptance() { ... placeholder ... }
+   function enableEvasion(shiftTimes) { ... mouseover shift logic ... }
+   function handleMaizinaRejection() { ... POST + escalation dispatch ... }
+
+   // Stage 1: q1_confirm → q2_sure → showGame
+   typeText(bubble, 'صحيح لكن متأكدة؟');
+   actions.appendChild(createBtn('', 'نعم متأكدة', () => {
+     post('q1_confirm', 'نعم').then(() => {
+       typeText(bubble, 'يعني متأكدة ميةمية؟؟؟');
+       actions.innerHTML = '';
+       actions.appendChild(createBtn('', 'هيه متأكدة ميةمية', () => {
+         post('q2_sure', 'نعم').then(showGame);
+       }));
+     });
+   }));
+ }
+ /* === </id=MAIZINA_CONTROLLER> === */

  /* === <id=INIT> === */

  // Inside grandTransitionToRoute() timeout:
    if (route === 'flawla') initFlawlaRoute();
+   if (route === 'maizina') initMaizinaRoute();
```

### css/style.css (+55 lines: MAIZINA_UI)

```diff
+ /* === <id=MAIZINA_UI> === */
+ .maizina-bubble { ... glass bubble ... }
+ .maizina-actions { ... relative container for evasion positioning ... }
+ .maizina-btn { ... pink glass button ... }
+ #maizina-no-btn { ... smooth left/top transition ... }
+ .maizina-accepted { ... full-width acceptance display ... }
+ /* === </id=MAIZINA_UI> === */
```

### project_context.md — Container ID map + progress log

```diff
  <id=FLAWLA_UI>         .flawla-bubble / ...
+ <id=MAIZINA_UI>        .maizina-bubble / .maizina-actions / .maizina-btn / #maizina-no-btn / .maizina-accepted
  <id=PHASE_TRANSITIONS> body[data-phase="transition|route"] state rules
```

```diff
  <id=FLAWLA_CONTROLLER> initFlawlaRoute() — audio + rating
+ <id=MAIZINA_CONTROLLER> initMaizinaRoute() — confirmation chain, evasion state machine, AI persona cursor escape
  <id=INIT>              DOMContentLoaded — canvas init
```

### No-Escalation State Machine

```
click 1:  POST → message "لازم فرصة ثانية بسيف عليه" → re-show game
click 2:  POST → theme change (dark purple gradient) → re-show game
click 3:  POST → theme change (deeper purple gradient) → re-show game
click 4:  POST → overlay lines → re-show game
click 5+: POST → AI persona bubble + enableEvasion(shift_times=3)
           └── No button mouseover → random reposition (×3) → return to origin
```
