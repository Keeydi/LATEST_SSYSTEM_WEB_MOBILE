<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
require __DIR__ . '/../../db/db.php';

$sql = "SELECT * FROM officials ORDER BY position ASC";
$result = $conn->query($sql);

$officials = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $officials[] = $row;
    }
}

echo json_encode($officials);
