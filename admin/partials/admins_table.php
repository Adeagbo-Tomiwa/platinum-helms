<!-- Admins Table + Modals -->
<div class="bg-white p-4 rounded shadow-sm">
  <div class="flex items-center justify-between mb-4">
    <h3 class="text-lg font-semibold">Admins</h3>
    <div class="text-sm text-gray-500">Manage administrators and roles</div>
  </div>

  <div class="overflow-x-auto">
    <table class="min-w-full text-sm" id="adminsTable">
      <thead class="text-left text-xs text-gray-500 uppercase">
        <tr>
          <th class="px-3 py-2">#</th>
          <th class="px-3 py-2">Name</th>
          <th class="px-3 py-2">Email</th>
          <th class="px-3 py-2">Role</th>
          <th class="px-3 py-2">Created</th>
          <th class="px-3 py-2">Actions</th>
        </tr>
      </thead>
      <tbody id="adminsBody" class="divide-y"></tbody>
    </table>
  </div>
</div>

<!-- Modals for Create & Edit Admin -->
<?php include __DIR__ . '/../includes/admin_modals.php'; ?>
