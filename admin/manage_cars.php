<?php
$pageTitle = "Manage Cars — Platinum Helms";
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="p-6 flex-1">
  <?php include __DIR__ . '/includes/topnav.php'; ?>
  
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-semibold">Manage Cars</h2>
    <?php if ($adminRole === 'super'): ?>
      <button id="addCarBtn" class="px-3 py-2 bg-[var(--brand-500)] text-[var(--brand-900)] rounded font-semibold">
        + Add Car
      </button>
    <?php endif; ?>
  </div>

  <div class="bg-white p-4 rounded shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm" id="carsTable">
      <thead class="text-left text-xs text-gray-500 uppercase">
        <tr>
          <th class="px-3 py-2">#</th>
          <th class="px-3 py-2">Category</th>
          <th class="px-3 py-2">VIN</th>
          <th class="px-3 py-2">Make</th>
          <th class="px-3 py-2">Model</th>
          <th class="px-3 py-2">Price</th>
          <th class="px-3 py-2">Images</th>
          <th class="px-3 py-2">Actions</th>
        </tr>
      </thead>
      <tbody id="carsBody" class="divide-y"></tbody>
    </table>
  </div>
</main>

<!-- Modal: Add/Edit Car -->
<div id="carModal" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-xl">
    <h3 class="text-lg font-bold mb-4" id="carModalTitle">Add Car</h3>
    <form id="carForm" enctype="multipart/form-data" class="space-y-3">
      <input type="hidden" name="id" />
      <div class="grid grid-cols-2 gap-3">
        <input name="vin" required placeholder="VIN" class="border px-3 py-2 rounded" />
        <input name="make" required placeholder="Make" class="border px-3 py-2 rounded" />
        <input name="model" required placeholder="Model" class="border px-3 py-2 rounded" />
        <input name="year" type="number" required placeholder="Year" class="border px-3 py-2 rounded" />
        <input name="price" type="number" required placeholder="Price" class="border px-3 py-2 rounded" />
        <input name="color" placeholder="Color" class="border px-3 py-2 rounded" />
      </div>

      <!-- ✅ Category dropdown -->
      <div>
        <label class="block text-sm font-medium mb-1">Category</label>
        <select name="category_id" id="carCategory" class="border px-3 py-2 rounded w-full">
          <option value="">Loading categories...</option>
        </select>
      </div>

      <textarea name="description" rows="3" placeholder="Description" class="w-full border px-3 py-2 rounded"></textarea>

      <!-- Multi Image Upload -->
      <div>
        <label class="block text-sm font-medium mb-1">Upload Images</label>
        <input type="file" name="images[]" id="carImages" multiple accept="image/*" class="border px-3 py-2 rounded w-full" />
        <div id="imagePreview" class="mt-3 grid grid-cols-3 gap-2"></div>
      </div>

      <div class="flex justify-end gap-2 mt-4">
        <button type="button" id="cancelCar" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-[var(--brand-900)] text-white rounded">Save</button>
      </div>
    </form>
    <p id="carMsg" class="mt-3 text-sm text-center hidden"></p>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script>window.isSuper = <?= json_encode($adminRole === 'super') ?>;</script>
<script src="../admin/assets/js/manage_cars.js"></script>

<script>
// 🔄 Load categories from API dynamically
async function loadCarCategories() {
  const select = document.getElementById('carCategory');
  try {
    const res = await fetch('../api/categories.php');
    const json = await res.json();
    if (!json.ok) {
      select.innerHTML = `<option value="">Failed to load categories</option>`;
      return;
    }
    const options = json.data.map(cat => `<option value="${cat.id}">${cat.name}</option>`).join('');
    select.innerHTML = `<option value="">Select Category</option>` + options;
  } catch (err) {
    select.innerHTML = `<option value="">Error loading categories</option>`;
  }
}

// 🟡 When modal opens, load categories
const addCarBtn = document.getElementById('addCarBtn');
const carModal = document.getElementById('carModal');
const cancelCar = document.getElementById('cancelCar');

if (addCarBtn) {
  addCarBtn.addEventListener('click', () => {
    document.getElementById('carModalTitle').textContent = 'Add Car';
    document.getElementById('carForm').reset();
    loadCarCategories();
    carModal.classList.remove('hidden');
  });
}
cancelCar.addEventListener('click', () => carModal.classList.add('hidden'));
</script>
