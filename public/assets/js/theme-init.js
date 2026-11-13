/**
 * SkillPath shared theme preference. Load in <head> before styles.css on every page.
 * Saves preference across public, user and admin pages within the same origin.
 * Works independently of jQuery and Bootstrap loading.
 */
(function () {
  'use strict';
  var storageKey = 'skillpath-theme';
  function normalize(value) { return value === 'dark' ? 'dark' : 'light'; }
  function savedTheme() {
    try { return normalize(window.localStorage.getItem(storageKey)); }
    catch (error) { return 'light'; }
  }
  function updateControls(theme) {
    var buttons = document.querySelectorAll('[data-theme-toggle]');
    for (var i = 0; i < buttons.length; i += 1) {
      buttons[i].setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      buttons[i].setAttribute('aria-label', theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
      buttons[i].setAttribute('title', theme === 'dark' ? 'Mode terang' : 'Mode gelap');
    }
  }
  function applyTheme(value, persist) {
    var theme = normalize(value);
    document.documentElement.setAttribute('data-bs-theme', theme);
    var meta = document.getElementById('themeColorMeta');
    if (meta) meta.setAttribute('content', theme === 'dark' ? '#07111F' : '#F8FAFC');
    updateControls(theme);
    if (persist) {
      try { window.localStorage.setItem(storageKey, theme); }
      catch (error) { /* Storage can be blocked in private browsing. */ }
    }
  }
  // Restore before CSS loads, preventing a white flash during navigation.
  applyTheme(savedTheme(), false);
  document.addEventListener('DOMContentLoaded', function () {
    updateControls(document.documentElement.getAttribute('data-bs-theme'));
  });
  document.addEventListener('click', function (event) {
    var button = event.target.closest ? event.target.closest('[data-theme-toggle]') : null;
    if (!button) return;
    event.preventDefault();
    var nextTheme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    applyTheme(nextTheme, true);
  });
  window.addEventListener('storage', function (event) {
    if (event.key === storageKey) applyTheme(event.newValue, false);
  });
}());
