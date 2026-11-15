/* SkillPath onboarding — gaya game: tiap langkah menggandeng user berpindah halaman.
   Progres disimpan ke /onboarding; saat user tiba di halaman target, tutorial lanjut otomatis. */
(function () {
  'use strict';
  const root = document.querySelector('[data-onboarding-modal]');
  if (!root) return;

  const modalEl = document.getElementById('spOnboardingModal');
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
  const welcome = root.querySelector('[data-onboarding-welcome]');
  const stepsView = root.querySelector('[data-onboarding-steps]');
  const title = root.querySelector('[data-onboarding-title]');
  const intro = root.querySelector('[data-onboarding-intro]');
  const count = root.querySelector('[data-onboarding-count]');
  const menu = root.querySelector('[data-onboarding-menu]');
  const stepTitle = root.querySelector('[data-onboarding-step-title]');
  const stepDescription = root.querySelector('[data-onboarding-step-description]');
  const progress = root.querySelector('[data-onboarding-progress]');
  const openBtn = root.querySelector('[data-onboarding-open]');
  const prev = root.querySelector('[data-onboarding-prev]');
  const next = root.querySelector('[data-onboarding-next]');
  const csrf = root.dataset.onboardingCsrf;

  const HREFS = {
    professions: root.dataset.onboardingHrefProfessions,
    assessment: root.dataset.onboardingHrefAssessment,
    assignments: root.dataset.onboardingHrefAssignments,
    profile: root.dataset.onboardingHrefProfile,
  };

  // Langkah 0..4 — tiap langkah menunjuk halaman tempat user harus berada
  const steps = [
    { href: HREFS.professions, key: 'professions', menu: 'Jelajahi Profesi',
      title: 'Pilih satu profesi',
      description: 'Sekarang kamu berada di katalog profesi. Pilih satu profesi untuk melihat kompetensi dasarnya, lalu simpan yang menarik perhatianmu.' },
    { href: HREFS.assessment, key: 'assessment', menu: 'Asesmen & Hasil',
      title: 'Ikuti asesmen awal',
      description: 'Halaman ini menyediakan Asesmen Awal berisi 24 soal. Kerjakan saat kamu siap — atau baca materi dulu, tidak apa-apa.' },
    { href: HREFS.assessment, key: 'assessment', menu: 'Asesmen & Hasil',
      title: 'Pahami nilai setiap kompetensi',
      description: 'Setelah jawaban dikirim, halaman Hasil menampilkan skor per kompetensi beserta pembahasannya. Perhatikan yang paling rendah.' },
    { href: HREFS.assignments, key: 'assignments', menu: 'Rencana Belajar',
      title: 'Pelajari materi yang direkomendasikan',
      description: 'Halaman Rencana Belajar berisi materi yang disarankan dari skor asesmenmu. Tandai selesai tiap materi yang sudah dipelajari.' },
    { href: HREFS.profile, key: 'profile', menu: 'Profil & Riwayat',
      title: 'Lihat perkembanganmu',
      description: 'Di halaman ini kamu bisa mencatat pengalaman, menulis refleksi, dan membuka peta keterampilan. Hasil SkillPath bukan sertifikasi profesi.' },
  ];

  let current = Math.max(0, Math.min(4, parseInt(root.dataset.onboardingStep || '0', 10)));

  // Halaman tempat user berada sekarang (path tanpa base)
  const here = window.location.pathname.replace(/\/+$/, '') || '/';
  function isOnPage(key) {
    const href = HREFS[key] || '';
    if (!href) return false;
    const target = new URL(href, window.location.origin).pathname.replace(/\/+$/, '') || '/';
    if (target === '/') return here === '/';
    return here === target || here.startsWith(target + '/');
  }

  async function save(action, step) {
    const body = new URLSearchParams({ action, _token: csrf });
    if (typeof step === 'number') body.set('step', String(step));
    const response = await fetch('/onboarding', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
      body: body.toString(),
      credentials: 'same-origin'
    });
    const result = await response.json();
    if (!response.ok || !result.ok) throw new Error(result.message || 'Progres tutorial gagal disimpan.');
    return result;
  }

  // Spotlight sidebar: tandai item nav yang ditunjuk langkah aktif
  function spotlight(key) {
    document.querySelectorAll('.sidebar .nav-item').forEach(el => el.classList.remove('sp-tutorial-target'));
    const labels = {
      professions: 'Jelajahi Profesi', assessment: 'Asesmen & Hasil',
      assignments: 'Rencana Belajar', profile: 'Profil & Riwayat',
    };
    if (!key) return;
    const item = [...document.querySelectorAll('.sidebar .nav-item')]
      .find(el => el.textContent.trim().includes(labels[key]));
    if (item) item.classList.add('sp-tutorial-target');
  }

  function showWelcome() {
    welcome.hidden = false;
    stepsView.hidden = true;
    spotlight(null);
    title.textContent = 'Kenalan dulu dengan SkillPath?';
    intro.textContent = 'Ikuti lima langkah singkat untuk mengenal fitur utama. Di tiap langkah, SkillPath membawamu langsung ke halaman yang ditunjuk.';
  }

  function showStep() {
    const item = steps[current];
    welcome.hidden = true;
    stepsView.hidden = false;
    spotlight(item.key);
    title.textContent = 'Panduan penggunaan SkillPath';
    intro.textContent = 'SkillPath mendampingimu langkah demi langkah. Klik Lanjut setelah selesai mencoba halaman ini.';
    count.textContent = 'LANGKAH ' + (current + 1) + ' DARI ' + steps.length;
    menu.textContent = item.menu;
    stepTitle.textContent = item.title;
    stepDescription.textContent = item.description;
    progress.style.width = (((current + 1) / steps.length) * 100) + '%';

    const onTarget = isOnPage(item.key);
    // Tombol "Buka halaman" hanya tampil bila user belum di halaman target
    openBtn.hidden = onTarget;
    openBtn.href = item.href;
    prev.disabled = current === 0;
    // Di halaman target: tombol utama "Lanjut"; belum di target: "Buka halaman" jadi aksi utama
    next.innerHTML = current === steps.length - 1
      ? 'Selesai <i class="bi bi-check2 ms-1"></i>'
      : 'Lanjut <i class="bi bi-arrow-right ms-1"></i>';
    next.hidden = !onTarget;
  }

  async function goNext() {
    const item = steps[current];
    if (!isOnPage(item.key)) { window.location.href = item.href; return; }
    if (current < steps.length - 1) {
      const following = current + 1;
      try { await save('step', following); current = following; showStep(); }
      catch (error) { window.SkillPathFeedback?.error(error.message); }
      return;
    }
    try { await save('complete'); spotlight(null); modal.hide(); window.SkillPathFeedback?.success('Tutorial selesai. Selamat menjelajah!'); }
    catch (error) { window.SkillPathFeedback?.error(error.message); }
  }

  async function skip() {
    try { await save('skip'); spotlight(null); modal.hide(); }
    catch (error) { window.SkillPathFeedback?.error(error.message); }
  }

  root.querySelectorAll('[data-onboarding-skip]').forEach(button => button.addEventListener('click', skip));
  root.querySelector('[data-onboarding-start]').addEventListener('click', async function () {
    try { await save('start'); current = 0; showStep(); }
    catch (error) { window.SkillPathFeedback?.error(error.message); }
  });
  prev.addEventListener('click', async function () {
    if (current <= 0) return;
    const previous = current - 1;
    try { await save('step', previous); current = previous; showStep(); }
    catch (error) { window.SkillPathFeedback?.error(error.message); }
  });
  next.addEventListener('click', goNext);
  openBtn.addEventListener('click', function () {
    // navigasi ke halaman target; progres langkah ini sudah tersimpan saat "Mulai"/"Lanjut"
    window.location.href = steps[current].href;
  });

  if (root.dataset.onboardingAuto === '1') {
    const formPages = ['/assessment-take', '/assessment-submit'];
    const isFormPage = formPages.some(p => window.location.pathname.startsWith(p));
    if (root.dataset.onboardingStatus === 'in_progress') {
      // Tutorial sedang berjalan — spotlight tetap diperbarui, tapi modal hanya tampil
      // di halaman non-form (mengganggu saat mengerjakan asesmen)
      showStep();
      if (!isOnPage(steps[current].key) && !isFormPage) modal.show();
    } else {
      showWelcome();
      if (!isFormPage) modal.show();
    }
  }
})();
