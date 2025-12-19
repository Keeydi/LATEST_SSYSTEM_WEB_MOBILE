<?php 

    if($details) {
        echo '<input type="hidden"  name="id" value="'.$details["id"].'">';
    }

?>

<style>
    #tableModal_filter {
        display: none;
    }
</style>

<div class="form-group">
    <label for="name">Platoon Name</label>
    <select id="name" class="form-control" name="name" required>
        <option value="" disabled>Select Platoon</option>
        <option value="ALPHA 1" <?=($details && $details["name"] == "ALPHA 1") ? 'selected' : ''?>>ALPHA 1</option>
        <option value="ALPHA 2" <?=($details && $details["name"] == "ALPHA 2") ? 'selected' : ''?>>ALPHA 2</option>
        <option value="ALPHA 3" <?=($details && $details["name"] == "ALPHA 3") ? 'selected' : ''?>>ALPHA 3</option>
        <option value="BRAVO 1" <?=($details && $details["name"] == "BRAVO 1") ? 'selected' : ''?>>BRAVO 1</option>
        <option value="BRAVO 2" <?=($details && $details["name"] == "BRAVO 2") ? 'selected' : ''?>>BRAVO 2</option>
        <option value="BRAVO 3" <?=($details && $details["name"] == "BRAVO 3") ? 'selected' : ''?>>BRAVO 3</option>
        <option value="CHARLIE 1" <?=($details && $details["name"] == "CHARLIE 1") ? 'selected' : ''?>>CHARLIE 1</option>
        <option value="CHARLIE 2" <?=($details && $details["name"] == "CHARLIE 2") ? 'selected' : ''?>>CHARLIE 2</option>
        <option value="CHARLIE 3" <?=($details && $details["name"] == "CHARLIE 3") ? 'selected' : ''?>>CHARLIE 3</option>
    </select>
    <small class="form-text text-muted">Select a platoon from the dropdown. Maximum 37 students per platoon.</small>
</div>



<div class="row">

        <div class="col-sm-6">

            <div class="form-group">
                <label for="name">School Year</label>
                <select id="sy_id" class="form-control" name="sy_id" readonly>
                <option value="" >Select</option>
                <?php 
                    foreach ($sy as $key => $value) {
                        $selcted = (($details) && $value["id"] ==  ($details["sy_id"]) ) ? 'selected' :   (($value["active"]==1) ? 'selected' : '') ;
                    ?>
                        <option value="<?=$value["id"]?>"  <?=$selcted?> ><?=$value["name"]?></option>
                    <?php
                    }
                ?>
                </select>
            </div>
        </div>

        <div class="col-sm-6">

                <div class="form-group">
                    <label for="name">Officer in Charge(OIC)</label>

                    <select id="user_id" class="form-control" name="user_id">
                    <option value="" disabled >Select</option>
                    <?php 
                        foreach ($users as $key => $value) {
                        $selcted = ($details) && $value["id"] ==  ($details["user_id"]) ? 'selected' : '';
                        ?>
                            <option value="<?=$value["id"]?>"  <?=$selcted?> ><?=$value["name"]?></option>
                        <?php
                        }
                    ?>
                    </select>
                </div>

        </div>

</div>



<hr>
<?php if(isset($current_student_count)): ?>
<div class="alert alert-info" style="background: #1e3a5f; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
    <strong>Platoon Capacity:</strong> <?=$current_student_count?>/37 students assigned. 
    <strong>Remaining slots:</strong> <?=$remaining_slots?>
    <span class="student-count-display" style="float: right; font-weight: bold; color: #4ecdc4;">Selected: 0/37</span>
    <?php if($remaining_slots <= 0): ?>
        <span style="color: #ff6b6b; font-weight: bold;">⚠️ PLATOON IS FULL!</span>
    <?php endif; ?>
</div>
<?php else: ?>
<div class="alert alert-info" style="background: #1e3a5f; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
    <strong>Platoon Capacity:</strong> Maximum 37 students per platoon.
    <span class="student-count-display" style="float: right; font-weight: bold; color: #4ecdc4;">Selected: 0/37</span>
