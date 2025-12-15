<?php
require __DIR__ . "/../config/db.php";
if (empty($_SESSION["is_admin"])) {
  header("Location: /match_beasiswa_api/auth/login.php");
  exit;
}

$id = (int)($_GET["id"] ?? 0);
$action = $_GET["action"] ?? "";

if ($action === "approve") {
  $status = "approved";
} elseif ($action === "reject") {
  $status = "rejected";
} else {
  header("Location: /match_beasiswa_api/admin/applicants.php");
  exit;
}

$upd = $pdo->prepare("UPDATE applicants SET status = ? WHERE id = ?");
$upd->execute([$status, $id]);

header("Location: /match_beasiswa_api/admin/applicants.php");
exit;
?>