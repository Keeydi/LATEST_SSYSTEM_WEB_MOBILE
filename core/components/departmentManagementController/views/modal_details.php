<?php 

    if($details) {
        echo '<input type="hidden"  name="id" value="'.$details["id"].'">';
    }

?>

<div class="form-group">
    <label for="name">College</label>

    <select id="college_id" class="form-control" name="college_id">
    <option value="" disabled >Select</option>
    <?php 
        foreach ($college as $key => $value) {
              $selcted = ($details) && $value["id"] ==  ($details["college_id"]) ? 'selected' : '';
        ?>
            <option value="<?=$value["id"]?>"  <?=$selcted?> ><?=$value["name"]?></option>
        <?php
        }
    ?>
    </select>
</div>



<div class="form-group">
    <label for="code">Course Code</label>
    <input type="text" class="form-control" id="code" name="code" value="<?=($details)?$details["code"]:''?>" >
</div>

<div class="form-group">
    <label for="name">Course Name</label>
    <input type="text" class="form-control" id="name" name="name" value="<?=($details)?$details["name"]:''?>" placeholder="name">
</div>


