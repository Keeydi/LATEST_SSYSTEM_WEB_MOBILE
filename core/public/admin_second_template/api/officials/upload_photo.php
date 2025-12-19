<?php
header('Content-Type: application/json');
require __DIR__ . '/../../db/db.php';

$position = $_POST['position'] ?? null;

if ($position === null || !isset($_FILES['photo'])) {
    echo json_encode(['success' => false, 'error' => 'Position and photo required']);
    exit;
}

$targetDir = "../uploads/photos/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0755, true);
}

$photo = $_FILES['photo'];
$ext = pathinfo($photo['name'], PATHINFO_EXTENSION);
$sanitizedPosition = preg_replace('/[^a-zA-Z0-9_-]/', '_', $position); // Safe filename
$filename = "official_{$sanitizedPosition}." . $ext;
$targetFile = $targetDir . $filename;

if (move_uploaded_file($photo['tmp_name'], $targetFile)) {
    $photoPath = "uploads/photos/" . $filename;

    $stmt = $conn->prepare("UPDATE officials SET photo = ? WHERE position = ?");
    $stmt->bind_param('ss', $photoPath, $position);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'photo' => $photoPath]);
    } else {
        echo json_encode(['success' => false, 'error' => 'DB update failed']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to move uploaded file']);
}
