      /* === <id=DOM_HELPER> === */
      const $ = (id) => document.getElementById(id);
      /* === </id=DOM_HELPER> === */

      /* === <id=SAKURA_SYSTEM> === */
       // //#explaining_the_function#
       // Optimized blossoms canvas: pre-cached sprite drawImage + adaptive particle budget + cursor repulsion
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
         let mouseX = 0, mouseY = 0;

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

           const target = clamp(Math.floor((w * h) / 18000), 28, 120);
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
           if (drawCostAvg > 1.2 && budgetCount > 24) {
             budgetCount = Math.max(24, budgetCount - 2);
             petals.length = budgetCount;
            } else if (drawCostAvg < 0.7 && budgetCount < 120) {
              budgetCount = Math.min(120, budgetCount + 1);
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
           const repelRadius = 90;
           const repelStrength = 8;

           for (let i = 0; i < petals.length; i++) {
             const p = petals[i];
             p.y += (p.vy * dt);
             p.x += (p.vx * dt);
             p.rot += p.vr * dt;

             // Cursor repulsion physics: inverse-proportional displacement force
             const dx = p.x - mouseX;
             const dy = p.y - mouseY;
             const dist = Math.hypot(dx, dy);
             if (dist < repelRadius && dist > 0) {
               const force = (repelRadius - dist) / repelRadius * repelStrength;
               const angle = Math.atan2(dy, dx);
               p.vx += Math.cos(angle) * force;
               p.vy += Math.sin(angle) * force * 0.7;
             }

             if (p.y > h + 40) { p.y = -40; p.x = Math.random() * w; }
             if (p.x < -60) p.x = w + 60;
             if (p.x > w + 60) p.x = -60;

             ctx.globalAlpha = p.a;
             ctx.fillText('\u{1F338}', p.x, p.y);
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
         window.addEventListener('mousemove', (e) => {
           mouseX = e.clientX;
           mouseY = e.clientY;
         }, { passive: true });
         resize();
         raf = requestAnimationFrame(loop);

         return {
           stop() { if (raf) cancelAnimationFrame(raf); raf = 0; },
           pause() { paused = true; },
           resume() { paused = false; },
         };
       }

      /* === </id=SAKURA_SYSTEM> === */

      /* === <id=NAME_ROUTING> === */
       async function checkName(name) {
        const body = new FormData();
        body.set('name', name);

        const res = await fetch('api/check_name.php', {
          method: 'POST',
          body,
          credentials: 'same-origin'
        });

        let data = null;
        try { data = await res.json(); } catch (err) { console.warn('checkName JSON parse failed:', err); }

        if (!res.ok) {
          const msg = (data && (data.message || data.code)) ? `${data.message || ''}`.trim() : 'Request failed.';
          throw new Error(msg || 'Request failed.');
        }

        return data;
      }
      /* === </id=NAME_ROUTING> === */

      /* === <id=TRANSITION> === */
       // //#explaining_the_function#
       // Grand transition: expand glass panel fullscreen, inject route UI instantly, persist progress
       async function grandTransitionToRoute(route) {
         document.body.dataset.phase = 'transition';

         const tpl = document.getElementById('panel-' + route);
         if (tpl) {
           const viewport = $('route-viewport');
           if (viewport) {
             viewport.innerHTML = '';
             viewport.appendChild(document.importNode(tpl.content, true));

             if (route === 'batoul') initBatoulRoute();
             if (route === 'flawla') initFlawlaRoute();
             if (route === 'maizina') initMaizinaRoute();
           }
         }

         try {
           const body = new FormData();
           body.set('route', route);
           await fetch('api/update_progress.php', {
             method: 'POST',
             body,
             credentials: 'same-origin'
           });
         } catch (err) {
           console.warn('Progress sync failed:', err);
         }

         window.setTimeout(() => {
           document.body.dataset.phase = 'route';
         }, 950);
       }
       /* === </id=TRANSITION> === */

      /* === <id=BATOUL_CONTROLLER> === */
       async function initBatoulRoute() {
        const bubble = $('batoul-bubble');
        const actions = $('batoul-actions');
        const meme = $('angry-cat-meme');

        async function post(stage, answer) {
          const f = new FormData();
          f.set('stage', stage);
          if (answer != null) f.set('answer', answer);
          const r = await fetch('api/batoul_handler.php', { method: 'POST', body: f, credentials: 'same-origin' });
          return r.json();
        }

        function typeText(el, text, done) {
          el.textContent = '';
          let i = 0;
          const t = setInterval(() => {
            el.textContent += text[i++];
            if (i >= text.length) { clearInterval(t); if (done) done(); }
          }, 30);
        }

        function renderBtns(stage, labels) {
          actions.innerHTML = '';
          labels.forEach(l => {
            const b = document.createElement('button');
            b.className = 'batoul-btn';
            b.textContent = l;
            b.addEventListener('click', () => answerStage(stage, l));
            actions.appendChild(b);
          });
        }

        function loadStage(stage) {
          if (stage === 'q1_name_check') {
            post('q1_name_check').then(data => {
              typeText(bubble, data.question);
              renderBtns(stage, data.buttons);
            });
            return;
          }

          if (stage === 'q3_time_passed') {
            typeText(bubble, 'كم مر من الوقت؟');
            actions.innerHTML = '<input id="q3-input" class="input" placeholder="..."><button class="batoul-btn" id="q3-submit">إرسال</button>';
            document.getElementById('q3-submit').addEventListener('click', () => {
              const val = document.getElementById('q3-input').value.trim();
              if (val) answerStage(stage, val);
            });
            return;
          }

          const meta = {
            q2_first_meet: { question: 'هل تذكرين اول يوم التقينا؟', buttons: ['نعم', 'لا'] },
            q4_tlemcen: { question: 'تجي تلمسان؟', buttons: ['نعم', 'قطعا نعم', 'لا'] }
          };

          const m = meta[stage];
          if (m) {
            typeText(bubble, m.question);
            if (m.buttons) renderBtns(stage, m.buttons);
          }
        }

        async function answerStage(stage, answer) {
          actions.innerHTML = '';
          const data = await post(stage, answer);

          if (data.status === 'trap') {
            typeText(bubble, data.text);
            return;
          }

          if (data.response) {
            typeText(bubble, data.response, () => {
              if (stage === 'q1_name_check') loadStage('q2_first_meet');
              else if (stage === 'q2_first_meet') loadStage('q3_time_passed');
            });
            return;
          }

          if (data.meme) {
            meme.classList.remove('hidden');
            typeText(bubble, data.text, () => {
              setTimeout(() => {
                meme.classList.add('hidden');
                loadStage('q3_time_passed');
              }, 2000);
            });
            return;
          }

          if (data.text) {
            typeText(bubble, data.text, () => {
              if (data.delayed) {
                setTimeout(() => { bubble.textContent = data.delayed.text; }, data.delayed.ms);
              }
              if (stage === 'q3_time_passed') {
                const delay = data.delayed ? data.delayed.ms + 1200 : 1200;
                setTimeout(() => loadStage('q4_tlemcen'), delay);
              }
            });
            return;
          }

          if (data.action === 'crash_1' || data.action === 'crash_2') {
            typeText(bubble, data.text, () => {
              if (data.alert) setTimeout(() => typeText(bubble, data.alert), 1500);
              setTimeout(() => location.reload(), 4000);
            });
            return;
          }

          if (data.action) {
            typeText(bubble, data.text || '');
          }
        }

        loadStage('q1_name_check');
      }
      /* === </id=BATOUL_CONTROLLER> === */

      /* === <id=FLAWLA_CONTROLLER> === */
       async function initFlawlaRoute() {
        const bubble = $('flawla-bubble');
        const actions = $('flawla-actions');
        const voice = $('flawla-voice');
        const music = $('flawla-bg-music');
        let musicStarted = false;
        let ratingDone = false;

        voice.play();
        voice.onended = () => {
          music.play();
          musicStarted = true;
          tryReturn();
        };

        function typeText(el, text, done) {
          el.textContent = '';
          let i = 0;
          const t = setInterval(() => {
            el.textContent += text[i++];
            if (i >= text.length) { clearInterval(t); if (done) done(); }
          }, 30);
        }

        function tryReturn() {
          if (!musicStarted || !ratingDone) return;
          actions.innerHTML = '';
          const btn = document.createElement('button');
          btn.className = 'flawla-btn glow';
          btn.textContent = 'العودة للصفحة الأولى';
          btn.addEventListener('click', () => location.reload());
          actions.appendChild(btn);
        }

        typeText(bubble, 'عبالك نتي شابة؟');
        actions.innerHTML = '';
        ['Yes', 'No'].forEach(l => {
          const b = document.createElement('button');
          b.className = 'flawla-btn';
          b.textContent = l;
          b.addEventListener('click', showRatingInput);
          actions.appendChild(b);
        });

        function showRatingInput() {
          typeText(bubble, 'برايك شعال نقيملك جمالك من عشرة');
          actions.innerHTML = '<input id="flawla-rating-input" class="flawla-input" type="number" min="0" max="10" placeholder="0-10"><button class="flawla-btn" id="flawla-submit">تأقيم التقييم</button>';
          document.getElementById('flawla-submit').addEventListener('click', submitRating);
        }

        async function submitRating() {
          const val = document.getElementById('flawla-rating-input').value;
          if (val === '' || Number(val) < 0 || Number(val) > 10) return;

          const f = new FormData();
          f.set('rating_value', val);
          const r = await fetch('api/flawla_handler.php', { method: 'POST', body: f, credentials: 'same-origin' });
          const data = await r.json();

          if (data.text) {
            typeText(bubble, data.text);
          }
          ratingDone = true;
          tryReturn();
        }
      }
      /* === </id=FLAWLA_CONTROLLER> === */

      /* === <id=MAIZINA_CONTROLLER> === */
       async function initMaizinaRoute() {
        const bubble = $('maizina-bubble');
        const actions = $('maizina-actions');

        function typeText(el, text, done) {
          el.textContent = '';
          let i = 0;
          const t = setInterval(() => {
            el.textContent += text[i++];
            if (i >= text.length) { clearInterval(t); if (done) done(); }
          }, 30);
        }

        function createBtn(id, label, handler) {
          const b = document.createElement('button');
          if (id) b.id = id;
          b.className = 'maizina-btn';
          b.textContent = label;
          b.addEventListener('click', handler);
          return b;
        }

        async function post(stepId, answer) {
          const f = new FormData();
          f.set('step_id', stepId);
          f.set('user_answer', answer);
          const r = await fetch('api/maizina_handler.php', { method: 'POST', body: f, credentials: 'same-origin' });
          return r.json();
        }

        function showGame() {
          typeText(bubble, 'وود يو بي ماي زينة؟');
          actions.innerHTML = '';
          const yesBtn = createBtn('maizina-yes-btn', 'نعم', handleMaizinaAcceptance);
          const noBtn = createBtn('maizina-no-btn', 'لا', handleMaizinaRejection);
          actions.appendChild(yesBtn);
          actions.appendChild(noBtn);
        }

        function handleMaizinaAcceptance() {
          typeText(bubble, 'وود يو بي ماي زينة؟');
          actions.innerHTML = '';
          const t = document.createElement('div');
          t.className = 'maizina-accepted';
          t.textContent = 'نعم';
          actions.appendChild(t);
        }

        let evasionActive = false;

        function enableEvasion(shiftTimes) {
          evasionActive = true;
          const noBtn = document.getElementById('maizina-no-btn');
          if (!noBtn) return;
          let shifts = 0;

          function shiftBtn() {
            if (shifts >= shiftTimes) {
              noBtn.style.position = '';
              noBtn.style.left = '';
              noBtn.style.top = '';
              return;
            }
            shifts++;
            const rect = actions.getBoundingClientRect();
            const bx = noBtn.offsetWidth;
            const by = noBtn.offsetHeight;
            noBtn.style.position = 'absolute';
            noBtn.style.left = Math.random() * Math.max(0, rect.width - bx) + 'px';
            noBtn.style.top = Math.random() * Math.max(0, rect.height - by) + 'px';
          }

          noBtn.addEventListener('mouseover', shiftBtn);
        }

        function handleMaizinaRejection() {
          post('q3_game', 'لا').then(data => {
            const noClicks = data.no_clicks;

            if (noClicks === 1) {
              typeText(bubble, data.message, () => setTimeout(showGame, 1200));
              return;
            }

            if (noClicks === 2 || noClicks === 3) {
              if (data.theme) {
                document.body.style.transition = 'background 0.8s ease';
                if (noClicks === 2) document.body.style.background = 'linear-gradient(135deg, #1a0533, #0d1b2a)';
                else document.body.style.background = 'linear-gradient(135deg, #2d1b4e, #1a0a2e)';
              }
              setTimeout(showGame, 800);
              return;
            }

            if (noClicks === 4) {
              const txt = (data.overlay || {}).lines || [];
              typeText(bubble, txt.join(' — '), () => setTimeout(showGame, 1500));
              return;
            }

            if (data.action === 'ai_persona') {
              const msg = (data.persona || {}).bubble || '';
              typeText(bubble, msg, () => {
                showGame();
                if (data.persona && data.persona.evasion) {
                  enableEvasion(data.persona.evasion.shift_times || 3);
                }
              });
            }
          });
        }

        // Stage 1: Confirmation chain
        typeText(bubble, 'صحيح لكن متأكدة؟');
        actions.innerHTML = '';
        actions.appendChild(createBtn('', 'نعم متأكدة', () => {
          post('q1_confirm', 'نعم').then(() => {
            typeText(bubble, 'يعني متأكدة ميةمية؟؟؟');
            actions.innerHTML = '';
            actions.appendChild(createBtn('', 'هيه متأكدة ميةمية', () => {
              post('q2_sure', 'نعم').then(showGame);
            }));
          });
        }));
      }
      /* === </id=MAIZINA_CONTROLLER> === */

      /* === <id=INIT> === */
       document.addEventListener('DOMContentLoaded', () => {
        const blossoms = createBlossomsCanvas();

        document.addEventListener('visibilitychange', () => {
          if (document.hidden) blossoms.pause();
          else blossoms.resume();
        }, { passive: true });

      $('clearBtn').addEventListener('click', () => {
        $('nameInput').value = '';
        $('nameInput').focus();
      });

      $('nameForm').addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = ($('nameInput').value || '').trim();
        if (!name) {
          return;
        }

        $('submitBtn').disabled = true;
        try {
          const data = await checkName(name);
          const route = data && data.route;
          if (!route) {
            return;
          }
          blossoms.stop();
          grandTransitionToRoute(route);
        } catch (err) {
          console.warn('Name submission failed:', err);
          $('submitBtn').textContent = 'خطأ';
          window.setTimeout(() => { $('submitBtn').textContent = 'دخول'; }, 2000);
        } finally {
          $('submitBtn').disabled = false;
        }
      });
      });
      /* === </id=INIT> === */
