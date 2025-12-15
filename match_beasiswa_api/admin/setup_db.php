<?php
require __DIR__ . "/../config/db.php";
if (empty($_SESSION["is_admin"])) {
  header("Location: /match_beasiswa_api/auth/login.php");
  exit;
}

// Create table if not exists
$sql = "CREATE TABLE IF NOT EXISTS applicants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  beasiswa_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  address TEXT,
  status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (beasiswa_id) REFERENCES beasiswa(id) ON DELETE CASCADE
)";

try {
  $pdo->exec($sql);
  echo "Tabel applicants berhasil dibuat atau sudah ada.";
} catch (PDOException $e) {
  echo "Error: " . $e->getMessage();
}
?>