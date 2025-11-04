<header class="flex items-center justify-between bg-white border-b px-4 py-3 sticky top-0 z-30 mb-5">
  <div class="flex items-center gap-4">
    <button id="mobileMenuBtn" class="md:hidden p-2 rounded hover:bg-slate-100">☰</button>
    <div>
      <h2 class="text-lg font-semibold">Welcome back, <?= $adminName ?></h2>
      <p class="text-xs text-gray-500">Role: <span class="font-medium"><?= $adminRole ?></span></p>
    </div>
  </div>
  <button id="logoutBtn" class="px-3 py-1 rounded bg-[var(--brand-500)] text-[var(--brand-900)] font-semibold">Logout</button>
</header>
