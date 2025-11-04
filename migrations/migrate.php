<?php
/**
 * Lightweight PHP Migration Runner for Platinum Helms
 * Usage (CLI):    php migrate.php
 * Usage (Browser): http://localhost/PlatinumHelms/migrations/migrate.php
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- Include DB connection ---
require_once __DIR__ . '/../api/db.php';

echo "<pre>Running migrations...\n";

// Ensure migrations table exists
$pdo->exec("
CREATE TABLE IF NOT EXISTS migrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  filename VARCHAR(255) NOT NULL,
  batch INT DEFAULT 1,
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
");

// Get already applied migrations
$stmt = $pdo->query("SELECT filename FROM migrations");
$applied = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Scan the migrations folder
$files = glob(__DIR__ . '/*.sql');
sort($files);

if (empty($files)) {
  echo "No migration files found.\n";
  exit;
}

$batch = (int)$pdo->query("SELECT IFNULL(MAX(batch),0)+1 FROM migrations")->fetchColumn();
$newMigrations = [];

foreach ($files as $file) {
  $name = basename($file);
  if (in_array($name, $applied)) continue;

  echo "Applying: $name ... ";
  $sql = file_get_contents($file);

  try {
    $pdo->exec($sql);
    $stmt = $pdo->prepare("INSERT INTO migrations (filename,batch) VALUES (?,?)");
    $stmt->execute([$name, $batch]);
    echo "✅ Done\n";
    $newMigrations[] = $name;
  } catch (PDOException $e) {
    echo "❌ Failed: " . $e->getMessage() . "\n";
    echo "Rolling back this batch...\n";
    break;
  }
}

if (empty($newMigrations)) {
  echo "All migrations already applied.\n";
} else {
  echo "\nSuccessfully applied: " . count($newMigrations) . " migration(s).\n";
  print_r($newMigrations);
}

echo "\nMigration process completed.\n</pre>";
