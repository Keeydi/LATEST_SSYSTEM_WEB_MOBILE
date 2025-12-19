
  <div style="flex: 1; min-width: 450px; max-width: 100%; padding: 0; border-radius: 16px; color: #f1f1f1; font-family: 'Segoe UI', sans-serif; margin-top:1%; margin-bottom: 20px;">

    <!-- Page Header -->
    <div class="pending-section" style="color: white;">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 5px;">
        <h3 style="font-size: 1.3rem; font-weight: 600;">👐 Attendance Record</h3>
        <div style="flex-grow: 1; height: 2px; background-color: skyblue;"></div>
      </div>
    </div>

    <!-- Summary Cards -->


    <!-- Applications Table -->
    <div style="background: #2a2a4a; padding: 22px; border-radius: 16px; margin-top: 2rem;">
      <h3 style="margin-bottom: 1rem;">📋 Attendance Record</h3>

      <!-- Filters -->
     <!-- Search Filters will be injected here -->
      <div class="row g-2 mb-3" id="searchFilters">

      </div>

      <!-- Table -->
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; color: #f1f1f1;" id="tableMain">
          <thead style="background: #414167;">
            <tr>
              <th style="padding: 10px;">#</th>
              <th style="padding: 10px;">SY</th>
              <th style="padding: 10px;">Platoon Name</th>
              <th style="padding: 10px;">OIC</th>
              <th style="padding: 10px;">Student ID</th>
              <th style="padding: 10px;">Student Name</th>
              <th style="padding: 10px;">College</th>
              <th style="padding: 10px;">Course</th>
              <th style="padding: 10px;">Section</th>
              <th style="padding: 10px;">Date</th>
              <th style="padding: 10px;">Time IN AM</th>
              <th style="padding: 10px;">Time OUT AM</th>
              <th style="padding: 10px;">Time IN PM</th>
              <th style="padding: 10px;">Time OUT PM</th>
              <th style="padding: 10px;">Status</th>
              <th style="padding: 10px;">Remarks</th>
            </tr>
          </thead>
            <tbody >
               <?php
              if(isset($list) && count($list) > 0){
                  $i = 1;
                  foreach ($list as $key => $value) {
                      ?>
                      <tr>
                          <td style="padding: 10px;"><?=$i++?></td>
                          <td style="padding: 10px;"><?=$value["sy_name"]?></td>
                          <td style="padding: 10px;"><?=$value["p_name"]?></td>
                          <td style="padding: 10px;"><?=$value["oic_name"]?></td>
                          <td style="padding: 10px;"><?=$value["student_id"]?></td>
                          <td style="padding: 10px;"><?=$value["s_name"]?></td>
                          <td style="padding: 10px;"><?=$value["college_name"]?></td>
                          <td style="padding: 10px;"><?=$value["depatment_name"]?></td>
                          <td style="padding: 10px;"><?=$value["section_name"]?></td>
                          <td style="padding: 10px;"><?=$value["attended_date"]?></td>
                          <td style="padding: 10px;"><?=$value["time_in_am"]?></td>
                          <td style="padding: 10px;"><?=$value["time_out_am"]?></td>
                          <td style="padding: 10px;"><?=$value["time_in_pm"]?></td>
                          <td style="padding: 10px;"><?=$value["time_out_pm"]?></td>

                          <td style="padding: 10px;"><?=$value["status_html"]?></td>
                          <td style="padding: 10px;"><?=$value["remarks"]?></td>
                   
                      </tr>

                      <?php
                  }
              } 
          ?>
            </tbody>
        </table>
      </div>
    </div>


  </div>
