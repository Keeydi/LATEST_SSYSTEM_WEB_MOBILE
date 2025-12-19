    <!-- Wrapper for Image and Form -->
    <div style="display: flex; justify-content: center; align-items: flex-start; gap: 5px; padding: 180px; flex-wrap: wrap;">

    <!-- Left: SVG Illustration (Smaller) -->
    <div style="flex: 15 1 100px; display: flex; justify-content: center; align-items: center;">
        <img src="<?=$_ENV['URL_HOST']?>public/customer_template/bims-website/login/Mobile login-rafiki.svg" alt="Forgot Password Illustration" style="max-width: 550px; height: auto;">
    </div>
  <!-- Sign Up Section -->
    <section class="signup" id="signup" style="max-width: 900px; margin: auto; padding: 40px;">
    <h2>Enroll Now!</h2>
    <form action="<?=$_ENV['URL_HOST'].'authRegister' ?>" method="POST"  >
    <!-- Name Fields Side-by-Side -->
     <input type="hidden" name="user_type" value="5">
    <div style="display: flex; gap: 10px;">
       <div style="flex: 1;">
        <label for="student_id">Student ID</label>
        <input type="text" id="student_id" placeholder="XXXXXX" name="student_id" required>

        <input type="hidden"  name="sy_id" value="<?=$sy_id["id"] ?>" required>

      </div>
      <div style="flex: 1;">
        <label for="firstName">First Name</label>
        <input type="text" id="firstName" placeholder="Enter First Name" name="account_first_name" required>
      </div>
      <div style="flex: 1;">
        <label for="middleName">Middle Name</label>
        <input type="text" id="middleName" placeholder="Enter Middle Name" name="account_middle_name" required>
      </div>
      <div style="flex: 1;">
        <label for="lastName">Last Name</label>
        <input type="text" id="lastName" placeholder="Enter Last Name" name="account_last_name" required>
      </div>
    </div>


    <!-- Address and Purok Side by Side -->
    <div style="display: flex; gap: 10px; margin-top: 5px;">
    

        <!-- Purok Dropdown -->
        <div style="flex: 1; display: flex; flex-direction: column;">
            <label for="department_id">College & Course</label>
            <select id="department_id" required style="padding: 12px; border-radius: 8px;" name="department_id">
            <option value="" disabled selected>--SELECT--</option>
            <!-- Static HTML version of 19 Puroks -->
             <?php 
              foreach ($course as $key => $value) {
               ?>
                 <option value="<?=$value["id"]?>"><?=$value["college_code"]?> - <?=$value["name"]?></option>
               <?php
              }
             ?>
          
            </select>
        </div>

          <!-- Purok Dropdown -->
        <div style="flex: 1; display: flex; flex-direction: column;">
            <label for="section_id">Section</label>
            <select id="section_id" required style="padding: 12px; border-radius: 8px;" name="section_id">
            <option value="" disabled selected>--SELECT--</option>
            <!-- Static HTML version of 19 Puroks -->
             <?php 
              foreach ($section as $key => $value) {
               ?>
                 <option value="<?=$value["id"]?>"><?=$value["name"]?></option>
               <?php
              }
             ?>
          
            </select>
        </div>
    </div>

    <!-- Birthdate, Age, Gender -->
    <div style="display: flex; gap: 10px; margin-top: 5px;">
      <div style="flex: 1;">
        <label for="birthdate">Birthdate</label>
        <input type="date" id="birthdate" required onchange="calculateAge()" name="birthdate" >
      </div>
      
        <!-- Gender -->
        <div style="flex: 2; display: flex; flex-direction: column;">
            <label for="gender">Gender</label>
            <select id="gender" required style="padding: 12px; border-radius: 8px;" name="gender">
                <option value="" disabled selected>Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

    </div>


    

    <!-- Contact Info -->
    <div style="display: flex; gap: 10px; margin-top: 5px;">
        <div style="flex: 2;">
            <label for="email" style="margin-top: 10px;">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>
        <div style="flex: 2;">
            <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
        </div>
    </div>

    <!-- Account Credentials -->
    <div style="display: flex; gap: 5px;">
        <div style="flex: 1;">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Create a username" required>
        </div>

        <div style="flex: 1;">
            <label for="password">Password</label>
            <input type="password" id="password"  name="password" placeholder="Create a password" required>
        </div>

        <div style="flex: 1;">
            <label for="confirmPassword">Confirm Password</label>
            <input type="password" id="confirmPassword" placeholder="Re-enter your password" required>
        </div>
    </div>

   <!-- Terms & Conditions -->
<!-- Terms and Conditions Checkbox -->
<div >
  <label for="terms" style="margin: 0; cursor: pointer;">I agree to the Terms and Conditions</label>
  <input type="checkbox" id="terms" required onclick="showTermsIfChecked()" name="agree" value="1" style="    position: relative;
    top: -24px;
    left: -104px;">

</div>

<!-- Terms and Conditions Modal -->
<div id="termsModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
     background: rgba(0, 0, 0, 0.6); z-index: 1000; justify-content: center; align-items: center;">
  <div style="background: #191830; padding: 20px; border-radius: 10px; max-width: 500px; width: 90%; color:white;">
    <h3>Terms and Conditions</h3>
    <p style="max-height: 300px; overflow-y: auto;">
      By using our system, you acknowledge that you have read, understood, and agree to be bound by our Terms and Conditions. This includes our policies on data protection, intellectual property, and user conduct.
    </p>
    <div style="display: flex; justify-content: space-between; margin-top: 20px;">
      <button onclick="agreeToTerms()" class="btn">I Agree</button>
      <button onclick="declineTerms()" class="btn" style="background: #ccc; color: black;">I Don't Agree</button>
    </div>
  </div>
</div>



    <!-- Submit Button -->
    <input type="submit" value="Enroll Now" class="btn">
  </form>
</section>
