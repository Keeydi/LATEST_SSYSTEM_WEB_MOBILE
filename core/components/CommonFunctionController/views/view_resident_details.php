
<?php 
$timestamp = strtotime($details["birthdate"]);
?>

    <!-- Personal Information Card -->
<!-- My Profile Page: Personal Information -->
  

  <div class="p-4 rounded-4" style="background: #1e1e3f">
    <!-- Static Profile Info -->
    <div class="row">
      <div class="col-md-12 mb-3"><strong>ID:</strong> <?=$details["student_id"]?></div>


      <div class="col-md-12 mb-3"><strong>Full Name:</strong> <?=$details["account_first_name"] . ' '. $details["account_middle_name"]  .' ' . $details["account_last_name"]?></div>
      <div class="col-md-12 mb-3"><strong>College:</strong> <?=$details["college_name"]?></div>
      <div class="col-md-12 mb-3"><strong>Course:</strong> <?=$details["depatment_name"]?></div>
      
      
      <div class="col-md-12 mb-3"><strong>Date of Birth:</strong> <?=date('M d, Y',$timestamp )?></div>
      <div class="col-md-12 mb-3"><strong>Age:</strong> <?php 
        $birthdate = new DateTime(date('Y-m-d', $timestamp)); // convert timestamp to DateTime
        $today = new DateTime(); // current date
        echo $age = $today->diff($birthdate)->y; // get difference in years
        ?>
      </div>

      <div class="col-md-12 mb-3"><strong>Sex:</strong> <?=$details["gender"]?></div>
      <div class="col-md-12 mb-3"><strong>Email:</strong> <?=$details["email"]?></div>
      <div class="col-md-12 mb-3"><strong>Contact Number:</strong> <?=$details["phone"]?></div>

        
      <div class="col-md-4 mb-3"><strong>Username:</strong> <?=$details["username"]?></div>
      
      
    

    </div>




    
  </div>







 