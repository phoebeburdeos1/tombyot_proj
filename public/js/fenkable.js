/******/ (() => { // webpackBootstrap
/*!**********************************!*\
  !*** ./resources/js/fenkable.js ***!
  \**********************************/
// Fenkable auth helpers
// - Persist selected role across login/register pages via localStorage
// - Prevent double submissions and show a lightweight loading state

(function () {
  var STORAGE_KEY = 'fenkable.role';
  function saveRole(role) {
    try {
      localStorage.setItem(STORAGE_KEY, role);
    } catch (_) {}
  }
  function loadRole() {
    try {
      return localStorage.getItem(STORAGE_KEY) || '';
    } catch (_) {
      return '';
    }
  }
  function wireLoginForm() {
    var form = document.querySelector('form[action$="/login"], form[action*="login.attempt"]');
    if (!form) return;
    var roleSel = form.querySelector('select[name="role"]');
    var submitBtn = form.querySelector('button[type="submit"]');

    // Preselect saved role
    var saved = loadRole();
    if (roleSel && saved && !roleSel.value) {
      var opt = roleSel.querySelector("option[value=\"".concat(saved, "\"]"));
      if (opt) roleSel.value = saved;
    }
    roleSel && roleSel.addEventListener('change', function () {
      return saveRole(roleSel.value);
    });
    form.addEventListener('submit', function () {
      submitBtn && (submitBtn.disabled = true);
      submitBtn && (submitBtn.dataset.originalText = submitBtn.innerText);
      submitBtn && (submitBtn.innerText = 'Signing in...');
    });
  }
  function wireRegisterForm() {
    var form = document.querySelector('form[action$="/register"], form[action*="register.store"]');
    if (!form) return;
    var roleRadios = form.querySelectorAll('input[name="role"][type="radio"]');
    var submitBtn = form.querySelector('button[type="submit"]');

    // Preselect saved role if none is selected
    var saved = loadRole();
    if (saved && !Array.from(roleRadios).some(function (r) {
      return r.checked;
    })) {
      var match = Array.from(roleRadios).find(function (r) {
        return r.value === saved;
      });
      if (match) match.checked = true;
    }
    roleRadios.forEach(function (r) {
      return r.addEventListener('change', function () {
        return saveRole(r.value);
      });
    });
    form.addEventListener('submit', function () {
      submitBtn && (submitBtn.disabled = true);
      submitBtn && (submitBtn.dataset.originalText = submitBtn.innerText);
      submitBtn && (submitBtn.innerText = 'Registering...');
    });
  }
  document.addEventListener('DOMContentLoaded', function () {
    wireLoginForm();
    wireRegisterForm();
  });
})();
/******/ })()
;