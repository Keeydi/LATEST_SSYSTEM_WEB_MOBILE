<!-- Hidden inputs -->


<div class="mb-3">
    <label for="request_type_id" class="form-label"><?=$details["select_type"]?> Type</label>
    <select class="form-select" id="request_type_id" name="request_type_id" required>
    <option selected disabled value="">Choose...</option>
    <?php 
        foreach ($type as $key => $value) {
            echo '<option value="'.$value["sub_id"].'">'.$value["name"].'</option>';
        }
    ?>
    </select>
</div>


<?php 
if($details["id"]==6) {
    ?>
    <div class="mb-3">
        <label for="rate" class="form-label">Rating (1 = Poor, 5 = Excellent)</label>
        <select class="form-select" id="rate" name="rate" required>
        <option selected disabled value="">Select Rating...</option>
        <?php 
            for ($i=1; $i <= 5 ; $i++) { 
                echo '<option value="'.$i.'">'.$i.'</option>';
            }
        ?>
        </select>
    </div>  
    <?php
}
?>



<div class="mb-3">
    <label for="description" class="form-label">Brief Description / Reason for Application</label>
    <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
</div>





<div class="mb-3">
    <label for="uesr_file_upload" class="form-label">Upload Attachment (ID or supporting document)</label>
    <input type="file" class="form-control" id="uesr_file_upload" name="uesr_file_upload[]" accept="image/*,.pdf,.doc,.docx">
</div>


<div class="mb-3">
    <label for="location" class="form-label">Specific Location (Landmark, House No., etc.) (optional)</label>
    <input type="text" class="form-control" id="location" name="location" rows="2" />
</div>
