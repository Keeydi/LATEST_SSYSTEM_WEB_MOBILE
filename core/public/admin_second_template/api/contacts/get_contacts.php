<?php
require __DIR__ . '/../db/db.php';

$result = $conn->query("SELECT * FROM contacts ORDER BY id DESC");

$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}

echo json_encode($contacts);

$conn->close();
