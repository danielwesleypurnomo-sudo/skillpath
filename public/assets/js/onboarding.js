document.addEventListener('DOMContentLoaded', function () {
  const root = document.querySelector('[data-onboarding-modal]');
  if (!root || !window.bootstrap) return;

  const modal = new bootstrap.Modal(root, { backdrop: 'static', keyboard: false });
  const welcome = root.querySelector('[data-onboarding-welcome]');
  const stepsView = root.querySelector('[data-onboarding-steps]');
  const title = root.querySelector('[data-onboarding-title]');
  const intro = root.querySelector('[data-onboarding-intro]');
  const count = root.querySelector('[data-onboarding-count]');
  const menu = root.querySelector('[data-onboarding-menu]');
  const stepTitle = root.querySelector('[data-onboarding-step-title]');
  const stepDescription = root.querySelector('[data-onboarding-step-description]');
  const progress = root.querySelector('[data-onboarding-progress]');
  const prev = root.querySelector('[data-onboarding-prev]');
  const next = root.querySelector('[data-onboarding-next]');
  const csrf = root.dataset.onboardingCsrf;
  const steps = [
    { menu: 'Jelajahi Profesi', title: 'Pilih satu profesi', description: 'Pilih profesi yang ingin kamu pelajari dan lihat kompetensi dasarnya.' },
    { menu: 'Asesmen & Hasil', title: 'Ikuti asesmen awal', description: 'Asesmen Awal berisi 24 soal. Jika belum siap, kamu juga boleh membaca materi lebih dahulu.' },
    { menu: 'Asesmen & Hasil', title: 'Pahami nilai setiap kompetensi', description: 'Setelah jawaban dikirim, SkillPath menampilkan skor per kompetensi dan pembahasan.' },
    { menu: 'Rencana Belajar', title: 'Pelajari materi yang direkomendasikan', description: 'SkillPath menyarankan materi berdasarkan skor ujian. Setelah belajar, kamu dapat mengikuti Tes Ulang.' },
    { menu: 'Profil & Riwayat', title: 'Lihat perkembanganmu', description: 'Riwayat ujian dan catatan pribadi tetap tersedia. Hasil SkillPath bukan sertifikasi profesi.' }
  ];  let current = Math.max(0, Math.min(4, parseInt(root.dataset.onboardingStep || '0', 10)));

  async function save(action, step) {
    const body = new URLSearchParams({ action, csrf_token: csrf });
    if (typeof step === 'number') body.set('step', String(step));
    const response = await fetch('actions/onboarding_action.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
      body: body.toString(),
      credentials: 'same-origin'
    });
    const result = await response.json();
    if (!response.ok || !result.ok) throw new Error(result.message || 'Progres tutorial gagal disimpan.');
    return result;
  }

  function showWelcome() {
    welcome.hidden = false;
    stepsView.hidden = true;
    title.textContent = 'Kenalan dulu dengan SkillPath?';
    intro.textContent = 'Ikuti lima langkah singkat untuk mengenal fitur utama. Tutorial ini opsional dan bisa kamu ulang kapan saja.';
  }

  function showStep() {
    const item = steps[current];
    welcome.hidden = true;
    stepsView.hidden = false;
    title.textContent = 'Panduan penggunaan SkillPath';
    intro.textContent = 'Kamu bisa kembali ke langkah sebelumnya atau melewati tutorial kapan saja.';
    count.textContent = 'LANGKAH ' + (current + 1) + ' DARI 5';
    menu.textContent = item.menu;
    stepTitle.textContent = item.title;
    stepDescription.textContent = item.description;
    progress.style.width = (((current + 1) / steps.length) * 100) + '%';
    prev.disabled = current === 0;
    next.innerHTML = current === steps.length - 1 ? 'Selesai <i class="bi bi-check2 ms-1"></i>' : 'Lanjut <i class="bi bi-arrow-right ms-1"></i>';
  }

  async function skip() {
    try { await save('skip'); modal.hide(); }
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
  next.addEventListener('click', async function () {
    if (current < steps.length - 1) {
      const following = current + 1;
      try { await save('step', following); current = following; showStep(); }
      catch (error) { window.SkillPathFeedback?.error(error.message); }
      return;
    }
    try { await save('complete'); modal.hide(); }
    catch (error) { window.SkillPathFeedback?.error(error.message); }
  });

  if (root.dataset.onboardingAuto === '1') {
    if (root.dataset.onboardingStatus === 'in_progress') showStep();
    else showWelcome();
    modal.show();
  }
});
