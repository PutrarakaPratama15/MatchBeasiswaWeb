<?php
require __DIR__ . "/../config/db.php";

// login admin statis (biar cepat)
$ADMIN_USER = "admin";
$ADMIN_PASS = "admin123"; // ganti sendiri

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $u = $_POST["username"] ?? "";
  $p = $_POST["password"] ?? "";

  if ($u === $ADMIN_USER && $p === $ADMIN_PASS) {
    $_SESSION["is_admin"] = true;
    header("Location: /match_beasiswa_api/admin/index.php");
    exit;
  } else {
    $error = "Username / password salah.";
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login Admin</title></head>
<body>
  <h2>Login Admin</h2>
  <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <label>Username</label><br>
    <input name="username" required><br><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
  </form>
</body>
</html>
