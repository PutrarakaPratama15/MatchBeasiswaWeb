<?php
// match_beasiswa_api/config.php

$host = "localhost";
$user = "root";   // default XAMPP
$pass = "";       // default XAMPP
$db   = "match_beasiswa";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Connection failed: " . $conn->connect_error
    ]);
    exit;
}

$conn->set_charset("utf8");
?>
