<?php
require __DIR__ . "/../config/db.php";
session_destroy();
header("Location: /match_beasiswa_api/auth/login.php");
exit;
