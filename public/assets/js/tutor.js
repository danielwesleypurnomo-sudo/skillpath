/* Pathy AI tutor chat (halaman materi):
   - Anti-XSS (HTML-escaped sebelum format bold/italic)
   - Adaptif light/dark mode (.sp-tutor-bubble-pathy)
   - Quick prompt chips + riwayat sementara per materi di sessionStorage
   - CSRF header X-CSRF-TOKEN + fail-silent pesan ramah */
(function () {
  'use strict';
  const form = document.getElementById('tutorForm');
  const log = document.getElementById('tutorLog');
  const input = document.getElementById('tutorQuestion');
  const sendBtn = document.getElementById('tutorSend');
  const clearBtn = document.getElementById('tutorClear');
  if (!form || !log || !input || !sendBtn) return;

  const lessonCode = form.getAttribute('data-lesson-code') || 'default';
  const storageKey = 'skillpath_pathy_chat_' + lessonCode;
  const welcomeHtml = log.innerHTML;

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

  function loadHistory() {
    try {
      const parsed = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
      return Array.isArray(parsed) ? parsed : [];
    } catch (_) {
      return [];
    }
  }

  function saveHistory(items) {
    try {
      sessionStorage.setItem(storageKey, JSON.stringify(items.slice(-20)));
    } catch (_) {}
  }

  function appendHistory(who, text) {
    const items = loadHistory();
    items.push({ who, text });
    saveHistory(items);
  }

  function bubble(text, who, persist) {
    const wrap = document.createElement('div');
    const bubbleEl = document.createElement('div');
    if (who === 'user') {
      wrap.className = 'd-flex justify-content-end';
      bubbleEl.className = 'small rounded-3 p-2 px-3';
      bubbleEl.style.cssText = 'background:#2563EB;color:#fff;max-width:85%;';
      bubbleEl.textContent = text;
    } else {
      wrap.className = 'd-flex justify-content-start';
      bubbleEl.className = 'small rounded-3 p-2 px-3 sp-tutor-bubble-pathy';
      bubbleEl.innerHTML = formatSafeMarkdown(text);
    }
    wrap.appendChild(bubbleEl);
    log.appendChild(wrap);
    log.scrollTop = log.scrollHeight;
    if (persist) appendHistory(who, text);
    return bubbleEl;
  }

  function typing() {
    const wrap = document.createElement('div');
    wrap.className = 'd-flex justify-content-start';
    wrap.id = 'tutorTyping';
    wrap.innerHTML = '<div class="small rounded-3 p-2 px-3 sp-tutor-bubble-pathy opacity-75">Pathy sedang menulis…</div>';
    log.appendChild(wrap);
    log.scrollTop = log.scrollHeight;
  }

  function stopTyping() {
    document.getElementById('tutorTyping')?.remove();
  }

  // Pulihkan riwayat chat sesi ini untuk materi aktif
  loadHistory().forEach((item) => {
    if (item && typeof item.text === 'string' && (item.who === 'user' || item.who === 'pathy')) {
      bubble(item.text, item.who, false);
    }
  });

  if (clearBtn) {
    clearBtn.addEventListener('click', function () {
      try { sessionStorage.removeItem(storageKey); } catch (_) {}
      log.innerHTML = welcomeHtml;
    });
  }

  document.querySelectorAll('[data-tutor-prompt]').forEach((chip) => {
    chip.addEventListener('click', function () {
      if (busy) return;
      input.value = chip.getAttribute('data-tutor-prompt') || '';
      form.requestSubmit();
    });
  });

  let busy = false;
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    if (busy) return;
    const question = input.value.trim();
    if (!question) return;

    busy = true;
    sendBtn.disabled = true;
    input.value = '';
    bubble(question, 'user', true);
    typing();

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const headers = {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      };
      if (csrfToken) headers['X-CSRF-TOKEN'] = csrfToken;

      const resp = await fetch(form.getAttribute('data-url'), {
        method: 'POST',
        headers,
        body: JSON.stringify({ question }),
        credentials: 'same-origin'
      });
      const data = await resp.json().catch(() => ({ ok: false, message: '' }));
      stopTyping();
      if (data.ok) {
        bubble(data.answer, 'pathy', true);
      } else if (resp.status === 419) {
        bubble('Sesi halaman sudah kedaluwarsa. Muat ulang halaman ini lalu coba tanya lagi ya.', 'pathy', false);
      } else if (resp.status === 429) {
        bubble('Satu per satu, ya! Tunggu sebentar lalu coba lagi.', 'pathy', false);
      } else {
        bubble(data.message || 'Pathy sedang tidak tersedia, coba beberapa saat lagi ya.', 'pathy', false);
      }
    } catch (error) {
      stopTyping();
      bubble('Koneksi terputus. Periksa jaringan, lalu coba lagi.', 'pathy', false);
    } finally {
      busy = false;
      sendBtn.disabled = false;
      input.focus();
    }
  });
})();
