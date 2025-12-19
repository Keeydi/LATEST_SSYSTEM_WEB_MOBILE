<?php
require 'db.php';
require 'helpers.php';


$data = json_input();

$response = [
    'status' => "ok"
];
echo json_encode($response);