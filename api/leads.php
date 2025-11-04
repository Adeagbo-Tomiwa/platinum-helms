<?php
header('Content-Type: application/json');
require_once __DIR__.'/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}
$payload = json_decode(file_get_contents('php://input'), true);
$name = $payload['name'] ?? null;
$email = $payload['email'] ?? null;
$phone = $payload['phone'] ?? null;
$lead_type = $payload['lead_type'] ?? 'contact';
$message = $payload['message'] ?? '';
$car_id = $payload['car_id'] ?? null;

if (!$name || !$phone) {
  http_response_code(422);
  echo json_encode(['error'=>'Name and phone required']);
  exit;
}

$stmt = $pdo->prepare("INSERT INTO leads (name,email,phone,lead_type,message,car_id) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$name, $email, $phone, $lead_type, $message, $car_id]);
echo json_encode(['ok' => true, 'id' => $pdo->lastInsertId()]);
