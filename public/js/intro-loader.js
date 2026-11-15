/* SkillPath Intro Velocity 8.5s v1.0 - progressive enhancement, no libraries. */
(function () {
  'use strict';
  const ROOT = document.documentElement;
  const SELECTOR = '#sp-intro';
  const KEY = 'skillpath_intro_velocity_85s_seen_v1';
  const TOTAL_MS = 4700;
  const EXIT_MS = 850;
  const INTRO_MS = TOTAL_MS - EXIT_MS;
  let frame = 0, started = 0, done = false, exiting = false, rafPrev = 0;
  let mascotY = 0, mascotVelocity = 0, orbitAngle = 0, lastExitTimer = 0;

  const clamp = (v, lo, hi) => Math.min(hi, Math.max(lo, v));
  const easeInOut = v => v < .5 ? 4 * v * v * v : 1 - Math.pow(-2 * v + 2, 3) / 2;
  const easeOut = v => 1 - Math.pow(1 - v, 4);
  const element = () => document.querySelector(SELECTOR);
  const prefersLessMotion = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
  function saveSeen() { try { sessionStorage.setItem(KEY, '1'); } catch (_) {} }
  function seen() { try { return sessionStorage.getItem(KEY) === '1'; } catch (_) { return false; } }
  function forced() { return new URLSearchParams(location.search).get('intro') === '1'; }
  function skipped() { return new URLSearchParams(location.search).get('intro') === '0'; }

  function finish() {
    if (done) return;
    done = true;
    cancelAnimationFrame(frame);
    clearTimeout(lastExitTimer);
    saveSeen();
    ROOT.classList.remove('sp-intro-pending');
    const overlay = element();
    if (overlay) { overlay.classList.remove('is-playing', 'is-exiting'); overlay.setAttribute('aria-hidden', 'true'); overlay.inert = true; }
    document.dispatchEvent(new CustomEvent('skillpath:intro-complete'));
  }
  function exit(instant = false) {
    if (exiting || done) return;
    exiting = true;
    cancelAnimationFrame(frame);
    const overlay = element();
    if (!overlay || instant || prefersLessMotion()) { finish(); return; }
    const fill = overlay.querySelector('.spi-progress-fill');
    const value = overlay.querySelector('.spi-progress-number');
    if (fill) fill.style.width = '100%';
    if (value) value.textContent = '100%';
    overlay.classList.add('is-exiting');
    lastExitTimer = setTimeout(finish, EXIT_MS);
  }
  function tick(now) {
    if (done || exiting) return;
    const overlay = element();
    if (!overlay) { finish(); return; }
    const elapsed = now - started;
    if (elapsed >= INTRO_MS) { exit(); return; }
    const t = clamp(elapsed / INTRO_MS, 0, 1);
    // Synthetic intro timeline, not a claim about real network transfer progress.
    const progress = t < .10 ? easeOut(t / .10) * .07
      : t < .73 ? .07 + easeInOut((t - .10) / .63) * .77
      : .84 + easeOut((t - .73) / .27) * .16;
    const fill = overlay.querySelector('.spi-progress-fill');
    const num = overlay.querySelector('.spi-progress-number');
    if (fill) fill.style.width = `${Math.min(99.9,progress * 100).toFixed(2)}%`;
    if (num) num.textContent = `${Math.min(99,Math.floor(progress * 100))}%`;

    // Momentum spring: the animated mascot catches up to a gently moving target.
    const dt = clamp((now - (rafPrev || now)) / 16.667, .25, 2.2);
    rafPrev = now;
    const activation = clamp((elapsed - 1430) / 430, 0, 1);
    const settle = clamp((INTRO_MS - elapsed) / 470, 0, 1);
    const targetY = activation * settle * (Math.sin(elapsed / 680) * 4 - 1);
    mascotVelocity = (mascotVelocity + (targetY - mascotY) * .042 * dt) * Math.pow(.85, dt);
    mascotY += mascotVelocity * dt;
    const momentum = clamp(mascotVelocity * 1.8, -4, 4);
    const motion = overlay.querySelector('.spi-mascot-motion');
    if (motion) motion.style.transform = `translate3d(0,${mascotY.toFixed(2)}px,0) rotate(${(momentum * .26).toFixed(2)}deg)`;

    // Orbit accelerates at the beginning, cruises, then gradually slows.
    const spinVelocity = (0.10 + Math.sin(Math.PI * t) * .84) * dt;
    orbitAngle += spinVelocity;
    const dot = overlay.querySelector('.spi-orbit-dot');
    if (dot) {
      const rad = orbitAngle * Math.PI / 180;
      const radius = clamp(window.innerWidth * .18, 95, 292);
      dot.style.transform = `translate(${(Math.cos(rad)*radius).toFixed(1)}px,${(Math.sin(rad)*radius*.72).toFixed(1)}px)`;
    }
    frame = requestAnimationFrame(tick);
  }
  function play(options) {
    const overlay = element();
    if (!overlay || prefersLessMotion()) { finish(); return; }
    if (!options?.force && (skipped() || (!forced() && seen()))) { finish(); return; }
    clearTimeout(lastExitTimer);
    cancelAnimationFrame(frame);
    done = false; exiting = false;
    mascotY = 0; mascotVelocity = 0; orbitAngle = 0; rafPrev = 0;
    ROOT.classList.add('sp-intro-pending');
    overlay.inert = false;
    overlay.setAttribute('aria-hidden', 'false');
    overlay.classList.remove('is-exiting', 'is-playing');
    void overlay.offsetWidth;
    overlay.classList.add('is-playing');
    const progress = overlay.querySelector('.spi-progress-fill');
    const num = overlay.querySelector('.spi-progress-number');
    const motion = overlay.querySelector('.spi-mascot-motion');
    if (progress) progress.style.width = '0%';
    if (num) num.textContent = '0%';
    if (motion) motion.style.transform = '';
    const gif = overlay.querySelector('.spi-pathy');
    if (gif) { const replacement = gif.cloneNode(); gif.replaceWith(replacement); }
    started = performance.now();
    frame = requestAnimationFrame(tick);
    const skipBtn = overlay.querySelector('[data-skip-intro]');
    if (skipBtn) skipBtn.addEventListener('click', () => exit(true), {once:true});
  }
  window.SkillPathIntro = Object.freeze({ play, skip: () => exit(true), duration: TOTAL_MS });
  function init() {
    if (prefersLessMotion() || skipped() || (!forced() && seen())) { finish(); return; }
    play({force:true});
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true});
  else init();
})();
