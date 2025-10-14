'use strict';

async function getCsrfToken() {
  const r = await fetch('/csrf-token', { credentials: 'same-origin' });
  const { token } = await r.json();
  return token;
}

async function api(path, options = {}) {
  const token = await getCsrfToken();
  const res = await fetch(path, {
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
    ...options
  });
  // If we were redirected to login or got unauthorized/expired
  if (res.redirected && res.url.includes('/login')) {
    window.location.href = '/login';
    return {};
  }
  if (res.status === 401 || res.status === 419) {
    window.location.href = '/login';
    return {};
  }
  // Try parse JSON safely
  const text = await res.text();
  try {
    return JSON.parse(text);
  } catch (e) {
    // Non-JSON (maybe HTML error); return empty object
    console.warn('Non-JSON response from', path, res.status);
    return {};
  }
}
