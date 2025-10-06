'use strict';

async function getCsrfToken() {
  try {
    const res = await fetch('/csrf-token', { credentials: 'same-origin' });
    if (!res.ok) throw new Error('csrf');
    const { token } = await res.json();
    return token;
  } catch {
    return null;
  }
}

function showErrors(containerId, listId, errors) {
  const c = document.getElementById(containerId);
  const ul = document.getElementById(listId);
  if (!c || !ul) return;
  ul.innerHTML = '';
  const arr = Array.isArray(errors) ? errors : (errors ? Object.values(errors).flat() : ['Something went wrong']);
  arr.forEach(msg => {
    const li = document.createElement('li');
    li.textContent = msg;
    ul.appendChild(li);
  });
  c.classList.remove('d-none');
}

function hideErrors(containerId) {
  const c = document.getElementById(containerId);
  if (c) c.classList.add('d-none');
}

// Login form handler
(function initLogin() {
  const form = document.getElementById('loginForm');
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideErrors('loginErrors');
    const token = await getCsrfToken();
    try {
      const res = await fetch('/login', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': token || ''
        },
        body: JSON.stringify({
          user_id: document.getElementById('user_id').value.trim(),
          password: document.getElementById('password').value
        })
      });
      const data = await res.json().catch(() => ({ message: 'Request failed. Please try again.' }));
      if (res.ok) {
        window.location.href = (data && data.redirect) ? data.redirect : '/admin';
      } else {
        const errs = (data && data.errors) ? Object.values(data.errors).flat() : [data.message || 'Login failed.'];
        showErrors('loginErrors', 'loginErrorsList', errs);
      }
    } catch (err) {
      showErrors('loginErrors', 'loginErrorsList', ['Network error. Please try again.']);
    }
  });
})();

// Register form handler
(function initRegister() {
  const form = document.getElementById('registerForm');
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideErrors('regErrors');
    const success = document.getElementById('regSuccess');
    if (success) { success.classList.add('d-none'); success.textContent = ''; }
    const token = await getCsrfToken();
    try {
      const payload = {
        user_id: document.getElementById('user_id').value.trim(),
        firstname: document.getElementById('firstname').value.trim(),
        lastname: document.getElementById('lastname').value.trim(),
        email: document.getElementById('email').value.trim(),
        password: document.getElementById('password').value
      };
      const res = await fetch('/register', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': token || ''
        },
        body: JSON.stringify(payload)
      });
      const data = await res.json().catch(() => ({ message: 'Request failed. Please try again.' }));
      if (res.ok) {
        if (success) { success.textContent = data.message || 'Admin registered successfully.'; success.classList.remove('d-none'); }
        form.reset();
      } else {
        const errs = (data && data.errors) ? Object.values(data.errors).flat() : [data.message || 'Registration failed.'];
        showErrors('regErrors', 'regErrorsList', errs);
      }
    } catch (err) {
      showErrors('regErrors', 'regErrorsList', ['Network error. Please try again.']);
    }
  });
})();
