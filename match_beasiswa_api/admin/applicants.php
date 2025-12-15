<?php
require __DIR__ . "/../config/db.php";
if (empty($_SESSION["is_admin"])) {
  header("Location: /match_beasiswa_api/auth/login.php");
  exit;
}

$beasiswa_id = (int)($_GET["beasiswa_id"] ?? 0);
$status_filter = $_GET["status"] ?? "";

$sql = "SELECT a.*, b.name AS beasiswa_name FROM applicants a JOIN beasiswa b ON a.beasiswa_id = b.id";
$conditions = [];
$params = [];

if ($beasiswa_id > 0) {
  $conditions[] = "a.beasiswa_id = ?";
  $params[] = $beasiswa_id;
}

if ($status_filter !== "") {
  $conditions[] = "a.status = ?";
  $params[] = $status_filter;
}

if (!empty($conditions)) {
  $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applicants = $stmt->fetchAll();

// Get beasiswa list for filter
$bea_stmt = $pdo->query("SELECT id, name FROM beasiswa ORDER BY name");
$beasiswas = $bea_stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Pendaftar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar { background-color: #007bff; }
    .navbar a { color: white; text-decoration: none; margin: 0 10px; }
    .status-pending { color: orange; }
    .status-approved { color: green; }
    .status-rejected { color: red; }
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
    <h2>Daftar Pendaftar Beasiswa</h2>

    <form method="get" class="mb-3 row">
      <div class="col-md-4">
        <select name="beasiswa_id" class="form-select">
          <option value="">Semua Beasiswa</option>
          <?php foreach ($beasiswas as $b): ?>
            <option value="<?= $b["id"] ?>" <?= $beasiswa_id == $b["id"] ? "selected" : "" ?>><?= htmlspecialchars($b["name"]) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">Semua Status</option>
          <option value="pending" <?= $status_filter == "pending" ? "selected" : "" ?>>Pending</option>
          <option value="approved" <?= $status_filter == "approved" ? "selected" : "" ?>>Approved</option>
          <option value="rejected" <?= $status_filter == "rejected" ? "selected" : "" ?>>Rejected</option>
        </select>
      </div>
      <div class="col-md-4">
        <button class="btn btn-primary" type="submit">Filter</button>
      </div>
    </form>

    <table class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Telepon</th>
          <th>Beasiswa</th>
          <th>Status</th>
          <th>Tanggal Daftar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($applicants as $a): ?>
          <tr>
            <td><?= (int)$a["id"] ?></td>
            <td><?= htmlspecialchars($a["name"]) ?></td>
            <td><?= htmlspecialchars($a["email"]) ?></td>
            <td><?= htmlspecialchars($a["phone"]) ?></td>
            <td><?= htmlspecialchars($a["beasiswa_name"]) ?></td>
            <td><span class="status-<?= $a["status"] ?>"><?= ucfirst($a["status"]) ?></span></td>
            <td><?= $a["created_at"] ?></td>
            <td>
              <a href="applicant_action.php?id=<?= $a["id"] ?>&action=approve" class="btn btn-sm btn-success">Approve</a>
              <a href="applicant_action.php?id=<?= $a["id"] ?>&action=reject" class="btn btn-sm btn-danger">Reject</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>