<?php
// match_beasiswa_api/beasiswa_list.php

// ====== CORS untuk Flutter Web ======
header("Access-Control-Allow-Origin: *"); // DEV only, oke buat tugas
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight (OPTIONS) dari browser
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ====== HEADER RESPONSE JSON ======
header('Content-Type: application/json');

require 'config.php';

$sql = "SELECT id, name, category, description, benefit FROM beasiswa";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $id = intval($row['id']);

    // ambil requirements
    $reqSql = "SELECT requirement FROM beasiswa_requirements WHERE beasiswa_id = $id";
    $reqRes = $conn->query($reqSql);

    $requirements = [];
    while ($r = $reqRes->fetch_assoc()) {
        $requirements[] = $r['requirement'];
    }

    $row['requirements'] = $requirements;
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>
