<?php

date_default_timezone_set('Asia/Manila');
require 'db.php';
require 'helpers.php';


$data = json_input();
$user = require_auth($pdo);

$classId = $data['class_id'];
$date    = $data['date'];
$records = $data['records']; // associative array: student_id => status
$now     = date("H:i:s");

// Determine AM or PM
$period =date("A");

// Determine late rules
$isLateAM = (date("H:i:s") > "07:30:00"); // example 8AM
$isLatePM = (date("H:i:s") > "13:30:00"); // example 1:30PM




// Simulan ang transaction para mas mabilis at safe
$pdo->beginTransaction();

try {
    foreach ($records as $studentId => $v) {


                    
        // Check if attendance exists for today
        $checkSql = "SELECT * FROM attendance  WHERE student_id = :sid AND attended_date = :dt LIMIT 1";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute(['sid' => $studentId, 'dt' => $date]);
        $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if (!$existing) {
            
            if($v=="absent"){
                $status  = "Absent";
            } else {
                $status = ($period == "AM" && $isLateAM) ? "Late" : (($v=='present')?'Present':'Absent');
                $status = ($period == "PM" && $isLatePM) ? "Late" : $status;
            }
           

            $sql = "INSERT INTO attendance 
                (student_id, attended_date, platoon_id, time_in_am, time_in_pm,status, added_by)
                VALUES (:student_id, :attended_date, :platoon_id, :time_in_am, :time_in_pm, :status, :added_by)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'student_id'    => $studentId,
                'attended_date' => $date,
                'platoon_id'    => $classId,
                'time_in_am'         => ($period == "AM" && $v=="present") ? $now : NULL,
                'time_in_pm'         => ($period == "PM" && $v=="present") ? $now : NULL,
                'status'        => $status,
                'added_by'      => $user["user_id"]
            ]);

        
        } else {



        if ($period == "AM" && !empty($existing['time_in_am']) && empty($existing['time_out_am']) && $v=="present" ) {
            $sql = "UPDATE attendance SET time_out_am = :t WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['t' => ( $v=="present") ? $now : NULL, 'id' => $existing['id']]);
          
        }

        if ($period == "PM" && empty($existing['time_in_pm']) && $v=="present") {

            $status = $isLatePM ? "Late" : $existing['status']; // keep morning status

            $sql = "UPDATE attendance 
                    SET time_in_pm = :t, status = :s
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                't' => ( $v=="present") ? $now : NULL,
                's' => $status,
                'id' => $existing['id']
            ]);

        
        }

        if ($period == "PM" && !empty($existing['time_in_pm']) && empty($existing['time_out_pm']) && $v=="present" ) {
            $sql = "UPDATE attendance SET time_out_pm = :t WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['t' => ( $v=="present") ? $now : NULL, 'id' => $existing['id']]);
       
        }

        }


        // $stmt->execute([
        //     ':student_id'     => $studentId,    // key sa JSON
        //     ':attended_date'=> $date,
        //     ':platoon_id'       => $classId,
        //     ':status'         => $status,        // 'present' o 'absent'
        //     ':added_by'         => $user["user_id"],        // 'present' o 'absent'

        // ]);
    }

    $pdo->commit();
    echo json_encode(['status' => 'ok']);
      return '';
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
      return '';
}