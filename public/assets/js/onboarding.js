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

  // Langkah 0..4 — tiap langkah menunjuk halaman tempat user harus berisi.
  // mascot: ekspresi Pathy; bubble: ucapan Pathy saat user BELUM di target; bubbleOnTarget: saat sudah di target
  const steps = [
    { href: HREFS.professions, key: 'professions', menu: 'Jelajahi Profesi', mascot: 'curious',
      title: 'Pilih satu profesi',
      description: 'Sekarang kamu berada di katalog profesi. Pilih satu profesi untuk melihat kompetensi dasarnya, lalu simpan yang menarik perhatianmu.',
      bubble: 'Aku bawamu ke katalog profesi, yuk!', bubbleOnTarget: 'Ini dia katalog profesinya! Coba buka satu yang menarik, aku tunggu di sini.' },
    { href: HREFS.assessment, key: 'assessment', menu: 'Asesmen & Hasil', mascot: 'focus',
      title: 'Ikuti asesmen awal',
      description: 'Halaman ini menyediakan Asesmen Awal berisi 24 soal. Kerjakan saat kamu siap — atau baca materi dulu, tidak apa-apa.',
      bubble: 'Saatnya menguji kemampuan dasarmu!', bubbleOnTarget: 'Siap mengerjakan 24 soalnya? Kerjakan pelan-pelan, aku percaya kamu bisa.' },
    { href: HREFS.assessment, key: 'assessment', menu: 'Asesmen & Hasil', mascot: 'information',
      title: 'Pahami nilai setiap kompetensi',
      description: 'Setelah jawaban dikirim, halaman Hasil menampilkan skor per kompetensi beserta pembahasannya. Perhatikan yang paling rendah.',
      bubble: 'Lihat bagaimana skor per kompetensimu nanti.', bubbleOnTarget: 'Skor per kompetensi muncul di sini setelah ujian dikirim. Perhatikan yang paling rendah ya.' },
    { href: HREFS.assignments, key: 'assignments', menu: 'Rencana Belajar', mascot: 'happy',
      title: 'Pelajari materi yang direkomendasikan',
      description: 'Halaman Rencana Belajar berisi materi yang disarankan dari skor asesmenmu. Tandai selesai tiap materi yang sudah dipelajari.',
      bubble: 'Ada materi pilihan untukmu di sana!', bubbleOnTarget: 'Materi-materi ini dipilih dari hasilmu. Tandai yang sudah kamu pelajari.' },
    { href: HREFS.profile, key: 'profile', menu: 'Profil & Riwayat', mascot: 'celebrate',
      title: 'Lihat perkembanganmu',
      description: 'Di halaman ini kamu bisa mencatat pengalaman dan membuka peta keterampilan. Hasil SkillPath bukan sertifikasi profesi.',
      bubble: 'Terakhir, lihat semua jejak perjalananmu di sini.', bubbleOnTarget: 'Semua perjalananmu tercatat di sini. Kamu sudah sampai di langkah terakhir!' },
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
    const bubble = root.querySelector('[data-onboarding-bubble]');
    if (bubble) bubble.hidden = true;
    title.textContent = 'Kenalan dulu dengan SkillPath?';
    intro.textContent = 'Ikuti lima langkah singkat untuk mengenal fitur utama. Di tiap langkah, SkillPath membawamu langsung ke halaman yang ditunjuk.';
  }

  function showStep() {
    const item = steps[current];
    welcome.hidden = true;
    stepsView.hidden = false;
    spotlight(item.key);
    const bubbleEl = root.querySelector('[data-onboarding-bubble]');
    if (bubbleEl) bubbleEl.hidden = false;
    title.textContent = 'Panduan penggunaan SkillPath';
    intro.textContent = 'SkillPath mendampingimu langkah demi langkah. Klik Lanjut setelah selesai mencoba halaman ini.';
    count.textContent = 'LANGKAH ' + (current + 1) + ' DARI ' + steps.length;
    menu.textContent = item.menu;
    stepTitle.textContent = item.title;
    stepDescription.textContent = item.description;
    progress.style.width = (((current + 1) / steps.length) * 100) + '%';

    // Pathy berganti ekspresi per langkah + bubble menyesuaikan posisi user
    const onTarget = isOnPage(item.key);
    const mascotImg = root.querySelector('[data-onboarding-mascot]');
    if (mascotImg) mascotImg.src = '/assets/images/pathy/' + item.mascot + '.png';
    const bubble = root.querySelector('[data-onboarding-bubble]');
    if (bubble) bubble.textContent = onTarget ? item.bubbleOnTarget : item.bubble;

    // Tombol "Buka halaman" hanya tampil bila user belum di halaman target
    openBtn.hidden = onTarget;
    openBtn.href = item.href;
    prev.disabled = current === 0;
    // Di halaman target: tombol utama "Lanjut"; belum di target: "Buka halaman" jadi aksi utama
    next.innerHTML = current === steps.length - 1
      ? 'Selesai <i class="bi bi-check2 ms-1"></i>'
      : 'Lanjut <i class="bi bi-arrow-right ms-1"></i>';
    next.hidden = !onTarget;
    updatePill();
  }

  // Floating pill "Lanjut tutorial" — selalu tersedia saat tutorial in_progress,
  // membuka modal dari halaman mana pun (bug lama: di halaman target modal tak bisa dibuka)
  function updatePill() {
    let pill = document.getElementById('spTutorialPill');
    if (root.dataset.onboardingAuto !== '1' || root.dataset.onboardingStatus !== 'in_progress') {
      if (pill) pill.remove();
      return;
    }
    if (!pill) {
      pill = document.createElement('button');
      pill.id = 'spTutorialPill';
      pill.type = 'button';
      pill.className = 'sp-tutorial-pill';
      pill.setAttribute('aria-label', 'Buka panduan tutorial');
      pill.innerHTML = '<img src="/assets/images/pathy/happy.png" alt="" aria-hidden="true"><span>Lanjut tutorial</span>';
      pill.addEventListener('click', function () { modal.show(); });
      document.body.appendChild(pill);
    }
    // Sembunyikan pill saat modal terbuka
    const sync = () => { pill.classList.toggle('sp-tutorial-pill-hidden', modalEl.classList.contains('show')); };
    modalEl.addEventListener('shown.bs.modal', sync);
    modalEl.addEventListener('hidden.bs.modal', sync);
    sync();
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
    try { await save('complete'); root.dataset.onboardingStatus = 'completed'; spotlight(null); updatePill(); modal.hide(); window.SkillPathFeedback?.success('Tutorial selesai. Selamat menjelajah!'); }
    catch (error) { window.SkillPathFeedback?.error(error.message); }
  }

  async function skip() {
    try { await save('skip'); root.dataset.onboardingStatus = 'skipped'; spotlight(null); updatePill(); modal.hide(); }
    catch (error) { window.SkillPathFeedback?.error(error.message); }
  }

  root.querySelectorAll('[data-onboarding-skip]').forEach(button => button.addEventListener('click', skip));
  root.querySelector('[data-onboarding-start]').addEventListener('click', async function () {
    try { await save('start'); root.dataset.onboardingStatus = 'in_progress'; current = 0; showStep(); }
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
    updatePill();
    if (root.dataset.onboardingStatus === 'in_progress') {
      // Tutorial sedang berjalan — modal ikut pindah halaman (mengganggu hanya saat mengerjakan asesmen)
      showStep();
      if (!isFormPage) modal.show();
    } else {
      showWelcome();
      if (!isFormPage) modal.show();
    }
  }
})();
