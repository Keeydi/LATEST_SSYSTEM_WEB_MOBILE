
    <!-- Page Header -->
    <div class="pending-section" style="color: white;">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 5px;">
        <h3 style="font-size: 1.3rem; font-weight: 600;">👥 Students Management</h3>
        <div style="flex-grow: 1; height: 2px; background-color: skyblue;"></div>
      </div>
      <p style="color: #ccc; margin-left:10px">
        Manage Students 
      </p>
    </div>

  

    <!-- Users Table -->
    <div style="background: #2a2a4a; padding: 22px; border-radius: 16px; margin-top: 2rem; color:white">
      <h3 style="margin-bottom: 1rem;">📋 Students Table 
       
      </h3>

      <!-- <button class="btn  btn-primary openmodaldetails-modal" data-type="add"><i class="fa fa-plus"></i> Add New</button> -->

        <hr>
      <!-- Filters -->
   

      <!-- Search Filters will be injected here -->
      <div class="row g-2 mb-3" id="searchFilters">

      </div>


      <!-- Table -->
       
      <div class="table-responsive">
        <table  style="width: 100%" id="studentTable">
          <thead style="background: #414167;">
            <tr>
              <th style="padding: 10px;">#</th>
              <th style="padding: 10px;">Student ID</th>
              <th style="padding: 10px;">SY</th>
              <th style="padding: 10px;">College Code</th>
              <th style="padding: 10px;">Course Name</th>
              <th style="padding: 10px;">Section</th>
              <th style="padding: 10px;">Full Name</th>
              <th style="padding: 10px;">Birthdate</th>
              <th style="padding: 10px;">Gender</th>
              <th style="padding: 10px;">Contact NO.</th>
              <th style="padding: 10px;">Email</th>
              <th style="padding: 10px;">Date Created</th>
              <th style="padding: 10px;">User Status</th>
              <th style="padding: 10px;">Status</th>
              <th style="padding: 10px;">Profile</th>
              <th style="padding: 10px;">Action</th>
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
                          <td style="padding: 10px;"><?=$value["student_id"]?></td>
                          <td style="padding: 10px;"><?=$value["sy_name"]?></td>
                          <td style="padding: 10px;"><?=$value["college_name"]?></td>
                          <td style="padding: 10px;"><?=$value["depatment_name"]?></td>
                          <td style="padding: 10px;"><?=$value["section_name"]?></td>
                          <td style="padding: 10px;"><?=$value["full_name"]?></td>
                          <td style="padding: 10px;"><?=$value["birthplace"]?></td>
                          <td style="padding: 10px;"><?=$value["gender"]?></td>
                          <td style="padding: 10px;"><?=$value["phone"]?></td>
                          <td style="padding: 10px;"><?=$value["email"]?></td>
                          <td style="padding: 10px;"><?=$value["dateCreated"]?></td>
                          <td style="padding: 10px;"><?=$value["status"]?></td>
                          <td style="padding: 10px;"><?=$value["val_status"]?></td>
                          <td style="padding: 10px;"><button class='form-control btn btn-sm btn-info openProfileModal' data-table="users" data-folder="user_folder" data-file="uesr_file_upload"    data-id="<?=$value["id"]?>"  ><i class="fa bi-person-circle" aria-hidden="true"></i> View</button></td>
                          <td style="padding: 10px;"><?=$value["button"]?></td>
                      </tr>

                      <?php
                  }
              } 
          ?>
          </tbody>
        </table>
      </div>
    </div>

