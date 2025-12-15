<?php
require __DIR__ . "/../config/db.php";
if (empty($_SESSION["is_admin"])) { header("Location: /match_beasiswa_api/auth/login.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"] ?? "");
  $category = trim($_POST["category"] ?? "Lainnya");
  $description = trim($_POST["description"] ?? "");
  $benefit = trim($_POST["benefit"] ?? "");
  $requirements = array_filter(array_map('trim', explode("\n", trim($_POST["requirements"] ?? ""))));

  if ($name === "" || $description === "" || $benefit === "") {
    $error = "Nama, deskripsi, dan benefit wajib diisi.";
  } else {
    $stmt = $pdo->prepare("INSERT INTO beasiswa (name, category, description, benefit)
                           VALUES (:name, :category, :description, :benefit)");
    $stmt->execute([
      ":name" => $name,
      ":category" => $category,
      ":description" => $description,
      ":benefit" => $benefit
    ]);
    $beasiswa_id = $pdo->lastInsertId();

    // insert requirements
    if (!empty($requirements)) {
      $req_stmt = $pdo->prepare("INSERT INTO beasiswa_requirements (beasiswa_id, requirement) VALUES (?, ?)");
      foreach ($requirements as $req) {
        if ($req !== "") {
          $req_stmt->execute([$beasiswa_id, $req]);
        }
      }
    }

    header("Location: /match_beasiswa_api/admin/index.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Beasiswa</title>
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
    <h2>Tambah Beasiswa Baru</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="mt-3">
      <div class="mb-3">
        <label for="name" class="form-label">Nama Beasiswa</label>
        <input type="text" name="name" id="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <select name="category" id="category" class="form-select">
          <option>Akademik</option>
          <option>Non-Akademik</option>
          <option>Olahraga</option>
          <option selected>Lainnya</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea name="description" id="description" rows="5" class="form-control" required></textarea>
      </div>

      <div class="mb-3">
        <label for="benefit" class="form-label">Benefit</label>
        <textarea name="benefit" id="benefit" rows="3" class="form-control" required></textarea>
      </div>

      <div class="mb-3">
        <label for="requirements" class="form-label">Persyaratan (satu per baris)</label>
        <textarea name="requirements" id="requirements" rows="5" class="form-control" placeholder="Masukkan persyaratan, satu per baris"></textarea>
      </div>

      <button type="submit" class="btn btn-success">Simpan</button>
    </form>
  </div>
</body>
</html>
