<?php
require __DIR__ . '/../db/db.php';

$data = json_decode(file_get_contents('php://input'), true);

$id = intval($data['id'] ?? 0);
$name = trim($data['name'] ?? '');
$contact1 = trim($data['contact1'] ?? '');
$contact2 = trim($data['contact2'] ?? '');
$email = trim($data['email'] ?? '');

if (!$id || !$name || !$contact1) {
    echo json_encode(['success' => false, 'error' => 'ID, Name, and Contact Number 1 are required.']);
    exit;
}

$stmt = $conn->prepare("UPDATE contacts SET name = ?, contact1 = ?, contact2 = ?, email = ? WHERE id = ?");
$stmt->bind_param("ssssi", $name, $contact1, $contact2, $email, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Update failed']);
}

$stmt->close();
$conn->close();
