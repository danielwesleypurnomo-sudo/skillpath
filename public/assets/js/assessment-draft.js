/* SkillPath v2.6.3 - local answer draft and progress. No score or answer keys handled here. */
(function () {
  'use strict';
  const form = document.querySelector('form[data-assessment-draft]');
  if (!form) return;
  const attempt = form.getAttribute('data-assessment-draft');
  if (!/^\d+$/.test(attempt)) return;
  const key = 'skillpath_answers_draft_' + attempt;
  const progress = document.querySelector('[data-answer-progress]');
  const radios = Array.from(form.querySelectorAll('input[type="radio"][name^="answers["]'));
  const questions = Array.from(new Set(radios.map(item => item.name)));
  function refresh() {
    const answered = questions.filter(name => radios.some(r => r.name === name && r.checked)).length;
    if (progress) progress.textContent = String(answered);
  }
  function read() {
    try {
      const saved = JSON.parse(sessionStorage.getItem(key) || '{}');
      if (!saved || typeof saved !== 'object' || Array.isArray(saved)) return;
      for (const radio of radios) {
        if (saved[radio.name] === radio.value) radio.checked = true;
      }
    } catch (_) { /* Private browsing may block storage. Normal form still works. */ }
  }
  function write() {
    const data = {};
    for (const radio of radios) if (radio.checked) data[radio.name] = radio.value;
    try { sessionStorage.setItem(key, JSON.stringify(data)); } catch (_) {}
    refresh();
  }
  read();
  refresh();
  form.addEventListener('change', write);
  // Draft cleared only on the server-rendered submitted result page after success.
})();

/* V3.0.2 — submit guard (POV QA F-2): klik "Kirim Jawaban" saat ada soal kosong
   → tidak membuka dialog konfirmasi; langsung highlight kartu merah + scroll
   ke soal kosong pertama + hitungan sisa. Capture-phase click agar jalan
   sebelum dialog konfirmasi feedback.js & native submit. */
(function () {
  'use strict';
  var submitBtn = document.querySelector('#assessmentForm button[type="submit"]');
  if (!submitBtn) return;

  submitBtn.addEventListener('click', function (event) {
    var cards = Array.from(document.querySelectorAll('.sp-question-card'));
    var missing = [];
    cards.forEach(function (card) {
      var radios = card.querySelectorAll('input[type="radio"]');
      var ok = radios.length && Array.from(radios).some(function (r) { return r.checked; });
      card.classList.toggle('is-unanswered', !ok);
      var note = card.querySelector('.sp-unanswered-note');
      if (!ok && !note) {
        note = document.createElement('p');
        note.className = 'sp-unanswered-note';
        note.textContent = 'Soal ini belum dijawab.';
        card.querySelector('.card-body').appendChild(note);
      }
      if (!ok) missing.push(card);
    });

    if (!missing.length) return; // lengkap → dialog konfirmasi feedback.js jalan normal

    event.preventDefault();
    event.stopImmediatePropagation();
    missing[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    var bar = document.querySelector('[data-answer-progress]');
    var host = bar ? bar.closest('.card-body') : null;
    if (host) {
      var msg = document.getElementById('sp-unanswered-count');
      if (!msg) {
        msg = document.createElement('p');
        msg.id = 'sp-unanswered-count';
        msg.className = 'sp-unanswered-note small';
        host.prepend(msg);
      }
      msg.textContent = 'Masih ada ' + missing.length + ' soal yang belum dijawab — sudah ditandai merah.';
    }
  }, true);

  // Bersihkan tanda merah & pesan sisa secara real-time saat mahasiswa memilih jawaban
  var form = document.getElementById('assessmentForm');
  if (form) {
    form.addEventListener('change', function (event) {
      if (!event.target.matches('input[type="radio"]')) return;
      var card = event.target.closest('.sp-question-card');
      if (card) {
        card.classList.remove('is-unanswered');
        var note = card.querySelector('.sp-unanswered-note');
        if (note) note.remove();
      }
      var summary = document.getElementById('sp-unanswered-count');
      if (summary) {
        var remaining = Array.from(document.querySelectorAll('.sp-question-card')).filter(function (c) {
          var rs = c.querySelectorAll('input[type="radio"]');
          return rs.length && !Array.from(rs).some(function (r) { return r.checked; });
        }).length;
        if (remaining === 0) {
          summary.remove();
        } else {
          summary.textContent = 'Masih ada ' + remaining + ' soal yang belum dijawab — sudah ditandai merah.';
        }
      }
    });
  }
})();
