<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['admin_id'])) {
  http_response_code(403);
  echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
  exit;
}

$adminRole = $_SESSION['admin_role'] ?? 'staff';
$method = $_SERVER['REQUEST_METHOD'];

// Helper: Fetch all cars with primary image + image count
function fetchCars($pdo) {
  $sql = "SELECT c.*, 
            (SELECT file_path FROM car_images WHERE car_id=c.id AND is_primary=1 LIMIT 1) AS primary_image,
            (SELECT COUNT(*) FROM car_images WHERE car_id=c.id) AS image_count
          FROM cars c 
          ORDER BY c.id DESC";
  return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

// ======================================================
// GET — Fetch all cars
// ======================================================
if ($method === 'GET') {
  echo json_encode(['ok' => true, 'data' => fetchCars($pdo)]);
  exit;
}

// ======================================================
// POST — Create or Update a Car (with images)
// ======================================================
if ($method === 'POST') {
  // Only Super Admins can create/edit cars
  if ($adminRole !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Only Super Admins can add or edit cars']);
    exit;
  }

  $id = $_POST['id'] ?? null;
  $vin = trim($_POST['vin'] ?? '');
  $make = trim($_POST['make'] ?? '');
  $model = trim($_POST['model'] ?? '');
  $year = (int)($_POST['year'] ?? 0);
  $price = (float)($_POST['price'] ?? 0);
  $mileage = (int)($_POST['mileage'] ?? 0);
  $color = trim($_POST['color'] ?? '');
  $description = trim($_POST['description'] ?? '');

  if ($vin === '' || $make === '' || $model === '' || !$year || !$price) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'VIN, Make, Model, Year, and Price are required']);
    exit;
  }

  if ($id) {
    // Update existing car
    $stmt = $pdo->prepare("UPDATE cars 
      SET vin=?, make=?, model=?, year=?, price=?, mileage=?, color=?, description=? 
      WHERE id=?");
    $stmt->execute([$vin, $make, $model, $year, $price, $mileage, $color, $description, $id]);
    $carId = $id;
  } else {
    // Create new car
    $stmt = $pdo->prepare("INSERT INTO cars (vin, make, model, year, price, mileage, color, description) 
      VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$vin, $make, $model, $year, $price, $mileage, $color, $description]);
    $carId = $pdo->lastInsertId();
  }

  // Handle multiple image uploads (optional)
  if (!empty($_FILES['images']['name'][0])) {
    $dir = __DIR__ . '/../uploads/cars/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
      $name = basename($_FILES['images']['name'][$i]);
      $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
      if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) continue;

      $filename = uniqid('car_') . '.' . $ext;
      $path = $dir . $filename;
      if (move_uploaded_file($tmp, $path)) {
        $relPath = 'uploads/cars/' . $filename;
        $stmt = $pdo->prepare("INSERT INTO car_images (car_id, file_path) VALUES (?, ?)");
        $stmt->execute([$carId, $relPath]);
      }
    }
  }

  echo json_encode(['ok' => true, 'message' => $id ? 'Car updated successfully' : 'Car created successfully']);
  exit;
}

// ======================================================
// PATCH — Mark image as primary
// ======================================================
if ($method === 'PATCH') {
  parse_str(file_get_contents('php://input'), $data);
  $imgId = (int)($data['id'] ?? 0);
  $carId = (int)($data['car_id'] ?? 0);

  if (!$imgId || !$carId) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Missing parameters']);
    exit;
  }

  if ($adminRole !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Only Super Admins can change primary image']);
    exit;
  }

  // reset and set new primary
  $pdo->prepare("UPDATE car_images SET is_primary=0 WHERE car_id=?")->execute([$carId]);
  $pdo->prepare("UPDATE car_images SET is_primary=1 WHERE id=? AND car_id=?")->execute([$imgId, $carId]);
  echo json_encode(['ok' => true, 'message' => 'Primary image updated']);
  exit;
}

// ======================================================
// DELETE — Car or Car Image
// ======================================================

// Delete a single image
if (isset($_GET['delete_image'])) {
  if ($adminRole !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Only Super Admins can delete images']);
    exit;
  }

  $imgId = (int)$_GET['delete_image'];
  $stmt = $pdo->prepare("SELECT file_path FROM car_images WHERE id=?");
  $stmt->execute([$imgId]);
  $img = $stmt->fetch();

  if ($img) {
    @unlink(__DIR__ . '/../' . $img['file_path']);
    $pdo->prepare("DELETE FROM car_images WHERE id=?")->execute([$imgId]);
    echo json_encode(['ok' => true, 'message' => 'Image deleted']);
  } else {
    echo json_encode(['ok' => false, 'error' => 'Image not found']);
  }
  exit;
}

// Delete entire car
if ($method === 'DELETE') {
  if ($adminRole !== 'super') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Only Super Admins can delete cars']);
    exit;
  }

  $data = json_decode(file_get_contents('php://input'), true);
  $id = (int)($data['id'] ?? 0);
  if (!$id) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Car ID required']);
    exit;
  }

  // Delete all images first
  $imgs = $pdo->prepare("SELECT file_path FROM car_images WHERE car_id=?");
  $imgs->execute([$id]);
  foreach ($imgs->fetchAll(PDO::FETCH_ASSOC) as $img) {
    @unlink(__DIR__ . '/../' . $img['file_path']);
  }
  $pdo->prepare("DELETE FROM car_images WHERE car_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM cars WHERE id=?")->execute([$id]);

  echo json_encode(['ok' => true, 'message' => 'Car deleted successfully']);
  exit;
}

// ======================================================
// Fallback
// ======================================================
http_response_code(405);
echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
