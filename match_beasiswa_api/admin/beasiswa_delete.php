<?php
require __DIR__ . "/../config/db.php";
if (empty($_SESSION["is_admin"])) {
  header("Location: /match_beasiswa_api/auth/login.php");
  exit;
}

$id = (int)($_GET["id"] ?? 0);

// ambil data untuk konfirmasi
$stmt = $pdo->prepare("SELECT name FROM beasiswa WHERE id = ?");
$stmt->execute([$id]);
$bea = $stmt->fetch();

if (!$bea) {
  header("Location: /match_beasiswa_api/admin/index.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // foreign key ON DELETE CASCADE akan hapus requirements juga
  $del = $pdo->prepare("DELETE FROM beasiswa WHERE id = ?");
  $del->execute([$id]);
  header("Location: /match_beasiswa_api/admin/index.php");
  exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Hapus Beasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar { background-color: #007bff; }
    .navbar a { color: white; text-decoration: none; margin: 0 10px; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="/match_beasiswa_api/admin/index.php">Admin Beasiswa</a>
      <div>
        <a href="/match_beasiswa_api/admin/index.php">← Kembali</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <div class="alert alert-warning">
      <h4>Yakin ingin menghapus beasiswa ini?</h4>
      <p><strong><?= htmlspecialchars($bea["name"]) ?></strong></p>
      <p>Tindakan ini tidak dapat dibatalkan.</p>
    </div>

    <form method="post">
      <button type="submit" class="btn btn-danger">Ya, Hapus</button>
      <a href="/match_beasiswa_api/admin/index.php" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</body>
</html>
