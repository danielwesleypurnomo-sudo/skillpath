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
    if (progress) progress.textContent = answered + ' dari ' + questions.length + ' soal terjawab';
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
