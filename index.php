<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <!-- === <id=HTML_HEAD> === -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dynamic VIP Portal</title>
    <meta name="color-scheme" content="dark" />
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>" charset="utf-8">
    <!-- === </id=HTML_HEAD> === -->
  </head>
  <body>
    <!-- === <id=SAKURA_CANVAS> === -->
    <canvas id="blossoms-canvas" aria-hidden="true"></canvas>
    <!-- === </id=SAKURA_CANVAS> === -->

    <!-- === <id=GLASS_PANEL> === -->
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
          <div id="route-viewport"></div>
        </div>
      </div>
    </div>
    <!-- === </id=GLASS_PANEL> === -->

    <!-- === <id=ROUTE_TEMPLATES> === -->


    <template id="panel-batoul">
      <div class="batoul-bubble" id="batoul-bubble"></div>
      <div class="batoul-actions" id="batoul-actions"></div>
      <div id="angry-cat-meme" class="hidden"></div>
    </template>


    <template id="panel-flawla">
      <audio id="flawla-voice" src="assets/audio/flawla_intro.mp3"></audio>
      <audio id="flawla-bg-music" src="assets/audio/flawla_song.mp3" loop></audio>
      <div class="flawla-bubble" id="flawla-bubble"></div>
      <div class="flawla-actions" id="flawla-actions"></div>
    </template>


    <template id="panel-maizina">
      <div class="maizina-bubble" id="maizina-bubble"></div>
      <div class="maizina-actions" id="maizina-actions"></div>
    </template>


    <template id="panel-sunshine">
    </template>


    <!-- === </id=ROUTE_TEMPLATES> === -->

    <!-- === <id=SCRIPT_INCLUDE> === -->
    <script src="js/app.js" charset="utf-8" defer></script>
    <!-- === </id=SCRIPT_INCLUDE> === -->
  </body>
</html>
