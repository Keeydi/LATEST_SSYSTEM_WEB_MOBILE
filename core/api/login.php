<?php
require 'db.php';
require 'helpers.php';


$data = json_input();
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!$email || !$password) {
    http_response_code(400);
    echo json_encode(['error' => 'Email and password required']);
    exit;
}

$stmt = $pdo->prepare("SELECT user_id,   username, email, password, user_type, address, contact_no FROM users WHERE email = ? and password = ?");
$stmt->execute([$email, $password]);
$user = $stmt->fetch();

if ($user && isset($user['password'])) {
    // generate simple token and store
    $token = bin2hex(random_bytes(32));
    $update = $pdo->prepare("UPDATE users SET token = ? WHERE user_id = ?");
    $update->execute([$token, $user['user_id']]);

    echo json_encode([
        'status' => 'success',
        'user' => [
            'id' => $user['user_id'],
            'name' => $user['username'],
            'email' => $user['email'],
            'role' => $user['user_type'],
            'address' => isset($user['address'])? $user['address'] : '',
            'contact' => ($user['contact_no'])??'',
        ],
        'token' => $token
    ]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid credentials']);
}
