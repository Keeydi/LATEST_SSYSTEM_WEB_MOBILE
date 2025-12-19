<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../../db/db.php';
header('Content-Type: application/json');

// Get the JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($data['position']) || !isset($data['name'])) {
    echo json_encode(['success' => false, 'error' => 'Position and Name are required']);
    exit;
}

$position = $data['position'];
$name = $data['name'];
$contact = $data['contact'] ?? '';
$email = $data['email'] ?? '';
$photo = $data['photo'] ?? '';

try {
    $stmt = $pdo->prepare("
        INSERT INTO officials (position, name, contact, email, photo)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            name = VALUES(name), 
            contact = VALUES(contact), 
            email = VALUES(email), 
            photo = VALUES(photo)
    ");
    $stmt->execute([$position, $name, $contact, $email, $photo]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
