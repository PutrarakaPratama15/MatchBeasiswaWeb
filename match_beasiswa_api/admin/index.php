<?php
require __DIR__ . "/../config/db.php";
if (empty($_SESSION["is_admin"])) {
  header("Location: /match_beasiswa_api/auth/login.php");
  exit;
}

$q = trim($_GET["q"] ?? "");
$sql = "SELECT id, name, category FROM beasiswa
        WHERE name LIKE ? OR category LIKE ?
        ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$q%", "%$q%"]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin - Beasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar { background-color: #007bff; }
    .navbar a { color: white; text-decoration: none; margin: 0 10px; }
    .table th { background-color: #007bff; color: white; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Admin Beasiswa</a>
      <div>
        <a href="/match_beasiswa_api/admin/beasiswa_create.php">+ Tambah Beasiswa</a>
        <a href="/match_beasiswa_api/admin/applicants.php">Lihat Pendaftar</a>
        <a href="/match_beasiswa_api/auth/logout.php">Logout</a>
        <a href="/match_beasiswa_api/public/index.php" target="_blank">Lihat Web Publik</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <h2>Daftar Beasiswa</h2>

    <form method="get" class="mb-3">
      <div class="input-group">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" class="form-control" placeholder="Cari beasiswa...">
        <button class="btn btn-primary" type="submit">Cari</button>
      </div>
    </form>

    <table class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Kategori</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int)$r["id"] ?></td>
            <td><?= htmlspecialchars($r["name"]) ?></td>
            <td><span class="badge bg-secondary"><?= htmlspecialchars($r["category"]) ?></span></td>
            <td>
              <a href="/match_beasiswa_api/admin/beasiswa_edit.php?id=<?= (int)$r["id"] ?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="/match_beasiswa_api/admin/beasiswa_delete.php?id=<?= (int)$r["id"] ?>" class="btn btn-sm btn-danger">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
