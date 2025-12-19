<?php
require 'db.php';
require 'helpers.php';


$data = json_input();
$user = require_auth($pdo);

$response = [
    'profile' => [
        'name' => $user["username"],
        'email' => $user["email"],
        'role' => $user["user_type"],
    ],
                
];
echo json_encode($response);