<!-- Modal: Create Admin -->
<div id="adminModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h3 class="text-lg font-bold mb-4">Register New Admin</h3>
    <form id="adminForm" class="space-y-3">
      <input name="name" type="text" required placeholder="Full name" class="w-full border px-3 py-2 rounded" />
      <input name="email" type="email" required placeholder="Email address" class="w-full border px-3 py-2 rounded" />
      <input name="password" type="password" required placeholder="Password" class="w-full border px-3 py-2 rounded" />
      <div>
        <label class="block text-sm text-gray-600 mb-1">Role</label>
        <select name="role" class="w-full border px-3 py-2 rounded">
          <option value="staff">Staff</option>
          <option value="super">Super</option>
        </select>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" id="cancelAdmin" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-[var(--brand-900)] text-white rounded">Create Admin</button>
      </div>
    </form>
    <p id="adminMsg" class="mt-3 text-sm text-center hidden"></p>
  </div>
</div>

<!-- Modal: Edit Admin -->
<div id="editModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
  <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
    <h3 class="text-lg font-bold mb-4">Edit Admin</h3>
    <form id="editForm" class="space-y-3">
      <input name="id" type="hidden" />
      <input name="name" type="text" required placeholder="Full name" class="w-full border px-3 py-2 rounded" />
      <input name="email" type="email" required placeholder="Email address" class="w-full border px-3 py-2 rounded" />
      <input name="password" type="password" placeholder="(leave blank to keep current password)" class="w-full border px-3 py-2 rounded" />
      <div>
        <label class="block text-sm text-gray-600 mb-1">Role</label>
        <select name="role" class="w-full border px-3 py-2 rounded">
          <option value="staff">Staff</option>
          <option value="super">Super</option>
        </select>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" id="cancelEdit" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-[var(--brand-900)] text-white rounded">Save Changes</button>
      </div>
    </form>
    <p id="editMsg" class="mt-3 text-sm text-center hidden"></p>
  </div>
</div>
