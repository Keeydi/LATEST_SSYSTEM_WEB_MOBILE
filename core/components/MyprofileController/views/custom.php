

<!-- Overview Container -->
<div class="overview-container" style="
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
  margin-bottom: 2rem;
">

<?php 
$timestamp = strtotime($_SESSION["birthdate"]);
?>

    <!-- Personal Information Card -->
<!-- My Profile Page: Personal Information -->
<section class="main-content1" style="background: #2a2a4a; padding: 2rem; color: white; min-height: 90vh; border-radius: 13px;">
  
  <h3 class="mb-4">📋 My Profile </h3>

  <div class="p-4 rounded-4" style="background: #1e1e3f">
    <!-- Static Profile Info -->
    <div class="row">
      <div class="col-md-12 mb-3"><strong>Status:</strong> </div>

      <div class="col-md-4 mb-3"><strong>Full Name:</strong> <?=$_SESSION["account_first_name"] . ' '. $_SESSION["account_middle_name"]  .' ' . $_SESSION["account_last_name"]?></div>
      <div class="col-md-4 mb-3"><strong>Date of Birth:</strong> <?=date('M d, Y',$timestamp )?></div>
      <div class="col-md-4 mb-3"><strong>Age:</strong> <?php 
      
      $birthdate = new DateTime(date('Y-m-d', $timestamp)); // convert timestamp to DateTime
      $today = new DateTime(); // current date
      echo $age = $today->diff($birthdate)->y; // get difference in years
      ?></div>
        <div class="col-md-4 mb-3"><strong>Username:</strong> <?=$_SESSION["username"]?></div>
    
      <div class="col-md-4 mb-3"><strong>Place of Birth:</strong> <?=$_SESSION["birthplace"]?></div>
      <div class="col-md-4 mb-3"><strong>Sex:</strong> <?=$_SESSION["gender"]?></div>
      <div class="col-md-4 mb-3"><strong>Civil Status:</strong> <?=$_SESSION["civil_status"]?></div>
      
    
      <div class="col-md-4 mb-3"><strong>Contact Number:</strong> <?=$_SESSION["phone"]?></div>
      <div class="col-md-4 mb-3"><strong>Email:</strong> <?=$_SESSION["email"]?></div>

    </div>
   
    <!-- Edit Button -->
    <div class="text-end mt-3">
      <button class="btn btn-outline-light openmodaldetails-modal" >
        🖊️ Update Information
      </button>
      <!-- Add beside Update Info button -->
      <button type="button" class="btn btn-outline-warning ms-2 openmodalUserdetails" data-type="edit" data-id="<?=$_SESSION["user_id"]?>" >
        🔐 Change Login Info
      </button>

    </div>
    
  </div>



  <div style="display: flex; flex-wrap: wrap; gap: 1rem; width: 100%;">

  <!-- Reminder Notice -->
  <div style="
    flex: 1 1 48%;
    background: #1e1e3f;
    border-radius: 10px;
    padding: 16px 24px;
    display: flex;
    align-items: center;
    color: #fff;
    min-height: 80px;
    margin-top: 60px;
  ">
    <div style="display: flex; gap: 1rem; align-items: center;">
      <i class="bi bi-info-circle-fill" style="font-size: 1.5rem;"></i>
      <span>
        <strong>Reminder:</strong> Please keep your personal information up to date. Accurate records ensure smoother ROTC services, transactions, and access to social welfare programs in ROTC.
      </span>
    </div>
  </div>

  <!-- Data Privacy Notice -->
  <div style="
    flex: 1 1 48%;
    background: #1e1e3f;
    border-radius: 10px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    color: #fff;
    min-height: 80px; 
    margin-top: 60px;
  ">
    <div style="display: flex; gap: 1rem; align-items: center;">
      <i class="bi bi-shield-lock-fill" style="font-size: 1.5rem;"></i>
      <span>
        <strong>Data Privacy:</strong> Your personal information is protected. ROTC System are committed to safeguarding your data in compliance with privacy and security standards.
      </span>
    </div>
  </div>

</div>



  <!-- Scripts -->
  <script>
    function toggleSpouseChildren(value) {
      const spouse = document.getElementById('spouseInfo');
      const childrenInputs = document.getElementById('childrenInputs');
      spouse.style.display = value === "Married" ? "block" : "none";
      childrenInputs.style.display = value === "Married" ? "block" : "none";
    }

    function renderChildrenInputs() {
      const count = parseInt(document.getElementById('numChildren').value) || 0;
      const container = document.getElementById('childrenInputs');
      container.innerHTML = "";

      for (let i = 0; i < count; i++) {
        var id = i+1;
        container.innerHTML += `
          <div class="border p-3 rounded mb-3">
            <h6 class="text-light">New Child ${i + 1}</h6>
            <div class="row">
              <div class="col-md-4 mb-2"><input type="text" class="form-control" placeholder="Full Name" name="childrennew[NEW`+id+`][full_name]" ></div>
              <div class="col-md-4 mb-2"><input type="date" class="form-control" placeholder="Birth Date" name="childrennew[NEW`+id+`][birthdate]" ></div>
              <div class="col-md-4 mb-2"><input type="text" class="form-control" placeholder="Birth Place" name="childrennew[NEW`+id+`][birth_place]" ></div>
              <div class="col-md-4 mb-2"><input type="number" class="form-control" placeholder="Age" min="0" name="childrennew[NEW`+id+`][age]" ></div>
              <div class="col-md-4 mb-2"><input type="text" class="form-control" placeholder="Religion" name="childrennew[NEW`+id+`][religion]" ></div>
              <div class="col-md-4 mb-2"><input type="file" class="form-control" accept=".pdf,.jpg,.png" ></div>
            </div>
          </div>
        `;
      }
    }

    // Initialize children inputs on modal open
    document.addEventListener('DOMContentLoaded', renderChildrenInputs);

    
  document.querySelector('#changeCredentialsModal form').addEventListener('submit', function (e) {
    const pass = document.getElementById('newPassword').value;
    const confirm = document.getElementById('confirmPassword').value;
    if (pass !== confirm) {
      e.preventDefault();
      alert("Passwords do not match!");
    }
  });

  </script>

  <script>
  document.addEventListener("DOMContentLoaded", function () {
    const collapseElement = document.getElementById('residentServices');
    const toggleLink = collapseElement.previousElementSibling;
    const arrowIcon = toggleLink.querySelector('.toggle-arrow');

    collapseElement.addEventListener('show.bs.collapse', () => {
      arrowIcon.classList.remove('bi-chevron-down');
      arrowIcon.classList.add('bi-chevron-up');
    });

    collapseElement.addEventListener('hide.bs.collapse', () => {
      arrowIcon.classList.remove('bi-chevron-up');
      arrowIcon.classList.add('bi-chevron-down');
    });
  });
</script>

</section>


</section>

    <script>
 
</script>



    <!-- First Row -->
    <div class="first-row-db-overview" style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 2rem;"></div>
</section>

     
             
</section>