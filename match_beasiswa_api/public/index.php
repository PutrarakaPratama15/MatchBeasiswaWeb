<?php
require __DIR__ . "/../config/db.php";

$title = "Daftar Beasiswa";
require __DIR__ . "/../partials/header.php";

$q = trim($_GET["q"] ?? "");

if ($q !== "") {
  $stmt = $pdo->prepare("
      SELECT id, name, category, description
      FROM beasiswa
      WHERE name LIKE :q OR category LIKE :q
      ORDER BY id DESC
  ");
  $stmt->execute([":q" => "%$q%"]);
} else {
  $stmt = $pdo->prepare("
      SELECT id, name, category, description
      FROM beasiswa
      ORDER BY id DESC
  ");
  $stmt->execute();
}

$rows = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="mb-1 fw-bold">Match Beasiswa</h3>
    <div class="text-muted">Cari beasiswa sesuai kebutuhanmu.</div>
  </div>
</div>

<form class="row g-2 mb-3" method="get">
  <div class="col-md-10">
    <input
      class="form-control"
      name="q"
      value="<?= htmlspecialchars($q) ?>"
      placeholder="Cari beasiswa (nama / kategori)..."
    >
  </div>
  <div class="col-md-2 d-grid">
    <button class="btn btn-primary">Cari</button>
  </div>
</form>

<?php if (empty($rows)): ?>
  <div class="alert alert-warning">Tidak ada beasiswa yang cocok dengan pencarian.</div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($rows as $r): ?>
      <div class="col-md-6">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <h5 class="card-title mb-1"><?= htmlspecialchars($r["name"]) ?></h5>
              <span class="badge text-bg-secondary"><?= htmlspecialchars($r["category"]) ?></span>
            </div>

            <p class="card-text text-muted mb-3">
              <?= htmlspecialchars(mb_strimwidth($r["description"], 0, 160, "...")) ?>
            </p>

            <a class="btn btn-outline-primary btn-sm"
               href="/match_beasiswa_api/public/detail_beasiswa.php?id=<?= (int)$r["id"] ?>">
              Detail
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
