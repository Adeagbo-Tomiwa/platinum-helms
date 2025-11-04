<?php
// ============================================================
// Platinum Helms — Admin Management API
// ============================================================
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

// Ensure user is logged in
if (!isset($_SESSION['admin_id'])) {
  http_response_code(403);
  echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
  exit;
}

$adminRole = $_SESSION['admin_role'] ?? 'staff';
$method = $_SERVER['REQUEST_METHOD'];

// ============================================================
// GET — Fetch all admins
// ============================================================
if ($method === 'GET') {
  try {
    $stmt = $pdo->query("SELECT id, name, email, role, created_at FROM admins ORDER BY id DESC");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['ok' => true, 'data' => $admins]);
  } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
  }
  exit;
}

// ============================================================
// POST — Create new admin (Super Admins only)
// ============================================================
if ($method === 'POST') {
  if ($adminRole !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Permission denied — only Super Admins can create admins']);
    exit;
  }

  $data = json_decode(file_get_contents('php://input'), true);
  $name = trim($data['name'] ?? '');
  $email = trim($data['email'] ?? '');
  $password = trim($data['password'] ?? '');
  $role = trim($data['role'] ?? 'staff');

  if ($name === '' || $email === '' || $password === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'All fields are required']);
    exit;
  }

  // Validate role
  if (!in_array($role, ['super', 'staff'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid role']);
    exit;
  }

  // Check if email exists
  $check = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
  $check->execute([$email]);
  if ($check->fetch()) {
    http_response_code(409);
    echo json_encode(['ok' => false, 'error' => 'Email already exists']);
    exit;
  }

  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("INSERT INTO admins (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
  $stmt->execute([$name, $email, $hash, $role]);

  echo json_encode(['ok' => true, 'message' => 'Admin created successfully']);
  exit;
}

// ============================================================
// PUT — Update admin details
// ============================================================
if ($method === 'PUT') {
  $data = json_decode(file_get_contents('php://input'), true);
  $id = (int)($data['id'] ?? 0);
  $name = trim($data['name'] ?? '');
  $email = trim($data['email'] ?? '');
  $password = trim($data['password'] ?? '');
  $role = trim($data['role'] ?? '');

  if (!$id || $name === '' || $email === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Name, email, and ID are required']);
    exit;
  }

  // Prevent non-super admins from changing roles or others
  if ($adminRole !== 'super' && $_SESSION['admin_id'] !== $id) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Permission denied']);
    exit;
  }

  $fields = ['name' => $name, 'email' => $email];
  if ($password !== '') {
    $fields['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
  }
  if ($adminRole === 'super' && in_array($role, ['super', 'staff'])) {
    $fields['role'] = $role;
  }

  $setPart = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($fields)));
  $stmt = $pdo->prepare("UPDATE admins SET $setPart WHERE id = :id");
  $fields['id'] = $id;
  $stmt->execute($fields);

  echo json_encode(['ok' => true, 'message' => 'Admin updated successfully']);
  exit;
}

// ============================================================
// DELETE — Delete admin (Super Admins only)
// ============================================================
if ($method === 'DELETE') {
  if ($adminRole !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Permission denied — only Super Admins can delete']);
    exit;
  }

  $data = json_decode(file_get_contents('php://input'), true);
  $id = (int)($data['id'] ?? 0);

  if (!$id) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Admin ID required']);
    exit;
  }

  // Prevent deleting yourself
  if ($_SESSION['admin_id'] == $id) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'You cannot delete your own account']);
    exit;
  }

  $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
  $stmt->execute([$id]);

  echo json_encode(['ok' => true, 'message' => 'Admin deleted successfully']);
  exit;
}

// ============================================================
// Fallback — Method not allowed
// ============================================================
http_response_code(405);
echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
exit;
