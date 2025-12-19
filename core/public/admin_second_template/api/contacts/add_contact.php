<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../db/db.php';



// Get the JSON input
$data = json_decode(file_get_contents('php://input'), true);

$name = trim($data['name'] ?? '');
$contact1 = trim($data['contact1'] ?? '');
$contact2 = trim($data['contact2'] ?? '');
$email = trim($data['email'] ?? '');

if (!$name || !$contact1) {
    echo json_encode(['success' => false, 'error' => 'Name and Contact Number 1 are required.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO contacts (name, contact1, contact2, email) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $contact1, $contact2, $email);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database insert failed.']);
}

$stmt->close();
$conn->close();
