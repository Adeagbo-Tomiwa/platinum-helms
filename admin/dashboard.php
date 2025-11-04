<?php
$pageTitle = "Admin Dashboard — Platinum Helms";
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="p-6 flex-1">
    <?php include __DIR__ . '/includes/topnav.php';?>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow-sm">
      <h3 class="text-sm text-gray-500">Total Admins</h3>
      <p id="countAdmins" class="text-2xl font-bold mt-2">—</p>
    </div>
    <div class="bg-white p-4 rounded shadow-sm">
      <h3 class="text-sm text-gray-500">Active Sessions</h3>
      <p class="text-2xl font-bold mt-2">—</p>
    </div>
    <div class="bg-white p-4 rounded shadow-sm">
      <h3 class="text-sm text-gray-500">Quick Action</h3>
      <div class="mt-2">
        <?php if ($adminRole === 'super'): ?>
          <button id="addAdminBtn" class="inline-flex items-center gap-2 px-3 py-2 bg-[var(--brand-500)] text-[var(--brand-900)] rounded font-semibold">+ Register Admin</button>
        <?php else: ?>
          <button disabled class="inline-flex items-center gap-2 px-3 py-2 bg-gray-200 text-gray-700 rounded font-semibold" title="Only Super Admins can create">+ Register Admin</button>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Your Admins Table + Modals code stays as-is -->
  <?php include __DIR__ . '/partials/admins_table.php'; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
