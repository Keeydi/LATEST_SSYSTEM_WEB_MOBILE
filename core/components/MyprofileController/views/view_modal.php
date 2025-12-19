<div class="row">
<!-- Personal Info -->
<div class="col-md-4 mb-3"><label>First Name</label><input type="text" class="form-control"  name="account_first_name" value="<?=$details["account_first_name"]?>" ></div>
<div class="col-md-4 mb-3"><label>Middle Name</label><input type="text" class="form-control" name="account_middle_name" value="<?=$details["account_middle_name"]?>"></div>
<div class="col-md-4 mb-3"><label>Last Name</label><input type="text" class="form-control" name="account_last_name" value="<?=$details["account_last_name"]?>"></div>
<div class="col-md-4 mb-3"><label>Username</label><input type="text" class="form-control" name="username" value="<?=$details["username"]?>"></div>

<div class="col-md-4 mb-3"><label>Date of Birth</label><input type="date" class="form-control" name="birthdate" value="<?=$details["birthdate"]?>"></div>
<div class="col-md-4 mb-3"><label>Place of Birth</label><input type="text" class="form-control" name="birthplace" value="<?=$details["birthplace"]?>"></div>
<div class="col-md-4 mb-3"><label>Sex</label>
<select class="form-select" name="gender">
        <option value="">Select</option>
        <option value="Male" <?=($details["gender"]=="Male"?"selected" :"") ?>>Male</option>
        <option value="Female" <?=($details["gender"]=="Female"?"selected" :"") ?> >Female</option>
</select>
</div>

<!-- Civil & Spouse -->
<div class="col mb-3">
    <label>Civil Status</label>
    <select class="form-select" name="civil_status" >
        <option value="" disabled selected>Select Civil Status</option>
        <option value="Single" <?=($details["civil_status"]=="Single"?"selected" :"") ?>  >Single</option>
        <option value="Married" <?=($details["civil_status"]=="Married"?"selected" :"") ?> >Married</option>
        <option value="Widowed" <?=($details["civil_status"]=="Widowed"?"selected" :"") ?> >Widowed</option>
        <option value="Separated" <?=($details["civil_status"]=="Separated"?"selected" :"") ?> >Separated</option>
        <option value="Divorced" <?=($details["civil_status"]=="Divorced"?"selected" :"") ?> >Divorced</option>
    </select>
</div>
<div class="col-md-6 mb-3"><label>Religion</label><input type="text" class="form-control" name="religion" value="<?=$details["religion"]?>"></div>


<!-- Contact & Socio-economic -->
<div class="col-md-6 mb-3"><label>Mobile Number</label><input type="text" class="form-control" name="phone" value="<?=$details["phone"]?>"></div>
<div class="col-md-6 mb-3"><label>Email</label><input type="email" class="form-control" name="email" value="<?=$details["email"]?>"></div>
<div class="col-md-12 mb-3"><label>Complete Address</label><input type="text" class="form-control" name="address" value="<?=$details["address"]?>"></div>




</div>