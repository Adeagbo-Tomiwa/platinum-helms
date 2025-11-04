/* ============================================================
   Platinum Helms — Universal Admin JS
   ============================================================ */

// Helper: Escape HTML to prevent XSS



function escapeHtml(s) {
  if (!s) return '';
  return s.replace(/[&<>"']/g, (m) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
  }[m]));
}

// ---------------- Sidebar + Overlay ----------------
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const mobileMenuBtn = document.getElementById('mobileMenuBtn');

if (mobileMenuBtn && sidebar && overlay) {
  mobileMenuBtn.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
  });

  overlay.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
  });
}

// ---------------- Logout ----------------
const logoutBtn = document.getElementById('logoutBtn');
if (logoutBtn) {
  logoutBtn.addEventListener('click', async () => {
    await fetch('../api/auth.php?action=logout');
    location.href = 'login.php';
  });
}

// ---------------- Admin Table Controls ----------------
async function loadAdmins() {
  const tableBody = document.getElementById('adminsBody');
  const count = document.getElementById('countAdmins');
  if (!tableBody) return;

  try {
    const res = await fetch('../api/admins.php');
    const json = await res.json();

    if (!json.ok) {
      tableBody.innerHTML = `<tr><td colspan="6" class="px-3 py-4 text-center text-red-600">${json.error || 'Failed to load admins.'}</td></tr>`;
      return;
    }

    const admins = json.data;
    count.textContent = admins.length;
    tableBody.innerHTML = '';

    admins.forEach((a, idx) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="px-3 py-2">${idx + 1}</td>
        <td class="px-3 py-2 font-medium">${escapeHtml(a.name)}</td>
        <td class="px-3 py-2">${escapeHtml(a.email)}</td>
        <td class="px-3 py-2"><span class="inline-block px-2 py-1 rounded ${a.role === 'super' ? 'bg-yellow-100 text-yellow-800' : 'bg-slate-100 text-slate-800'} text-xs">${a.role}</span></td>
        <td class="px-3 py-2 text-sm text-gray-500">${new Date(a.created_at).toLocaleString()}</td>
        <td class="px-3 py-2">
          <div class="flex items-center gap-2">
            <button data-id="${a.id}" class="editBtn px-2 py-1 bg-slate-100 rounded text-sm">Edit</button>
            ${window.isSuper ? `<button data-id="${a.id}" class="deleteBtn px-2 py-1 bg-red-50 text-red-600 rounded text-sm">Delete</button>` : ''}
          </div>
        </td>
      `;
      tableBody.appendChild(tr);
    });

    attachAdminActions(admins);
  } catch (err) {
    console.error(err);
    tableBody.innerHTML = `<tr><td colspan="6" class="px-3 py-4 text-center text-red-600">Error loading admins.</td></tr>`;
  }
}

function attachAdminActions(admins) {
  // Edit Admin
  document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const id = btn.getAttribute('data-id');
      const admin = admins.find(x => String(x.id) === String(id));
      if (!admin) return;
      const f = document.getElementById('editForm');
      f.id.value = admin.id;
      f.name.value = admin.name;
      f.email.value = admin.email;
      f.role.value = admin.role;
      toggleModal('editModal', true);
    });
  });

  // Delete Admin
  document.querySelectorAll('.deleteBtn').forEach(btn => {
    btn.addEventListener('click', async () => {
      if (!confirm('Delete this admin? This action cannot be undone.')) return;
      const id = btn.getAttribute('data-id');
      const res = await fetch('../api/admins.php', {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
      });
      const json = await res.json();
      if (json.ok) {
        alert('Admin deleted successfully.');
        loadAdmins();
      } else {
        alert(json.error || 'Failed to delete admin.');
      }
    });
  });
}

// ---------------- Modal Controls ----------------
function toggleModal(id, show) {
  const modal = document.getElementById(id);
  if (!modal) return;
  if (show) {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  } else {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
}

// Create Admin
const addAdminBtn = document.getElementById('addAdminBtn');
const adminForm = document.getElementById('adminForm');
const cancelAdmin = document.getElementById('cancelAdmin');

if (addAdminBtn && adminForm && cancelAdmin) {
  addAdminBtn.addEventListener('click', () => {
    if (!window.isSuper) {
      alert('Only Super Admins can create new admins.');
      return;
    }
    toggleModal('adminModal', true);
  });

  cancelAdmin.addEventListener('click', () => toggleModal('adminModal', false));

  adminForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const f = e.target;
    const payload = {
      name: f.name.value.trim(),
      email: f.email.value.trim(),
      password: f.password.value,
      role: f.role.value
    };

    const res = await fetch('../api/admins.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const json = await res.json();
    const msg = document.getElementById('adminMsg');
    msg.classList.remove('hidden');

    if (json.ok) {
      msg.textContent = json.message || 'Admin created successfully.';
      msg.className = 'mt-3 text-sm text-green-600 text-center';
      f.reset();
      setTimeout(() => { toggleModal('adminModal', false); msg.classList.add('hidden'); loadAdmins(); }, 900);
    } else {
      msg.textContent = json.error || 'Error creating admin.';
      msg.className = 'mt-3 text-sm text-red-600 text-center';
    }
  });
}

// Edit Admin
const editForm = document.getElementById('editForm');
const cancelEdit = document.getElementById('cancelEdit');

if (editForm && cancelEdit) {
  cancelEdit.addEventListener('click', () => toggleModal('editModal', false));

  editForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const f = e.target;
    const payload = {
      id: f.id.value,
      name: f.name.value.trim(),
      email: f.email.value.trim(),
      password: f.password.value,
      role: window.isSuper ? f.role.value : undefined
    };

    const res = await fetch('../api/admins.php', {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const json = await res.json();
    const msg = document.getElementById('editMsg');
    msg.classList.remove('hidden');

    if (json.ok) {
      msg.textContent = json.message || 'Updated successfully.';
      msg.className = 'mt-3 text-sm text-green-600 text-center';
      setTimeout(() => { toggleModal('editModal', false); msg.classList.add('hidden'); loadAdmins(); }, 800);
    } else {
      msg.textContent = json.error || 'Error updating admin.';
      msg.className = 'mt-3 text-sm text-red-600 text-center';
    }
  });
}

// ---------------- Initialize ----------------
if (document.getElementById('adminsBody')) {
  loadAdmins();
}