</div>
<?php endif; ?>
<h5>Filter By:</h5>
<!-- Search Filters will be injected here -->
<div class="row g-2 mb-3 mt-2" id="searchFilters">

</div>


<div class="table-responsive">
<table style="width: 100%; border-collapse: collapse; color: #f1f1f1;" class="table  table-dark" id="tableModal">
    <thead style="background: #414167;">
    <tr>
        <th style="padding: 10px;"> <input class="form-check-input btn-sm" type="checkbox" id="checkAll"></th>
        <th style="padding: 10px;">Student ID</th>
        <th style="padding: 10px;">Student Name</th>
        <th style="padding: 10px;">College Name</th>
        <th style="padding: 10px;">Course Name</th>
        <th style="padding: 10px;">Section</th>
    </tr>
    </thead>
    <tbody>
        <?php 
            if($list) {
                foreach ($list as $key => $value) {
                    echo "<tr>";
                    echo '<td> <input type="hidden" class="deleted" name="data['.$value["id"].'][deleted]" value="'.$value["deleted"].'" > <input type="hidden" name="data['.$value["id"].'][id]" value="'.$value["ps_id"].'" ><div class="form-check"> <input class="form-check-input btn-sm checkItem" type="checkbox" name="data['.$value["id"].'][user_id]" '.(($value["deleted"]=='0')?'checked':'').' value="'.$value["id"].'" id="flexCheckDefault'.$value["id"].'"></div></td>';
                    echo "<td>".$value['student_id']."</td>";
                    echo "<td>".$value['full_name']."</td>";
                    echo "<td>".$value['college_name']."</td>";
                    echo "<td>".$value['depatment_name']."</td>";
                    echo "<td>".$value['section_name']."</td>";
                    echo "</tr>";

                }
            }
        ?>
    
    </tbody>
</table>
</div>
<script>
    $(document).ready(function() {

        
        var doctorTable = $('#tableModal').DataTable({
            paging: false,
            info : false
        });

        $('#tableModal thead th').each(function(index) {
        var title = $(this).text().trim();

        // Skip columns
        if (['action', '#','rate','time in am', 'time out am', 'time in pm', 'time out pm','total',''].includes(title.toLowerCase())) return;

        var inputId = 'search_' + title
            .replace(/\s+/g, '_')
            .replace(/[^\w\-]/g, '')
            .toLowerCase();

        // 🧠 Check if column name contains "date"
        if (title.toLowerCase().includes('date')) {
            // 📅 Date range inputs
            $('#searchFilters').append(`
            <div class="col-md-2 mt-2">
                <label class="form-label">${title} From</label>
                <input type="date" class="form-control form-control-sm" id="${inputId}_from">
            </div>
            <div class="col-md-2 mt-2">
                <label class="form-label">${title} To</label>
                <input type="date" class="form-control form-control-sm" id="${inputId}_to">
            </div>
            `);

            // 🎯 Date range filtering logic
            $(document).on('change', `#${inputId}_from, #${inputId}_to`, function() {
            var minDate = $(`#${inputId}_from`).val();
            var maxDate = $(`#${inputId}_to`).val();

            // Custom filter for date range
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var dateValue = data[index]; // column data
                if (!dateValue) return true;

                var date = new Date(dateValue);
                var min = minDate ? new Date(minDate) : null;
                var max = maxDate ? new Date(maxDate) : null;

                if ((min && date < min) || (max && date > max)) {
                return false;
                }
                return true;
            });

            doctorTable.draw();
            $.fn.dataTable.ext.search.pop(); // clean filter after applying
            });

        } else {
            // 🔍 Regular text filter
            $('#searchFilters').append(`
            <div class="col-md-2 mt-2">
                <label for="${inputId}" class="form-label">${title}</label>
                <input type="text" class="form-control form-control-sm" id="${inputId}" placeholder="Search ${title}">
            </div>
            `);

            $(document).on('keyup change', '#' + inputId, function() {
            doctorTable.column(index).search(this.value).draw();
            });
        }
        });
    });
</script>