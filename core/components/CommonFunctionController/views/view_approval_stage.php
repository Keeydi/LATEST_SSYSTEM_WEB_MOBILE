<?php 

    if($details) {
        echo '<input type="hidden"  name="id" value="'.$details["id"].'">';
        echo '<input type="hidden"  name="updatestatus" value="yes">';
    }

    if($details["status"] == "VERIFY") {
         ?>

         <div class="form-group">
            <label for="date_scheduled">Schedule Date</label>
            <input type="datetime-local" style="color:white" id="date_scheduled" name="date_scheduled" value="" placeholder="Contact No">
        </div>
        <div class="form-group">
            <label for="or_no">OR No.</label>
            <input type="or_no" class="form-control" id="or_no" name="or_no" value="" placeholder="Official Receipt NO.">
        </div>


         <?php
    }

?>




<div class="form-group">
    <label for="status">Status</label>
    <select name="status" id="status" class="form-control">
    <?php 
            
            $status = $details["approval_status"];
            $is_approval = $details["is_approval"];


            $status = explode('|',$status);

            if(count($status) > 0) {

                if($is_approval) {
                    if ($details["status"] == 'VERIFY') {
                        $status = array_diff($status, ['PENDING', 'VERIFY']);
                    } elseif ($details["status"] == 'APPROVED') {
                        $status = array_diff($status, ['PENDING', 'VERIFY']);
                    } else {
                        $status = array_diff($status, ['PENDING', 'APPROVED']);
                    }

                    $status[] = 'DISAPPROVED';
                    $status[] = 'CANCELLED';

                }

                foreach ($status as $value) {
                    $selected =( ($details) && ($value == $details["status"]))?'selected':'';
                    echo '<option value="'.$value.'" '.$selected.'>'.$value.'</option>';
                }
            }
         
       
        ?>
    </select>
</div>
<br>
<div class="form-group">
    <label for="remarks">Remarks</label>

    <textarea id="modalMessage" rows="3" style="width:100%; padding:0.5rem;color:white" name="remarks"><?=($details)?$details["remarks"]:''?></textarea>
</div>



