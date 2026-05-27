# Batoul: Infinite "No" Button Trap Loop Blueprint

<!-- //#explaining_the_function# -->
<!-- Planning doc: defines the seamless loop architecture + trap roadmap + text mapping -->

## Seamless Loop Logic (No Page Refresh)

<!-- //#explaining_the_function# -->
<!-- Goal: "No" never reloads the page; it advances a state machine -->

1. User clicks the restored "لا" button.
1. Frontend calls `POST /api/batoul_trap_manager.php` with `action_type=random_no_click`.
1. Backend increments `$_SESSION['batoul_no_clicks']` and returns JSON:
   - `modifier`: a trap identifier (example: `hide_button`).
   - `text`: the phrase for this click.
   - `count`: click index.
1. Frontend starts a short fade-to-black sequence (CSS overlay or Canvas fade).
1. While faded out:
   - Reset the DOM state for the "No" button container (remove previous trap effects, event listeners, transforms, extra clones).
   - Apply the next trap behavior based on `modifier` (and optionally `count`).
1. Fade back in.
1. "No" is visible/interactive again but with the next trap behavior.

Notes:
- The loop is infinite by design; it must feel continuous.
- The backend remains the authoritative counter for the current session via `$_SESSION['batoul_no_clicks']` (no page refresh needed).

## Backend Contract (Current)

<!-- //#explaining_the_function# -->
<!-- Endpoint contract we already implemented -->

`POST /api/batoul_trap_manager.php`

- `action_type=random_no_click`
  - returns: `{ status, action_type, count, text, modifier }`
- `action_type=request_recovery`
  - returns: `{ message, action: reveal_unstable_no_button }` when `is_trapped=1`
- `action_type=trigger_stickman`
  - returns: `{ action: stickman_sequence, sequence: [...], released: 1 }` and flips `is_trapped=0`

## Text Rotator Mapping

<!-- //#explaining_the_function# -->
<!-- Mapping ensures our two approved phrases are preserved exactly -->

The backend rotates (loop) these two phrases by click index:

1. Phrase A:
`الا لا تلوموني وشمسي بعيد`

1. Phrase B:
`عبالي تخدمي هاد الصيف مام أنا، بصح لازم نفوت عليك، وخودي راحتك مع زر 'لا'`

Mapping rule (current):
- On `count = 1, 3, 5, ...` return Phrase A
- On `count = 2, 4, 6, ...` return Phrase B

If we later want a larger pool of phrases, we extend the array server-side without changing the architecture.

## 20 Custom Traps Roadmap

<!-- //#explaining_the_function# -->
<!-- Each trap is a frontend "modifier" with deterministic behavior -->

### Trap 1: `hide_button`
- Button vanishes completely.
- Frontend: remove/hide node, show only the returned phrase.

### Trap 2: `disable_button`
- Button becomes a flat, unclickable image.
- Frontend: render a disabled lookalike (no pointer events) for 2-3 seconds, then restore.

### Trap 3: `explode_button`
- Button explodes into custom canvas particles.
- Frontend: capture button position, spawn particles on a canvas layer, then respawn the button elsewhere.

### Trap 4: `stickman_swimming`
- Button transforms into a stickman wearing sunglasses who walks away to swim in the sea.
- Frontend: play a short sprite/Canvas animation; button returns after animation ends.

### Trap 5: `shrink_to_dot`
- Button rapidly shrinks until it becomes a dot; clicking the dot is still possible but hard.

### Trap 6: `cursor_dodge`
- Button runs away from the mouse cursor (repel effect) and never lets you hover it easily.

### Trap 7: `split_into_twins`
- Button splits into two identical "لا" buttons; one is real, the other is a decoy that teleports when clicked.

### Trap 8: `hover_text_flip`
- On hover, the button text flips to "نعم" then flips back when mouse leaves.

### Trap 9: `moving_target`
- Button moves in a smooth circular path for 3 seconds (like a target in a mini-game).

### Trap 10: `fake_click`
- Button plays a click sound and ripple effect but ignores the click; the real click target appears shifted by a few pixels.

### Trap 11: `gravity_drop`
- Button “falls” with gravity to the bottom of the glass panel and bounces.

### Trap 12: `ice_slide`
- Button becomes slippery: every click causes it to slide to a new random spot.

### Trap 13: `captcha_troll`
- Button is replaced by a 1-question “captcha” (very silly) and the answer always “passes” but delays the button.

### Trap 14: `mirror_reverse`
- Button is mirrored horizontally and its click area is inverted (click right side to trigger left).

### Trap 15: `pixelate`
- Button becomes heavily pixelated and unreadable for a moment, then clears.

### Trap 16: `trail_clones`
- Button leaves a trail of ghost clones; only the newest one is clickable.

### Trap 17: `maze_mode`
- A tiny maze appears; the button is at the end; the cursor must travel without touching walls.

### Trap 18: `squeeze_gate`
- The "لا" button is behind a sliding “gate” that opens and closes; click timing mini-game.

### Trap 19: `sound_meter`
- Button requires holding click for 1 second while a sound meter fills; releasing early resets.

### Trap 20: `swap_yes_no_positions`
- The UI swaps positions of "نعم" and "لا" for a single interaction, then swaps back.

## Future Implementation Placeholders

<!-- //#explaining_the_function# -->
<!-- Define hooks so we can implement without changing state machine -->

### Frontend JS

- File placeholder: `assets/js/batoul_no_loop.js` (or the project’s chosen structure)
- Responsibilities:
  - `postRandomNoClick()` calls `api/batoul_trap_manager.php`.
  - `fadeOutIn(cb)` handles fade-to-black and state reset.
  - `applyTrapModifier(modifier, count)` applies the trap behavior.
  - `setPhrase(text)` renders the returned phrase.

### Backend PHP

- Existing endpoint: `api/batoul_trap_manager.php`
  - Extendable: add more `modifier` values and phrase arrays.
- Existing state: `$_SESSION['batoul_no_clicks']`
  - Remains per-session and infinite.

### State Machine Invariant

- The frontend never decides “progress” on its own; it requests the next state from backend.
- The backend returns only a small, stable contract: `{ count, modifier, text }`.
- We can add new traps by:
  1. Adding a new `modifier` identifier.
  2. Implementing the modifier in `applyTrapModifier`.
