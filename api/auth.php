<?php
// api/auth.php
session_start();
header('Content-Type: application/json');
require_once __DIR__.'/db.php';

$action = $_GET['action'] ?? '';

// --- LOGIN ---
if ($action === 'login') {
  $input = json_decode(file_get_contents("php://input"), true);
  $email = trim($input['email'] ?? '');
  $password = $input['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
  $stmt->execute([$email]);
  $admin = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($admin && password_verify($password, $admin['password_hash'])) {
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_role'] = $admin['role']; // ✅ Add this line
    echo json_encode(['ok' => true, 'message' => 'Login successful']);
  } else {
    echo json_encode(['ok' => false, 'error' => 'Invalid credentials']);
  }
  exit;
}

// --- LOGOUT ---
if ($action === 'logout') {
  session_destroy();
  echo json_encode(['ok' => true]);
  exit;
}

// --- SESSION CHECK ---
if ($action === 'session') {
  if (isset($_SESSION['admin_id'])) {
    echo json_encode([
      'authenticated' => true,
      'admin' => ['id' => $_SESSION['admin_id'], 'name' => $_SESSION['admin_name']]
    ]);
  } else {
    echo json_encode(['authenticated' => false]);
  }
  exit;
}

http_response_code(400);
echo json_encode(['error' => 'Invalid action']);
