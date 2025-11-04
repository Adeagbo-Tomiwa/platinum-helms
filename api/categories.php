<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['admin_id'])) {
  http_response_code(403);
  echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
  exit;
}

$role = $_SESSION['admin_role'] ?? 'staff';
$method = $_SERVER['REQUEST_METHOD'];

// ✅ Helper to fetch all categories
function fetchCategories($pdo) {
  return $pdo->query("SELECT * FROM car_categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}

// ------------------ GET ------------------
if ($method === 'GET') {
  echo json_encode(['ok' => true, 'data' => fetchCategories($pdo)]);
  exit;
}

// ------------------ POST (Create) ------------------
if ($method === 'POST') {
  if ($role !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Only Super Admins can create categories']);
    exit;
  }
  $data = json_decode(file_get_contents('php://input'), true);
  $name = trim($data['name'] ?? '');
  $desc = trim($data['description'] ?? '');

  if ($name === '') {
    echo json_encode(['ok' => false, 'error' => 'Category name is required']);
    exit;
  }

  $stmt = $pdo->prepare("INSERT INTO car_categories (name, description) VALUES (?, ?)");
  $stmt->execute([$name, $desc]);
  echo json_encode(['ok' => true, 'message' => 'Category created']);
  exit;
}

// ------------------ PUT (Update) ------------------
if ($method === 'PUT') {
  if ($role !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Only Super Admins can update categories']);
    exit;
  }

  $data = json_decode(file_get_contents('php://input'), true);
  $id = (int)($data['id'] ?? 0);
  $name = trim($data['name'] ?? '');
  $desc = trim($data['description'] ?? '');

  if (!$id || $name === '') {
    echo json_encode(['ok' => false, 'error' => 'Missing category ID or name']);
    exit;
  }

  $stmt = $pdo->prepare("UPDATE car_categories SET name=?, description=? WHERE id=?");
  $stmt->execute([$name, $desc, $id]);
  echo json_encode(['ok' => true, 'message' => 'Category updated']);
  exit;
}

// ------------------ DELETE ------------------
if ($method === 'DELETE') {
  if ($role !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Only Super Admins can delete categories']);
    exit;
  }

  $data = json_decode(file_get_contents('php://input'), true);
  $id = (int)($data['id'] ?? 0);
  if (!$id) {
    echo json_encode(['ok' => false, 'error' => 'Missing category ID']);
    exit;
  }

  $stmt = $pdo->prepare("DELETE FROM car_categories WHERE id=?");
  $stmt->execute([$id]);
  echo json_encode(['ok' => true, 'message' => 'Category deleted']);
  exit;
}

http_response_code(405);
echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
