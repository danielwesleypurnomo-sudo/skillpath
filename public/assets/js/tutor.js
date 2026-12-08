/* V3.1 — Pathy AI tutor chat (halaman materi).
   Prinsip: fail-silent (API gagal → pesan ramah), jawaban dirender pakai textContent (anti-XSS),
   log percakapan hanya di browser (tidak ada tabel chat). */
(function () {
  'use strict';
  const form = document.getElementById('tutorForm');
  const log = document.getElementById('tutorLog');
  const input = document.getElementById('tutorQuestion');
  const sendBtn = document.getElementById('tutorSend');
  if (!form || !log || !input || !sendBtn) return;

  function formatSafeMarkdown(text) {
    const escaped = String(text ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
    return escaped
      .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
      .replace(/\*([^*\n]+?)\*/g, '<em>$1</em>')
      .replace(/\n/g, '<br>');
  }

  function bubble(text, who) {
    const wrap = document.createElement('div');
    const bubbleEl = document.createElement('div');
    if (who === 'user') {
      wrap.className = 'd-flex justify-content-end';
      bubbleEl.className = 'small rounded-3 p-2 px-3';
      bubbleEl.style.cssText = 'background:#2563EB;color:#fff;max-width:85%;';
      bubbleEl.textContent = text; // textContent = anti-XSS (escape otomatis)
    } else {
      wrap.className = 'd-flex justify-content-start';
      bubbleEl.className = 'small rounded-3 p-2 px-3 border';
      bubbleEl.style.cssText = 'background:#fbfdff;color:#1e293b;max-width:92%;';
      bubbleEl.innerHTML = formatSafeMarkdown(text); // HTML-escaped dulu sebelum bold/italic aman
    }
    wrap.appendChild(bubbleEl);
    log.appendChild(wrap);
    log.scrollTop = log.scrollHeight;
    return bubbleEl;
  }

  function typing() {
    const wrap = document.createElement('div');
    wrap.className = 'd-flex justify-content-start';
    wrap.id = 'tutorTyping';
    wrap.innerHTML = '<div class="small rounded-3 p-2 px-3 border text-secondary" style="background:#fbfdff;">Pathy sedang menulis…</div>';
    log.appendChild(wrap);
    log.scrollTop = log.scrollHeight;
  }

  function stopTyping() {
    document.getElementById('tutorTyping')?.remove();
  }

  let busy = false;
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    if (busy) return;
    const question = input.value.trim();
    if (!question) return;

    busy = true;
    sendBtn.disabled = true;
    input.value = '';
    bubble(question, 'user');
    typing();

    try {
      const resp = await fetch(form.getAttribute('data-url'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        body: JSON.stringify({ question }),
        credentials: 'same-origin'
      });
      const data = await resp.json().catch(() => ({ok: false, message: 'Terlalu banyak pertanyaan. Tunggu sebentar, ya.'}));
      stopTyping();
      if (data.ok) {
        bubble(data.answer, 'pathy');
      } else if (resp.status === 429) {
        bubble('Satu per satu, ya! Tunggu sebentar lalu coba lagi.', 'pathy');
      } else {
        bubble(data.message || 'Pathy sedang tidak tersedia, coba beberapa saat lagi ya.', 'pathy');
      }
    } catch (error) {
      stopTyping();
      bubble('Koneksi terputus. Periksa jaringan, lalu coba lagi.', 'pathy');
    } finally {
      busy = false;
      sendBtn.disabled = false;
      input.focus();
    }
  });
})();
