<?php 

    if($details) {
        echo '<input type="hidden"  name="id" value="'.$details["id"].'">';
    }

?>

<div class="form-group">
    <label for="meeting_datetime">Date & Time</label>
    <input type="datetime-local" class="form-control" id="meeting_datetime" name="meeting_datetime" value="<?=($details)?$details["meeting_datetime"]:''?>" >
</div>
<div class="form-group">
    <label for="meeting_with">Meeting With</label>
    <input type="text" class="form-control" id="meeting_with" name="meeting_with" value="<?=($details)?$details["meeting_with"]:''?>" placeholder="meeting_with">
</div>
<div class="form-group">
    <label for="purpose">Purpose</label>
    <input type="text" class="form-control" id="purpose" name="purpose" value="<?=($details)?$details["purpose"]:''?>" placeholder="Purpose">
</div>
<div class="form-group">
    <label for="location">Location</label>
    <input type="text" class="form-control" id="location" name="location" value="<?=($details)?$details["location"]:''?>" placeholder="location">
</div>
<div class="form-group">
    <label for="details">Details</label>
    <input type="text" class="form-control" id="details" name="details" value="<?=($details)?$details["details"]:''?>" placeholder="details">
</div>




<div class="form-group">
    <label for="status">Status</label>
    <select name="status" id="status" class="form-control">
    <?php 
            $u = [
                'Pending' => 'Pending',
                'Completed' => 'Completed',
                'Cancelled' => 'Cancelled'
            ];
            foreach ($u as $key => $value) {
                $selected =( ($details) && ($key == $details["status"]))?'selected':'';
                echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
            }
       
        ?>
    </select>
</div>