<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../api/db.php';

// If not logged in, redirect
if (!isset($_SESSION['admin_id'])) {
  header('Location: ../login.php');
  exit;
}

// Always verify role from DB if missing or stale
if (empty($_SESSION['admin_role'])) {
  $stmt = $pdo->prepare("SELECT role, name FROM admins WHERE id = ?");
  $stmt->execute([$_SESSION['admin_id']]);
  $admin = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($admin) {
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_role'] = $admin['role'];
  } else {
    // invalid session, force logout
    session_destroy();
    header('Location: ../login.php');
    exit;
  }
}

$adminName = htmlspecialchars($_SESSION['admin_name'] ?? '');
$adminRole = htmlspecialchars($_SESSION['admin_role'] ?? 'staff');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= $pageTitle ?? 'Admin Dashboard — Platinum Helms' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --brand-900: #0A174E;
      --brand-500: #F5D042;
      --muted: #6b7280;
      --font-sans: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    body { font-family: var(--font-sans); }
  </style>
</head>
<body class="bg-slate-50 min-h-screen">
  <div class="min-h-screen md:flex">
