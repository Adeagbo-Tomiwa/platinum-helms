<?php
$pageTitle = "Manage Car Categories — Platinum Helms";
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="p-6 flex-1">
  <?php include __DIR__ . '/includes/topnav.php'; ?>

  <div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-semibold">Manage Car Categories</h2>
    <?php if ($adminRole === 'super'): ?>
      <button id="addCategoryBtn" class="px-3 py-2 bg-[var(--brand-500)] text-[var(--brand-900)] rounded font-semibold">
        + Add Category
      </button>
    <?php endif; ?>
  </div>

  <div class="bg-white p-4 rounded shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm" id="categoriesTable">
      <thead class="text-left text-xs text-gray-500 uppercase">
        <tr>
          <th class="px-3 py-2">#</th>
          <th class="px-3 py-2">Name</th>
          <th class="px-3 py-2">Description</th>
          <th class="px-3 py-2">Created</th>
          <th class="px-3 py-2">Actions</th>
        </tr>
      </thead>
      <tbody id="categoriesBody" class="divide-y"></tbody>
    </table>
  </div>
</main>

<!-- Modal: Add/Edit Category -->
<div id="categoryModal" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h3 class="text-lg font-bold mb-4" id="categoryModalTitle">Add Category</h3>
    <form id="categoryForm" class="space-y-3">
      <input type="hidden" name="id" />
      <input name="name" required placeholder="Category name" class="w-full border px-3 py-2 rounded" />
      <textarea name="description" placeholder="Description" class="w-full border px-3 py-2 rounded"></textarea>
      <div class="flex justify-end gap-2">
        <button type="button" id="cancelCategory" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-[var(--brand-900)] text-white rounded">Save</button>
      </div>
    </form>
    <p id="catMsg" class="mt-3 text-sm text-center hidden"></p>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script>window.isSuper = <?= json_encode($adminRole === 'super') ?>;</script>

<script>
// Elements
const modal = document.getElementById('categoryModal');
const form = document.getElementById('categoryForm');
const addBtn = document.getElementById('addCategoryBtn');
const cancelBtn = document.getElementById('cancelCategory');
const body = document.getElementById('categoriesBody');
const msg = document.getElementById('catMsg');

// Open modal
if (addBtn) {
  addBtn.addEventListener('click', () => {
    form.reset();
    form.id.value = '';
    document.getElementById('categoryModalTitle').textContent = 'Add Category';
    modal.classList.remove('hidden');
  });
}

// Close modal
cancelBtn.addEventListener('click', () => modal.classList.add('hidden'));

// Load categories
async function loadCategories() {
  const res = await fetch('../api/categories.php');
  const json = await res.json();
  body.innerHTML = '';
  if (!json.ok) {
    body.innerHTML = `<tr><td colspan="5" class="px-3 py-4 text-center text-red-600">${json.error}</td></tr>`;
    return;
  }

  json.data.forEach((cat, i) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="px-3 py-2">${i + 1}</td>
      <td class="px-3 py-2 font-semibold">${cat.name}</td>
      <td class="px-3 py-2 text-gray-600">${cat.description || '-'}</td>
      <td class="px-3 py-2 text-gray-500">${new Date(cat.created_at).toLocaleDateString()}</td>
      <td class="px-3 py-2">
        <div class="flex items-center gap-2">
          <button data-id="${cat.id}" class="editBtn px-2 py-1 bg-slate-100 rounded text-sm">Edit</button>
          ${window.isSuper ? `<button data-id="${cat.id}" class="deleteBtn px-2 py-1 bg-red-50 text-red-600 rounded text-sm">Delete</button>` : ''}
        </div>
      </td>`;
    body.appendChild(tr);
  });

  // Edit button
  document.querySelectorAll('.editBtn').forEach(btn => {
    btn.onclick = () => {
      const cat = json.data.find(x => x.id == btn.dataset.id);
      form.id.value = cat.id;
      form.name.value = cat.name;
      form.description.value = cat.description;
      document.getElementById('categoryModalTitle').textContent = 'Edit Category';
      modal.classList.remove('hidden');
    };
  });

  // Delete button
  document.querySelectorAll('.deleteBtn').forEach(btn => {
    btn.onclick = async () => {
      if (!confirm('Delete this category?')) return;
      const res = await fetch('../api/categories.php', {
        method: 'DELETE',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: btn.dataset.id})
      });
      const json = await res.json();
      if (json.ok) loadCategories();
      else alert(json.error);
    };
  });
}

// Save category (create/update)
form.onsubmit = async e => {
  e.preventDefault();
  const data = {
    id: form.id.value || null,
    name: form.name.value.trim(),
    description: form.description.value.trim()
  };

  const method = data.id ? 'PUT' : 'POST';
  const res = await fetch('../api/categories.php', {
    method,
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(data)
  });
  const json = await res.json();

  msg.classList.remove('hidden');
  if (json.ok) {
    msg.textContent = json.message;
    msg.className = 'mt-3 text-sm text-green-600 text-center';
    setTimeout(() => { modal.classList.add('hidden'); msg.classList.add('hidden'); loadCategories(); }, 800);
  } else {
    msg.textContent = json.error || 'Error';
    msg.className = 'mt-3 text-sm text-red-600 text-center';
  }
};

loadCategories();
</script>
