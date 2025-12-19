
<!-- Barangay Document Requests Page -->
<!-- Barangay Pala-o: Document Request History Page -->
<section  style="background: #2a2a4a; padding: 2rem; color: white; min-height: 100vh; border-radius: 13px;">
  <h3 class="mb-4">⚠️ User Logs</h3>

  <!-- Document Requests Table with Fixed Height -->
  <div class="p-4 rounded-4" style="background: #1e1e3f;">
    <div class="table-responsive" style="max-height: 1500px; overflow-y: auto;">
      <table id="maintable" class="table table-dark table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>User Name</th>
            <th>Description</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
            <?php
                if(isset($list) && count($list) > 0){
                    $i = 1;
                    foreach ($list as $key => $value) {
                        
                        ?>
                        <tr>
                            <td><?=$i?></td>
                            <td><?=$value["username"]?></td>
                            <td><?=$value["description"]?></td>
                            <td><?=$value["created_at"]?></td>
                        </tr>

                        <?php
                        $i++;
                    }
                } else {
                    ?>
                    <tr><td colspan="4" class="text-center ">No document requests found.</td></tr>
                    <?php
                }
            ?>
            
        </tbody>
      </table>
    </div>
  </div>


</section>
