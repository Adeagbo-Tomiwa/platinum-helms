<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$carId = (int)($_GET['car_id'] ?? 0);
if (!$carId) {
  echo json_encode(['ok' => false, 'error' => 'Missing car_id']);
  exit;
}

$stmt = $pdo->prepare("SELECT id, file_path, is_primary FROM car_images WHERE car_id=? ORDER BY is_primary DESC, id ASC");
$stmt->execute([$carId]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['ok' => true, 'images' => $images]);
