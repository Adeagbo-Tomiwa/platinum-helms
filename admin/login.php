<?php session_start(); ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login - Platinum Helms</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded shadow w-full max-w-sm">
    <h1 class="text-xl font-bold mb-4 text-center">Admin Login</h1>
    <form id="loginForm" class="space-y-3">
      <input name="email" type="email" required placeholder="Email" class="w-full border px-3 py-2 rounded">
      <input name="password" type="password" required placeholder="Password" class="w-full border px-3 py-2 rounded">
      <button class="w-full bg-[#0A174E] text-white py-2 rounded font-semibold" type="submit">Sign In</button>
    </form>
    <p id="msg" class="text-center mt-3 text-sm text-red-600 hidden"></p>
  </div>

  <script>
  document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const payload = {
      email: form.email.value,
      password: form.password.value
    };
    const res = await fetch('../api/auth.php?action=login', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    const msg = document.getElementById('msg');
    if (data.ok) {
      location.href = 'dashboard.php';
    } else {
      msg.textContent = data.error || 'Login failed';
      msg.classList.remove('hidden');
    }
  });
  </script>
</body>
</html>
