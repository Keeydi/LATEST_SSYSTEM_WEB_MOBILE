<?php 
$birthdate = strtotime($details["birthdate"]);
?>
  <h3 class="mb-4">📋 Resident Profile</h3>

  <div class="p-4 rounded-4" style="background: #1e1e3f">
    <!-- Static Profile Info -->
    <div class="row">
      <div class="col-md-4 mb-3"><strong>Full Name:</strong> <?=$details["account_first_name"] . ' '. $details["account_middle_name"]  .' ' . $details["account_last_name"]?></div>
      <div class="col-md-4 mb-3"><strong>Date of Birth:</strong> <?=date('M d, Y', $birthdate)?></div>
      <div class="col-md-4 mb-3"><strong>Age:</strong> <?php 
      $birthdate = new DateTime(date('Y-m-d', $birthdate)); // convert timestamp to DateTime
      $today = new DateTime(); // current date
      echo $age = $today->diff($birthdate)->y; // get difference in years
      ?></div>
        <div class="col-md-4 mb-3"><strong>Username:</strong> <?=$details["username"]?></div>
      <div class="col-md-4 mb-3"><strong>Barangay ID Number:</strong> <?=$details["barangay_id"]?></div>
      <div class="col-md-4 mb-3">
        <strong>Barangay ID:</strong>
        <button type="button" class="btn btn-sm btn-outline-info" >View ID</button>
      </div>
      <div class="col-md-4 mb-3"><strong>Place of Birth:</strong> <?=$details["birthplace"]?></div>
      <div class="col-md-4 mb-3"><strong>Sex:</strong> <?=$details["gender"]?></div>
      <div class="col-md-4 mb-3"><strong>Civil Status:</strong> <?=$details["civil_status"]?></div>
      
      <div class="col-md-4 mb-3"><strong>Spouse:</strong> </div>
      <div class="col-md-4 mb-3"><strong>No. of Children:</strong> </div>
    
      <div class="col-md-4 mb-3"><strong>Contact Number:</strong> <?=$details["contact_no"]?></div>
      <div class="col-md-4 mb-3"><strong>Email:</strong> <?=$details["email"]?></div>
      <div class="col-md-4 mb-3"><strong>Purok:</strong> Purok <?=$details["purok"]?></div>

    </div>
    
  </div>

