<?php 

    if($details) {
        echo '<input type="hidden"  name="id" value="'.$details["id"].'">';
    }

?>

<div class="form-group">
    <label for="code">College Code</label>
    <input type="text" class="form-control" id="code" name="code" value="<?=($details)?$details["code"]:''?>" >
</div>

<div class="form-group">
    <label for="name">College Name</label>
    <input type="text" class="form-control" id="name" name="name" value="<?=($details)?$details["name"]:''?>" placeholder="name">
</div>