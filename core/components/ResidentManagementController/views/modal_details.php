<style>
    input {
        color :white;
    }
</style>
<input type="hidden" name="user_type" value="5">
<div style="display: flex; gap: 10px;">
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

<!-- Birthdate, Age, Gender -->
<div style="display: flex; gap: 10px; margin-top: 5px;">
    <div style="flex: 1;">
        <label for="birthdate">Birthdate</label>
        <input type="date" id="birthdate" required onchange="calculateAge()" name="birthdate" >
    </div>
    <div style="flex: 2;">
        <label for="birthplace">Birthplace</label>
        <input type="text" id="birthplace" placeholder="Enter Birthplace" name="birthplace"  required>
    </div>
  
    
</div>

<!-- Civil Status, Birthplace -->
<div style="display: flex; gap: 10px; margin-top: 5px;">
<!-- Civil Status -->
    <div style="flex: 2; display: flex; flex-direction: column;">
        <label for="civilStatus">Civil Status</label>
        <select id="civilStatus" required style="padding: 12px; border-radius: 8px;" name="civil_status">
        <option value="" disabled selected>Select Civil Status</option>
        <option value="Single">Single</option>
        <option value="Married">Married</option>
        <option value="Widowed">Widowed</option>
        <option value="Separated">Separated</option>
        <option value="Divorced">Divorced</option>
        </select>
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

    <!-- Citizenship -->
    <div style="flex: 2; display: flex; flex-direction: column;">
        <label for="citizenship">Citizenship</label>
        <input type="text" id="citizenship" placeholder="Enter Citizenship" name="citizenship" required>
    </div>
</div>

<!-- Address and Purok Side by Side -->
<div style="display: flex; gap: 10px; margin-top: 5px;">

    <!-- Address Field -->
    <div style="flex: 2; display: flex; flex-direction: column;">
        <label for="address">Address</label>
        <input type="text" id="address" placeholder="Enter your complete address" name="address" required>
    </div>


    <div style="flex: 1; display: flex; flex-direction: column;">
        <label for="department_id">Department</label>
        <select id="department_id" required style="padding: 12px; border-radius: 8px;" name="department_id">
        <option value="" disabled selected>Select Your Department</option>
            <?php 
            foreach ($department as $key => $value) {
            ?>
                <option value="<?=$value["id"]?>"><?=$value["name"]?></option>
            <?php
            }
            ?>
        
        </select>
    </div>

    <!-- Platoon Dropdown -->
    <div style="flex: 1; display: flex; flex-direction: column;">
        <label for="platoon_id">Platoon</label>
        <select id="platoon_id" style="padding: 12px; border-radius: 8px;" name="platoon_id">
        <option value="" disabled selected>Select Your Platoon</option>
            <?php 
            if(isset($purok) && is_array($purok)) {
                foreach ($purok as $key => $value) {
                    $selected = (isset($details['platoon_id']) && $details['platoon_id'] == $value['id']) ? 'selected' : '';
                    // Check if platoon is full
                    $platoonCount = isset($value['student_count']) ? $value['student_count'] : 0;
                    $disabled = ($platoonCount >= 37) ? 'disabled' : '';
                    $fullText = ($platoonCount >= 37) ? ' (FULL)' : '';
            ?>
                <option value="<?=$value["id"]?>" <?=$selected?> <?=$disabled?>><?=$value["name"]?><?=$fullText?></option>
            <?php
                }
            }
            ?>
        
        </select>
        <small style="color: #888; font-size: 0.85em;">Note: Officers will assign username and password during enrollment</small>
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

<!-- Account Credentials (Assigned by Officer) -->
<div style="display: flex; gap: 5px; margin-top: 10px;">
    <div style="flex: 1;">
        <label for="username">Username <small style="color: #888;">(Assigned by Officer)</small></label>
        <input type="text" id="username" name="username" placeholder="Will be assigned by officer" <?=!isset($details) ? 'readonly' : ''?>>
    </div>

    <div style="flex: 1;">
        <label for="password">Password <small style="color: #888;">(Assigned by Officer)</small></label>
        <input type="password" id="password"  name="password" placeholder="Will be assigned by officer" <?=!isset($details) ? 'readonly' : ''?>>
    </div>

    <div style="flex: 1;">
        <label for="student_id">Student ID</label>
        <input type="text" id="student_id" name="student_id" placeholder="Enter Student ID" required>
    </div>
</div>
<div style="background: #1e3a5f; color: white; padding: 10px; border-radius: 5px; margin-top: 10px;">
    <small>ℹ️ <strong>Note:</strong> Username and password will be assigned by the officer during enrollment. Student ID is required.</small>
</div>

<!-- Terms & Conditions -->



