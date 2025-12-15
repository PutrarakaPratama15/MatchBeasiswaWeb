<?php
require __DIR__ . "/../config/db.php";
if (empty($_SESSION["is_admin"])) {
  header("Location: /match_beasiswa_api/auth/login.php");
  exit;
}

$id = (int)($_GET["id"] ?? 0);

// ambil data lama
$stmt = $pdo->prepare("SELECT * FROM beasiswa WHERE id = ?");
$stmt->execute([$id]);
$bea = $stmt->fetch();

if (!$bea) {
  echo "Beasiswa tidak ditemukan";
  exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"]);
  $category = trim($_POST["category"]);
  $description = trim($_POST["description"]);
  $benefit = trim($_POST["benefit"]);

  if ($name === "" || $description === "" || $benefit === "") {
    $error = "Semua field wajib diisi.";
  } else {
    $upd = $pdo->prepare("
      UPDATE beasiswa
      SET name = ?, category = ?, description = ?, benefit = ?
      WHERE id = ?
    ");
    $upd->execute([$name, $category, $description, $benefit, $id]);
    header("Location: /match_beasiswa_api/admin/index.php");
    exit;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Beasiswa</title>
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
    <h2>Edit Beasiswa</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
      <div class="card-header">
        <h5>Persyaratan</h5>
      </div>
      <div class="card-body">
        <ul class="list-group mb-3">
          <?php
          $reqs = $pdo->prepare("SELECT * FROM beasiswa_requirements WHERE beasiswa_id = ?");
          $reqs->execute([$id]);
          foreach ($reqs as $r):
          ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <?= htmlspecialchars($r["requirement"]) ?>
              <a href="req_delete.php?id=<?= $r["id"] ?>&beasiswa_id=<?= $id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus persyaratan ini?')">Hapus</a>
            </li>
          <?php endforeach; ?>
        </ul>
        <form method="post" action="req_create.php?beasiswa_id=<?= $id ?>" class="input-group">
          <input type="text" name="requirement" class="form-control" placeholder="Tambah persyaratan..." required>
          <button class="btn btn-primary" type="submit">Tambah</button>
        </form>
      </div>
    </div>

    <form method="post">
      <div class="mb-3">
        <label for="name" class="form-label">Nama Beasiswa</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($bea["name"]) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <select name="category" id="category" class="form-select">
          <?php
          $cats = ["Akademik","Non-Akademik","Olahraga","Lainnya"];
          foreach ($cats as $c):
          ?>
            <option <?= $bea["category"]==$c?"selected":"" ?>><?= $c ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea name="description" id="description" rows="5" class="form-control" required><?= htmlspecialchars($bea["description"]) ?></textarea>
      </div>

      <div class="mb-3">
        <label for="benefit" class="form-label">Benefit</label>
        <textarea name="benefit" id="benefit" rows="3" class="form-control" required><?= htmlspecialchars($bea["benefit"]) ?></textarea>
      </div>

      <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    </form>
  </div>
</body>
</html>