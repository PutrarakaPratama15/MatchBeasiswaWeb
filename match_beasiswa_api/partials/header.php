<?php
// partials/header.php
$title = $title ?? "Match Beasiswa";
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/match_beasiswa_api/public/index.php">Match Beasiswa</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-light btn-sm" href="/match_beasiswa_api/admin/index.php">Admin</a>
    </div>
  </div>
</nav>
<div class="container my-4">
