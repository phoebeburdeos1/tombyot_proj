'use strict';

(async function () {
  // Fetch admin info and counts
  try {
    const res = await fetch('/admin/overview.json', { credentials: 'same-origin' });
    if (res.ok) {
      const data = await res.json();
      const nameEl = document.getElementById('adminName');
      if (nameEl && data.admin) {
        const first = data.admin.firstname || '';
        const last = data.admin.lastname || '';
        nameEl.textContent = (first || last) ? `${first} ${last}`.trim() : '—';
      }
      const setVal = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.textContent = (val === null || val === undefined || val === '') ? '—' : val;
      };
      setVal('activeUsers', data.activeUsers);
      setVal('studentsCount', data.studentsCount);
      setVal('facultyCount', data.facultyCount);
      setVal('coursesCount', data.coursesCount);
      setVal('departmentsCount', data.departmentsCount);
    }
  } catch (e) {
    // ignore; UI will show dashes
  }

  // Logout: POST /logout with CSRF token
  const logoutBtn = document.getElementById('logoutBtn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', async (e) => {
      e.preventDefault();
      try {
        const tokenRes = await fetch('/csrf-token', { credentials: 'same-origin' });
        const { token } = await tokenRes.json();
        await fetch('/logout', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
          credentials: 'same-origin',
          body: JSON.stringify({})
        });
        window.location.href = '/login';
      } catch {}
    });
  }
})();
