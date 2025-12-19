    <!-- Users Table -->
    <div style="background: #2a2a4a; padding: 22px; border-radius: 16px; color:white">
      <h3 style="margin-bottom: 1rem;">📋 Platoon Management 
      </h3>
      <button class="btn  btn-primary openmodaldetails-modal" data-type="add"><i class="fa fa-plus"></i> Add New</button>
        <hr>

       
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; color: #f1f1f1;" class="table  table-dark">
          <thead style="background: #414167;">
            <tr>
              <th style="padding: 10px;">#</th>
              <th style="padding: 10px;">Name</th>
              <th style="padding: 10px;">School-Year</th>
              <th style="padding: 10px;">Officer In Charge(OIC)</th>
              <th style="padding: 10px;">Action</th>
            </tr>
          </thead>
          <tbody >
            <tbody>
                <?php
                    if(isset($list) && count($list) > 0){
                        foreach ($list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value["id"]?></td>
                                <td><?=$value["name"]?></td>
                                <td><?=$value["sy_name"]?></td>
                                <td><?=$value["username"]?></td>

                                <td>
                                    <button class="btn waves-effect waves-light btn-primary btn-sm openmodaldetails-modal" data-type="edit" data-id="<?=$value["id"]?>"><i class="fa fa-edit " ></i></button>
                                    |
                                    <button class="btn waves-effect waves-light btn-danger btn-sm delete" data-id="<?=$value["id"]?>"><i class="fa fa-times " ></i></button>
                                </td>
                            </tr>

                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6"> NO RECORD FOUND!</td>
                        </tr>

                        <?php
                    }
                ?>
            
            </tbody>
          </tbody>
        </table>
      </div>
    </div>


