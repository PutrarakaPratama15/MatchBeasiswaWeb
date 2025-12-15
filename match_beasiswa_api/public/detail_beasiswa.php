<?php
require __DIR__ . "/../config/db.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM beasiswa WHERE id = ?");
$stmt->execute([$id]);
$bea = $stmt->fetch();

if (!$bea) {
  echo "Beasiswa tidak ditemukan";
  exit;
}

$reqs = $pdo->prepare("SELECT requirement FROM beasiswa_requirements WHERE beasiswa_id = ?");
$reqs->execute([$id]);

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $phone = trim($_POST["phone"] ?? "");
  $address = trim($_POST["address"] ?? "");

  if ($name === "" || $email === "") {
    $message = "Nama dan email wajib diisi.";
  } else {
    $ins = $pdo->prepare("INSERT INTO applicants (beasiswa_id, name, email, phone, address) VALUES (?, ?, ?, ?, ?)");
    $ins->execute([$id, $name, $email, $phone, $address]);
    $message = "Pendaftaran berhasil dikirim!";
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($bea["name"]) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body { background-color: #f8f9fa; }</style>
</head>
<body>
  <div class="container mt-4">
    <h2><?= htmlspecialchars($bea["name"]) ?></h2>
    <p><b>Kategori:</b> <span class="badge bg-primary"><?= htmlspecialchars($bea["category"]) ?></span></p>

    <div class="row">
      <div class="col-md-8">
        <h3>Deskripsi</h3>
        <p><?= nl2br(htmlspecialchars($bea["description"])) ?></p>

        <h3>Benefit</h3>
        <p><?= nl2br(htmlspecialchars($bea["benefit"])) ?></p>

        <h3>Persyaratan</h3>
        <ul class="list-group">
          <?php foreach ($reqs as $r): ?>
            <li class="list-group-item"><?= htmlspecialchars($r["requirement"]) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            <h5>Daftar Beasiswa</h5>
          </div>
          <div class="card-body">
            <?php if ($message): ?>
              <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="post">
              <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
              </div>
              <div class="mb-3">
                <label for="phone" class="form-label">Telepon</label>
                <input type="text" name="phone" id="phone" class="form-control">
              </div>
              <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea name="address" id="address" rows="3" class="form-control"></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Daftar</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <p class="mt-3"><a href="index.php" class="btn btn-secondary">← Kembali</a></p>
  </div>
</body>
</html>
