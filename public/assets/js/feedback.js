/* SkillPath Feedback System v2.6.5. All dynamic dialog/notice text uses textContent. */
(function () {
  'use strict';
  let confirmation = null;
  let region = null;
  let dialog = null;
  let loadingOverlay = null;
  const approvedForms = new WeakSet();
  const disabledButtons = new Set();
  let validating = false;

  function ready() {
    if (!region) {
      region = document.createElement('div');
      region.className = 'sp-feedback-region';
      region.setAttribute('aria-label', 'Pesan dari SkillPath');
      region.setAttribute('aria-live', 'polite');
      document.body.appendChild(region);
    }
    if (!dialog) {
      dialog = document.createElement('dialog');
      dialog.className = 'sp-feedback-dialog';
      dialog.setAttribute('aria-labelledby', 'spFeedbackTitle');
      dialog.setAttribute('aria-describedby', 'spFeedbackMessage');
      dialog.innerHTML = '<div class="sp-feedback-inner"><div class="sp-feedback-brand">SKILLPATH</div><div class="sp-feedback-symbol" aria-hidden="true"><span data-sp-feedback-icon>?</span></div><h2 class="sp-feedback-title" id="spFeedbackTitle"></h2><p class="sp-feedback-message" id="spFeedbackMessage"></p><div class="sp-feedback-actions"><button class="sp-feedback-btn" type="button" data-sp-cancel>Periksa Lagi</button><button class="sp-feedback-btn sp-feedback-btn-primary" type="button" data-sp-accept>Ya, Lanjutkan</button></div></div>';
      document.body.appendChild(dialog);
      dialog.querySelector('[data-sp-cancel]').addEventListener('click', () => dialog.close('cancel'));
      dialog.querySelector('[data-sp-accept]').addEventListener('click', () => dialog.close('accept'));
      dialog.addEventListener('close', () => {
        if (!confirmation) return;
        const pending = confirmation;
        confirmation = null;
        // Resolve using the dialog close result, not browser-native confirmation.
        pending.resolve(dialog.returnValue === 'accept');
        if (pending.focus && pending.focus.isConnected && dialog.returnValue !== 'accept') pending.focus.focus({preventScroll:true});
      });
      dialog.addEventListener('click', (event) => { if (event.target === dialog) dialog.close('cancel'); });
    }
    if (!loadingOverlay) {
      loadingOverlay = document.createElement('div');
      loadingOverlay.className = 'sp-loading-overlay';
      loadingOverlay.setAttribute('role', 'status');
      loadingOverlay.setAttribute('aria-live', 'assertive');
      loadingOverlay.hidden = true;
      loadingOverlay.innerHTML = '<div class="sp-loading-card"><div class="sp-feedback-brand mb-3">SKILLPATH</div><div class="sp-loading-spinner" aria-hidden="true"></div><h2 class="sp-loading-title" data-sp-loading-title>Memproses permintaan...</h2><p class="sp-loading-message" data-sp-loading-message>Mohon tunggu sebentar, jangan tutup halaman ini.</p></div>';
      document.body.appendChild(loadingOverlay);
    }
  }

  function showLoading(title, message) {
    ready();
    loadingOverlay.querySelector('[data-sp-loading-title]').textContent = String(title || 'Memproses permintaan...');
    loadingOverlay.querySelector('[data-sp-loading-message]').textContent = String(message || 'Mohon tunggu sebentar, sistem sedang menyimpan data.');
    loadingOverlay.hidden = false;
  }

  function hideLoading() {
    if (loadingOverlay) loadingOverlay.hidden = true;
    disabledButtons.forEach((btn) => { if (btn && btn.isConnected) btn.disabled = false; });
    disabledButtons.clear();
  }

  function confirmAction(message, options = {}) {
    ready();
    if (confirmation) return Promise.resolve(false);
    const title = options.title || (options.danger ? 'Hapus data ini?' : 'Konfirmasi Tindakan');
    const cancelLabel = options.cancelLabel || (options.danger ? 'Batal' : 'Periksa Lagi');
    const acceptLabel = options.acceptLabel || (options.danger ? 'Ya, Hapus' : 'Ya, Lanjutkan');
    dialog.dataset.intent = options.danger ? 'danger' : 'primary';
    dialog.querySelector('#spFeedbackTitle').textContent = title;
    dialog.querySelector('#spFeedbackMessage').textContent = String(message || 'Lanjutkan tindakan ini?');
    dialog.querySelector('[data-sp-cancel]').textContent = cancelLabel;
    dialog.querySelector('[data-sp-accept]').textContent = acceptLabel;
    dialog.querySelector('[data-sp-feedback-icon]').textContent = options.danger ? '!' : '?';
    const focus = document.activeElement;
    return new Promise((resolve) => {
      confirmation = { resolve, focus };
      try { dialog.showModal(); dialog.querySelector('[data-sp-cancel]').focus(); }
      catch (_) { confirmation = null; resolve(false); }
    });
  }

  function notify(message, type = 'info', duration) {
    ready();
    const kind = ({danger:'error',error:'error',warning:'warning',success:'success',info:'info'})[type] || 'info';
    const toast = document.createElement('div');
    toast.className = 'sp-feedback-toast';
    toast.dataset.type = kind;
    toast.setAttribute('role', kind === 'error' ? 'alert' : 'status');
    const icon = document.createElement('span');
    icon.className = 'sp-feedback-toast-icon';
    icon.setAttribute('aria-hidden', 'true');
    const symbol = document.createElement('span');
    symbol.textContent = ({success:'✓',error:'!',warning:'!',info:'i'}[kind]);
    icon.appendChild(symbol);
    const copy = document.createElement('div');
    copy.className = 'sp-feedback-toast-content';
    copy.textContent = String(message || '');
    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'sp-feedback-toast-close';
    close.setAttribute('aria-label','Tutup pesan');
    close.textContent = '×';
    toast.append(icon, copy, close);
    region.appendChild(toast);
    let timer;
    function dismiss() {
      if (toast.hasAttribute('data-leaving')) return;
      toast.setAttribute('data-leaving', '');
      window.setTimeout(() => toast.remove(), 180);
      window.clearTimeout(timer);
    }
    close.addEventListener('click', dismiss);
    timer = window.setTimeout(dismiss, duration ?? (kind === 'error' ? 9000 : 6000));
    return { dismiss };
  }

  // Confirms any opt-in server form (assessment submission, delete actions, etc.) and triggers loading overlay.
  document.addEventListener('submit', async function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.hasAttribute('data-sp-confirm')) {
      if (approvedForms.has(form)) {
        approvedForms.delete(form);
        if (form.hasAttribute('data-sp-loading')) {
          showLoading(form.dataset.spLoadingTitle || 'Memproses...', form.getAttribute('data-sp-loading'));
        }
        return;
      }
      event.preventDefault();
      if (form.dataset.spConfirmPending === '1') return;
      form.dataset.spConfirmPending = '1';
      const submitter = event.submitter || null;
      const danger = form.dataset.spConfirmIntent === 'danger';
      const ok = await confirmAction(form.getAttribute('data-sp-confirm'), {
        title: form.dataset.spConfirmTitle || (danger ? 'Hapus data ini?' : 'Kirim Jawaban?'),
        danger,
        cancelLabel: form.dataset.spConfirmCancel || (danger ? 'Batal' : 'Periksa Lagi'),
        acceptLabel: form.dataset.spConfirmAccept || (danger ? 'Ya, Hapus' : 'Ya, Kirim Jawaban')
      });
      delete form.dataset.spConfirmPending;
      if (!ok) return;
      if (form.hasAttribute('data-sp-loading')) {
        showLoading(form.dataset.spLoadingTitle || 'Memproses...', form.getAttribute('data-sp-loading'));
      }
      approvedForms.add(form);
      try { form.requestSubmit(submitter && submitter.form === form ? submitter : undefined); }
      catch (_) { hideLoading(); approvedForms.delete(form); notify('Tindakan belum dapat diproses. Coba lagi.', 'error'); }
      return;
    }

    if (form.hasAttribute('data-sp-loading')) {
      const submitBtn = event.submitter || form.querySelector('button[type="submit"], button:not([type])');
      if (submitBtn && !submitBtn.disabled) {
        disabledButtons.add(submitBtn);
        window.setTimeout(() => { submitBtn.disabled = true; }, 0);
      }
      showLoading(form.dataset.spLoadingTitle || 'Memproses...', form.getAttribute('data-sp-loading'));
    }
  }, true);

  window.addEventListener('pageshow', hideLoading);

  // Replace native browser constraint bubbles with SkillPath guidance.
  document.addEventListener('invalid', function (event) {
    event.preventDefault();
    if (validating) return;
    validating = true;
    window.setTimeout(() => { validating = false; }, 100);
    const field = event.target;
    const label = (field.labels && field.labels[0] ? field.labels[0].textContent : field.getAttribute('aria-label') || field.getAttribute('name') || 'kolom').replace(/\s+/g,' ').trim();
    let message = 'Periksa kembali ' + label + '.';
    if (field.validity.valueMissing) message = 'Lengkapi ' + label + ' terlebih dahulu.';
    else if (field.validity.typeMismatch) message = 'Format ' + label + ' belum sesuai.';
    else if (field.validity.customError) message = field.validationMessage || message;
    notify(message, 'warning', 6000);
    if (typeof field.focus === 'function') field.focus({preventScroll:false});
  }, true);

  function absorbServerFlash() {
    document.querySelectorAll('.sp-server-flash').forEach((element) => {
      const typeMatch = element.className.match(/\balert-(success|danger|warning|info)\b/);
      const type = typeMatch ? typeMatch[1] : 'info';
      const close = element.querySelector('.btn-close');
      if (close) close.remove();
      const message = element.textContent.trim();
      element.remove();
      if (message) notify(message, type);
    });
  }

  window.SkillPathFeedback = Object.freeze({
    confirm: confirmAction, notify,
    showLoading, hideLoading,
    success: (message) => notify(message, 'success'),
    error: (message) => notify(message, 'error'),
    warning: (message) => notify(message, 'warning'),
    info: (message) => notify(message, 'info')
  });
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', absorbServerFlash, {once:true});
  else absorbServerFlash();
})();
