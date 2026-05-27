<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dynamic VIP Portal</title>
    <meta name="color-scheme" content="dark" />
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <style>
      :root {
        --bg0: #ffd3e7;
        --bg1: #ffb7d9;
        --bg2: #f7a3cf;
        --ink: #231521;
        --glass: rgba(255, 255, 255, 0.35);
        --glass-2: rgba(255, 255, 255, 0.22);
        --stroke: rgba(120, 40, 90, 0.22);
        --shadow: 0 26px 90px rgba(40, 10, 30, 0.25);
        --hot: rgba(255, 74, 165, 0.85);
        --hot-2: rgba(160, 80, 255, 0.45);
        --radius: 22px;

        --ease-out: cubic-bezier(.2,.9,.2,1);
        --t-fast: 160ms;
        --t-med: 360ms;
        --t-slow: 900ms;
      }

      * { box-sizing: border-box; }
      html, body { height: 100%; }
      body {
        margin: 0;
        font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        color: var(--ink);
        background:
          radial-gradient(900px 520px at 65% 25%, rgba(255, 255, 255, 0.70), transparent 60%),
          radial-gradient(880px 520px at 20% 78%, rgba(255, 255, 255, 0.55), transparent 60%),
          linear-gradient(180deg, var(--bg0), var(--bg1) 40%, var(--bg2));
        overflow: hidden;
      }

      #blossoms-canvas {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        z-index: -10 !important;
        pointer-events: none !important;
        will-change: transform;
        transform: translateZ(0);
      }

      .scene {
        position: relative;
        z-index: 2;
        min-height: 100%;
        display: grid;
        place-items: center;
        padding: 18px;
      }

      .panel {
        position: relative;
        z-index: 10;
        width: min(640px, 100%);
        border-radius: var(--radius);
        border: 1px solid var(--stroke);
        background: linear-gradient(180deg, var(--glass), var(--glass-2));
        box-shadow: var(--shadow);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        padding: 22px;
        transform: translateZ(0);
        will-change: transform, opacity;
        transition:
          transform var(--t-slow) var(--ease-out),
          opacity var(--t-med) var(--ease-out),
          backdrop-filter var(--t-slow) var(--ease-out),
          -webkit-backdrop-filter var(--t-slow) var(--ease-out),
          border-radius var(--t-slow) var(--ease-out);
      }

      .glass-ui {
        position: relative;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.15) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        border-radius: 20px !important;
      }

      .panel::before {
        content: "";
        position: absolute;
        inset: -1px;
        border-radius: inherit;
        pointer-events: none;
        background:
          radial-gradient(400px 220px at 50% 10%, rgba(255, 74, 165, 0.25), transparent 60%),
          radial-gradient(400px 220px at 15% 85%, rgba(160, 80, 255, 0.18), transparent 60%);
        opacity: 0.85;
      }

      .panel-inner {
        position: relative;
        z-index: 2;
      }

      .headline {
        margin: 0;
        font-size: 18px;
        letter-spacing: 0.2px;
      }

      .sub {
        margin: 6px 0 0 0;
        font-size: 13px;
        opacity: 0.78;
        line-height: 1.55;
      }

      .field {
        margin-top: 16px;
        position: relative;
      }

      .input {
        width: 100%;
        appearance: none;
        border: 1px solid rgba(120, 40, 90, 0.26);
        background: rgba(255, 255, 255, 0.55);
        color: var(--ink);
        border-radius: 16px;
        padding: 18px 14px 14px;
        font-size: 16px;
        outline: none;
        transition: box-shadow var(--t-fast) var(--ease-out), transform var(--t-fast) var(--ease-out), border-color var(--t-fast) var(--ease-out);
        transform: translateZ(0);
      }

      .input:focus {
        border-color: rgba(255, 74, 165, 0.55);
        box-shadow:
          0 0 0 4px rgba(255, 74, 165, 0.14),
          0 18px 60px rgba(255, 74, 165, 0.12);
        transform: translateY(-1px);
      }

      .label {
        position: absolute;
        right: 14px;
        top: 14px;
        font-size: 13px;
        opacity: 0.75;
        pointer-events: none;
        transform-origin: right top;
        transition: transform var(--t-fast) var(--ease-out), opacity var(--t-fast) var(--ease-out);
      }

      .input:not(:placeholder-shown) + .label,
      .input:focus + .label {
        transform: translateY(-10px) scale(0.92);
        opacity: 0.92;
      }

      .actions {
        margin-top: 14px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
      }

      .btn {
        border: 1px solid rgba(120, 40, 90, 0.22);
        background: rgba(255, 255, 255, 0.52);
        color: var(--ink);
        border-radius: 14px;
        padding: 10px 12px;
        font-size: 14px;
        cursor: pointer;
        transition: transform var(--t-fast) var(--ease-out), box-shadow var(--t-fast) var(--ease-out);
        transform: translateZ(0);
      }

      .btn:active { transform: translateY(1px); }

      .avatar-wrap {
        position: absolute;
        inset: auto;
        right: 50%;
        top: 50%;
        transform: translate(56%, -54%);
        width: min(720px, 112vw);
        height: min(520px, 72vh);
        pointer-events: none;
        z-index: 0;
        opacity: 0.98;
        will-change: transform, opacity;
        transition: opacity var(--t-slow) var(--ease-out);
      }

      .avatar {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        transform: translateZ(0);
      }

      model-viewer {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 170vw;
        height: 170vh;
        z-index: 0;
        background: transparent !important;
        background-color: transparent !important;
        --poster-color: transparent !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        pointer-events: none;
        transform: translate(-50%, -50%) translateZ(0);
        will-change: transform;
      }

      .bubble {
        position: absolute;
        top: 110px;
        left: 54%;
        width: min(360px, 70vw);
        transform: translateX(-10px);
        background: rgba(255, 255, 255, 0.72);
        border: 1px solid rgba(120, 40, 90, 0.20);
        border-radius: 18px;
        padding: 12px 12px;
        box-shadow: 0 22px 70px rgba(40, 10, 30, 0.16);
        color: rgba(35, 21, 33, 0.96);
        z-index: 1100;
        opacity: 0;
        transform-origin: 0 30px;
        transform: translateX(-10px) scale(0.98);
        transition: opacity var(--t-med) var(--ease-out), transform var(--t-med) var(--ease-out);
        will-change: opacity, transform;
      }

      .bubble[data-open="1"] {
        opacity: 1;
        transform: translateX(-10px) scale(1);
      }

      .bubble::after {
        content: "";
        position: absolute;
        right: 22px;
        bottom: -10px;
        width: 16px;
        height: 16px;
        background: rgba(255, 255, 255, 0.72);
        border-right: 1px solid rgba(120, 40, 90, 0.20);
        border-bottom: 1px solid rgba(120, 40, 90, 0.20);
        transform: rotate(45deg);
      }

      .bubble .txt {
        font-size: 13px;
        line-height: 1.65;
        white-space: pre-wrap;
      }

      body[data-phase="transition"] .panel {
        width: 100vw;
        height: 100vh;
        border-radius: 0px;
        transform: translateZ(0) scale(1);
        backdrop-filter: blur(0px);
        -webkit-backdrop-filter: blur(0px);
      }

      body[data-phase="transition"] .avatar-wrap,
      body[data-phase="transition"] #blossoms-canvas {
        opacity: 0;
        transition: opacity var(--t-slow) var(--ease-out);
      }

      body[data-phase="route"] {
        background: #0b0f14;
      }

      body[data-phase="route"] .scene { opacity: 0; }

      @media (max-width: 520px) {
        .avatar-wrap { transform: translate(52%, -58%); opacity: 0.88; }
        .bubble { left: 50%; top: 88px; width: min(330px, 84vw); }
      }
    </style>
  </head>
  <body>
    <canvas id="blossoms-canvas" aria-hidden="true"></canvas>

    <div class="avatar-wrap" id="avatarWrap" aria-hidden="true">
      <div class="avatar">
        <model-viewer
          id="mv2b"
          src="assets/models/2b_model.glb"
          autoplay
          shadow-intensity="0"
          background-color="transparent"
          tone-mapping="neutral"
          camera-controls
          disable-zoom
          interaction-prompt="none"
          camera-orbit="0deg 80deg 1.0m"
          camera-target="0m 1.77m 4m"
          min-camera-orbit="-5deg 80deg 1.0m"
          max-camera-orbit="5deg 80deg 1.0m"
          data-state="idle"
          style="background: transparent !important; --poster-color: transparent !important; outline: none !important; border: none !important; box-shadow: none !important;"
        ></model-viewer>

        <div class="bubble" id="bubble" data-open="0">
          <div class="txt" id="bubbleTxt"></div>
        </div>
      </div>
    </div>

    <div class="scene" id="scene">
      <div class="panel glass-ui" id="panel">
        <div class="panel-inner">
          <h1 class="headline">بوابة الدخول</h1>
          <p class="sub">اكتبي الاسم كما هو... وأنا هنا.</p>

          <form id="nameForm" autocomplete="off" novalidate>
            <div class="field">
              <input id="nameInput" class="input" name="name" type="text" placeholder=" " inputmode="text" />
              <label class="label" for="nameInput">الاسم</label>
            </div>
            <div class="actions">
              <button class="btn" type="submit" id="submitBtn">دخول</button>
              <button class="btn" type="button" id="clearBtn">مسح</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script>
      const $ = (id) => document.getElementById(id);

      // //#explaining_the_function#
      // Speech bubble is the only notification surface
      function bubbleSay(text) {
        $('bubbleTxt').textContent = String(text || '');
        $('bubble').dataset.open = '1';
        window.clearTimeout(bubbleSay._t);
        bubbleSay._t = window.setTimeout(() => {
          $('bubble').dataset.open = '0';
        }, 5200);
      }

      // //#explaining_the_function#
      // Optimized blossoms canvas: pre-cached sprite drawImage + adaptive particle budget
      function createBlossomsCanvas() {
        const canvas = $('blossoms-canvas');
        const ctx = canvas.getContext('2d', { alpha: true, desynchronized: true });
        let w = 0, h = 0, dpr = 1;
        let petals = [];
        let raf = 0;
        let last = 0;
        let lastDraw = 0;
        let budgetCount = 0;
        let drawCostAvg = 0;
        let paused = false;

        function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

        function resize() {
          dpr = clamp(window.devicePixelRatio || 1, 1, 2);
          w = Math.floor(window.innerWidth);
          h = Math.floor(window.innerHeight);
          canvas.width = Math.floor(w * dpr);
          canvas.height = Math.floor(h * dpr);
          canvas.style.width = w + 'px';
          canvas.style.height = h + 'px';
          ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

          const target = clamp(Math.floor((w * h) / 52000), 16, 30);
          budgetCount = target;

          petals = new Array(budgetCount).fill(0).map(() => ({
            x: Math.random() * w,
            y: Math.random() * h,
            vy: 18 + Math.random() * 34,
            vx: -10 + Math.random() * 20,
            s: 0.55 + Math.random() * 0.65,
            rot: Math.random() * Math.PI * 2,
            vr: (-0.9 + Math.random() * 1.8),
            a: 0.55 + Math.random() * 0.35,
          }));
        }

        function adjustBudget(drawMs) {
          drawCostAvg = (drawCostAvg * 0.92) + (drawMs * 0.08);
          if (drawCostAvg > 1.2 && budgetCount > 14) {
            budgetCount = Math.max(14, budgetCount - 2);
            petals.length = budgetCount;
          } else if (drawCostAvg < 0.7 && budgetCount < 52) {
            budgetCount = Math.min(30, budgetCount + 1);
            while (petals.length < budgetCount) {
              petals.push({
                x: Math.random() * w,
                y: -30 - Math.random() * 120,
                vy: 18 + Math.random() * 34,
                vx: -10 + Math.random() * 20,
                s: 0.55 + Math.random() * 0.65,
                rot: Math.random() * Math.PI * 2,
                vr: (-0.9 + Math.random() * 1.8),
                a: 0.55 + Math.random() * 0.35,
              });
            }
          }
        }

        function draw(dt) {
          const t0 = performance.now();
          ctx.clearRect(0, 0, w, h);
          ctx.font = '24px serif';
          for (let i = 0; i < petals.length; i++) {
            const p = petals[i];
            p.y += (p.vy * dt);
            p.x += (p.vx * dt);
            p.rot += p.vr * dt;

            if (p.y > h + 40) { p.y = -40; p.x = Math.random() * w; }
            if (p.x < -60) p.x = w + 60;
            if (p.x > w + 60) p.x = -60;

            ctx.globalAlpha = p.a;
            ctx.fillText('🌸', p.x, p.y);
          }

          adjustBudget(performance.now() - t0);
        }

        function loop(ts) {
          raf = requestAnimationFrame(loop);

          if (paused || document.hidden) {
            return;
          }

          if (!last) last = ts;
          const dt = Math.min(0.05, (ts - last) / 1000);
          last = ts;

          // Frame skipping: prefer 60fps when cheap, drop to ~30fps under load.
          const targetMs = drawCostAvg > 1.1 ? 33 : 16;
          if (ts - lastDraw < targetMs) {
            return;
          }
          lastDraw = ts;

          draw(dt);
        }

        window.addEventListener('resize', () => resize(), { passive: true });
        resize();
        raf = requestAnimationFrame(loop);

        return {
          stop() { if (raf) cancelAnimationFrame(raf); raf = 0; },
          pause() { paused = true; },
          resume() { paused = false; },
        };
      }

      function handleRoute(route) {
        bubbleSay('...');
      }

      async function checkName(name) {
        const body = new FormData();
        body.set('name', name);

        const res = await fetch('api/check_name.php', {
          method: 'POST',
          body,
          credentials: 'same-origin'
        });

        let data = null;
        try { data = await res.json(); } catch (_) {}

        if (!res.ok) {
          const msg = (data && (data.message || data.code)) ? `${data.message || ''}`.trim() : 'Request failed.';
          throw new Error(msg || 'Request failed.');
        }

        return data;
      }

      // //#explaining_the_function#
      // Grand transition: expand glass panel fullscreen and fade scene layers
      function grandTransitionToRoute(route) {
        document.body.dataset.phase = 'transition';
        bubbleSay('...');

        window.setTimeout(() => {
          document.body.dataset.phase = 'route';
          handleRoute(route);
        }, 950);
      }

      document.addEventListener('DOMContentLoaded', () => {
        const blossoms = createBlossomsCanvas();

        document.addEventListener('visibilitychange', () => {
          if (document.hidden) blossoms.pause();
          else blossoms.resume();
        }, { passive: true });

        $('nameInput').addEventListener('focus', () => blossoms.pause(), { passive: true });
        $('nameInput').addEventListener('blur', () => blossoms.resume(), { passive: true });

      $('clearBtn').addEventListener('click', () => {
        $('nameInput').value = '';
        $('nameInput').focus();
      });

      $('nameForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = ($('nameInput').value || '').trim();
        if (!name) {
          bubbleSay('اكتبي الاسم أولا.');
          return;
        }

        $('submitBtn').disabled = true;
        try {
          const data = await checkName(name);
          const route = data && data.route;
          if (!route) {
            bubbleSay('No route returned.');
            return;
          }
          blossoms.stop();
          grandTransitionToRoute(route);
        } catch (err) {
          bubbleSay(String(err && err.message ? err.message : err));
        } finally {
          $('submitBtn').disabled = false;
        }
      });
      });
    </script>
  </body>
</html>
