<?php
require 'db.php';
require 'helpers.php';



$class_id = $_GET["class_id"];
$stmt = $pdo->prepare("select p.*, u.user_id as student_id, CONCAT(u.account_first_name, u.account_last_name ) username   
FROM platon p 
inner join platoon_student ps ON ps.platoon_id = p.id
inner join users  u ON ps.user_id = u.user_id
left join section s ON s.id = u.section_id
where p.id = ? ");
$stmt->execute([$class_id]);

// Fetch every row as an associative array
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

$response = [];
foreach ($list as $key => $value) {
    $response['students'][] = [
        'name'=> $value["username"],
        'id'=> $value["student_id"],
    ];
}


if(count($response) == 0 ){
    $response['students'] = [];
}

echo json_encode($response);