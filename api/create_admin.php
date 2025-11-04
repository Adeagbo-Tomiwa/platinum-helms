<?php
require_once __DIR__.'/db.php';

$name = 'Adeagbo Tomiwa';
$email = 'tomiwaadeagbo7@gmail.com';
$password = 'password';
$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'super';

$stmt = $pdo->prepare("INSERT INTO admins (name,email,password_hash, role) VALUES (?,?,?,?)");
$stmt->execute([$name,$email,$hash, $role]);
echo "Admin created: $email / $password / $role";

