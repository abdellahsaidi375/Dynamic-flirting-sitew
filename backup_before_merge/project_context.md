\# Project Context: Dynamic flirting sitew



\## Overview

Building a dynamic website specifically for VIP users, combining mystery, comedy and memes with advanced visual interactivity. The project is divided into two phases: first, focusing on the backend (session and state management and data storage), followed by frontend development (glass design and animation effects).



\---



\## Backend Architecture

\- \*\*Technologies:\*\* PHP (XAMPP Local Server) + MySQL Database.



\- \*\*State Management:\*\* Tracking user progress across sessions/local storage and the database to prevent manipulation via page refresh.



\---



\## Breakdown of Paths and Scenarios



\### 1. Entry Portal (Homepage)

\- A pink background with a glass-like square (glassmorphism) in the center containing a name input field.



\- A reserved space (placeholder) for a 2B 3D model character will be merged later using Three.js.



\- \*\*Condition:\*\* The entered name must be one of the four options. If the name "Batoul" is exhausted, it cannot be used again until the other options are exhausted.



\### 2. "Batoul's" Path (Stubbornness Scenario and Hanging System)

\- \*\*Question 1 (Name):\*\* A b-magic welcome message and a "Yes" button only.



\- \*\*Question 2 (First Encounter):\*\* - Yes -> Message: "I still laugh about that day."



\- No -> Angry cat meme with the text: "We're chasing you."



\- \*\*Question 3 (Time):\*\* Any answer -> "That's right." No -> "Wow!!!!! (Even I forgot it ToT)" which then changes after a few seconds to: "I don't keep track of time when I'm happy, ;)". - \*\*Question 4 (Tlemcen Trap and the Hell of the No Button):\*\*



\- Attempt 1: Pressing "No" -> The system crashes (fake crash). A refresh is required to replay the questions.



\- Attempt 2: Pressing "No" -> It displays "Damn it" and crashes again with the warning "Try what you did and you'll be fine."



\- Attempt 3: Pressing "No" -> The screen goes black, the "No" button disappears with a motion graphic, and the status is programmatically locked `is\_trapped = true`.



\- \*\*The Stuck System:\*\* If you exit and return, you remain stuck on the black screen with the question "Do you want to retrieve the No button?"



\- Pressing "Yes" -> "Know what to do now" -> The No button appears -> The screen gradually goes black.



\- \*\*Stickman Animation:\*\* Door opening scene: A camera zooms in on a sad Stickman boy in the corner of the room. He then gets up, kicks the camera, and closes the door. This is followed by an eye blink animation until the black disappears, and then we return to the final question.



\- \*\*Random No Button Phase:\*\* Repeatedly pressing the No button triggers custom messages ("Don't blame me, my sun is far away," "I wish you'd work this summer..."). With each press, the button refreshes and its behavior changes (it disappears, becomes unpressable, explodes, transforms into a swimming stickman, etc.).



\### 3. Sunshine Path (Sunrise and Poetic Message)

\- Black screen -> An animation of a sunrise emerging from behind mountains in a cheerful color.



\- An old piece of paper (between brown and pink) appears with a red wax seal containing a poem.



\- The message is folded naturally and floating. When the mouse hovers over it, it gently wobbles with a glow effect. Pressing the seal opens the message, and the text is embossed with a glow effect before settling into black (as if written with light). - Undo option available when shaking the phone (Shake Event/DeviceMotion).



\### 4. "Flawla" Track (Audio Evaluation)

\- A custom voice plays, followed by a song.



\- The question "Do you think you're pretty?" is followed by a beauty rating out of 10. Regardless of whether the entered number is below 10, the consistent response is: "I'm giving you a 37 as an objective rating... Have you seen yourself in the mirror? Go away, go away, said \[entered number]." The return button becomes available when the song ends.



\### 5. "Mazina" Track (Escape Game)

\- A series of affirmation questions.



\- The question "Would you be my Mazina?": The "No" button avoids the mouse. If pressed accidentally: the first two times only the background changes, and on the third time, the text "Don't you hate it?" appears, and the "No" button changes position three times randomly before returning to its original position. After that, whenever the mouse approaches "No," it avoids it, leaving no option but to press "Yes."



\---



\## VIP Gateway and Final Interaction

\- After completing the four paths, the glowing gold (VIP) button opens.



\- Pressing it activates audio recording (MediaRecorder API).



\- The audio is sent to the backend and appears in the admin dashboard (you) for approval or rejection. Upon approval, the next secret page opens.



\---



\## Update and Progress Log (Continuously updated by the CLI)

\- The project structure and scenarios have been defined, and preparations are underway to build the backend environment and database schema.

\- Database initialization script added: `init_dynamic_vip_db.sql` (creates `dynamic_vip_db` and `vip_sessions` for session_token, path flags, trap lock, attempts, and VIP status).
\- Backend scaffolding started: `config.php` (DB/session config) and `session_init.php` (session start + auto-create `vip_sessions` row).
\- Batoul backend state handler added: `api/batoul_handler.php` (q1-q4 logic + anti-refresh trap with `batoul_attempts` and `is_trapped`).
\- Batoul trap manager added: `api/batoul_trap_manager.php` (black-screen trap recovery, stickman release sequence, and randomized No-button phase via session counter).
\- Blueprint added: `q1_no-loop.md` (architecture + 20-trap roadmap for the infinite "No" button loop).
\- Flawla backend handler added: `api/flawla_handler.php` (rating validation + fixed "37" response + audio sequencing contract).
\- Maizina backend handler added: `api/maizina_handler.php` (q1-q3 chain + No-click escalation: themes, game overlay, then infinite AI persona with evasion modifiers).
\- Sunshine backend handler added: `api/sunshine_handler.php` (multi-phase JSON contract: mountain sunrise, 3D wax-sealed envelope, light-burning quote, shake-back + desktop undo shortcuts).
\- VIP audio upload endpoint added: `api/upload_vip_audio.php` + storage `uploads/audio/` (accepts MediaRecorder blob when `vip_status` is pending/approved; validates size/MIME; stores safely).
\- Admin dashboard added: `admin/dashboard.php` (session monitoring + audio preview) and `admin/change_status.php` (approve/lock vip_status JSON endpoint).
\- Frontend entry portal upgraded: `index.php` (model-viewer GLB `2b_model.glb` with mouse-linked camera orbit + state-driven animation hook; blossoms refactored to cached sprite `drawImage` with adaptive particle budget; speech bubble remains the only messaging surface).
\- Zero-waste safe purge: removed non-functional comments/filler in `index.php` and `config.php`; added `cleanup.md` audit log.
\- Modified files tree (this pass):
\- `index.php`
\- `config.php`
\- `cleanup.md`
\- Status: Ready for Front-End Production (backend stable; frontend entry portal operational and perf-tuned).

