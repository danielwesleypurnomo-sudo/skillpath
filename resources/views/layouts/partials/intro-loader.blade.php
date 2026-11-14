{{-- V3.0.0 M5 — Intro Loader: porting 1:1 dari includes/intro-loader.php V2.6.6 --}}
<div id="sp-intro" class="sp-intro" role="dialog" aria-modal="true" aria-label="Animasi pembuka SkillPath" aria-hidden="false">
  <div class="spi-wash" aria-hidden="true"></div>
  <div class="spi-grid" aria-hidden="true"></div>
  <div class="spi-orbit" aria-hidden="true"></div>
  <div class="spi-orbit-dot" aria-hidden="true"></div>
  <div class="spi-meteor-field" aria-hidden="true">
    <i class="spi-meteor" style="--x:14%;--y:18%;--delay:.2s"></i>
    <i class="spi-meteor" style="--x:72%;--y:24%;--delay:1.1s"></i>
    <i class="spi-meteor" style="--x:19%;--y:77%;--delay:1.85s"></i>
    <i class="spi-meteor" style="--x:77%;--y:76%;--delay:2.6s"></i>
  </div>
  <div class="spi-shell">
    <div class="spi-eyebrow"><span class="spi-eyebrow-dot"></span> SELAMAT DATANG DI SKILLPATH</div>
    <div class="spi-logo-wrap">
      <img class="spi-logo" src="/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath" width="1862" height="582" decoding="async" fetchpriority="high">
      <span class="spi-logo-shine" aria-hidden="true"></span>
    </div>
    <div class="spi-mascot-stage" aria-hidden="true">
      <span class="spi-halo"></span>
      <span class="spi-mascot-motion"><img class="spi-pathy" src="/images/greeting-slow-1400ms.gif" alt="" width="418" height="313"></span>
      <span class="spi-shadow"></span>
    </div>
    <div class="spi-message">
      <h2 class="spi-title">Kenali kemampuanmu. Temukan langkah berikutnya.</h2>
      <p class="spi-sub">Jelajahi profesi, uji kemampuan dasar, dan mulai belajar.</p>
    </div>
    <div class="spi-progress" aria-label="Progres animasi pembuka">
      <div class="spi-progress-meta"><span>ANIMASI PEMBUKA</span><span class="spi-progress-number" aria-hidden="true">0%</span></div>
      <div class="spi-progress-track"><div class="spi-progress-fill"></div></div>
    </div>
  </div>
  <div class="spi-footer"><span>Animasi pembuka sekitar 8,5 detik</span><button type="button" data-skip-intro>Lewati animasi <span aria-hidden="true">↗</span></button></div>
</div>
<script src="/js/intro-loader.js" defer></script>
