<?php
require 'db.php';
require 'helpers.php';


$data = json_input();
$user = require_auth($pdo);



$stmt = $pdo->prepare("select p.*, s.name as sy_name FROM platon p inner join sy s ON s.id = p.sy_id where p.user_id = ? and p.deleted =0 order by s.name, p.name desc ");
$stmt->execute([$user["user_id"]]);

// Fetch every row as an associative array
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

$class = [];
foreach ($list as $key => $value) {
    $class[] = [
        'name'=> $value["sy_name"].' - '.$value["name"],
        'id'=> $value["id"],
    ];
}


$response = [
    'classes' =>  $class
];
echo json_encode($response);