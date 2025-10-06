// Fenkable auth helpers
// - Persist selected role across login/register pages via localStorage
// - Prevent double submissions and show a lightweight loading state

(function () {
  const STORAGE_KEY = 'fenkable.role';

  function saveRole(role) {
    try { localStorage.setItem(STORAGE_KEY, role); } catch (_) {}
  }

  function loadRole() {
    try { return localStorage.getItem(STORAGE_KEY) || ''; } catch (_) { return ''; }
  }

  function wireLoginForm() {
    const form = document.querySelector('form[action$="/login"], form[action*="login.attempt"]');
    if (!form) return;
    const roleSel = form.querySelector('select[name="role"]');
    const submitBtn = form.querySelector('button[type="submit"]');

    // Preselect saved role
    const saved = loadRole();
    if (roleSel && saved && !roleSel.value) {
      const opt = roleSel.querySelector(`option[value="${saved}"]`);
      if (opt) roleSel.value = saved;
    }

    roleSel && roleSel.addEventListener('change', () => saveRole(roleSel.value));

    form.addEventListener('submit', () => {
      submitBtn && (submitBtn.disabled = true);
      submitBtn && (submitBtn.dataset.originalText = submitBtn.innerText);
      submitBtn && (submitBtn.innerText = 'Signing in...');
    });
  }

  function wireRegisterForm() {
    const form = document.querySelector('form[action$="/register"], form[action*="register.store"]');
    if (!form) return;
    const roleRadios = form.querySelectorAll('input[name="role"][type="radio"]');
    const submitBtn = form.querySelector('button[type="submit"]');

    // Preselect saved role if none is selected
    const saved = loadRole();
    if (saved && !Array.from(roleRadios).some(r => r.checked)) {
      const match = Array.from(roleRadios).find(r => r.value === saved);
      if (match) match.checked = true;
    }

    roleRadios.forEach(r => r.addEventListener('change', () => saveRole(r.value)));

    form.addEventListener('submit', () => {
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

