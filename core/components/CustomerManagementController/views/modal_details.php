<?php 

    if($details) {
        echo '<input type="hidden"  name="user_id" value="'.$details["user_id"].'">';
    }

?>
<div class="form-group">
    <label for="no_of_block">Block No.</label>
    <select name="no_of_block" id="no_of_block" class="form-control">
        <?php 
            $u = [
                0 => 'NO BLOCK HISTORY',
                1 => 'FIRST ATTEMPT',
                2 => 'SECOND ATTEMPT',
                3 => 'BLOCK',
            ];
            foreach ($u as $key => $value) {
                $selected =( ($details) && ($key == $details["no_of_block"]))?'selected':'';
                echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
            }
       
        ?>
      
    </select>
</div>