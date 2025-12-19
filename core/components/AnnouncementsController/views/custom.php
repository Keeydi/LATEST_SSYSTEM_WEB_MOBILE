
<!-- Barangay Document Requests Page -->
<!-- Barangay Pala-o: Document Request History Page -->
<section  style="background: #2a2a4a; padding: 2rem; color: white; min-height: 100vh; border-radius: 13px;">
  <h3 class="mb-4">📢 Memorandum & Announcements</h3>

  <!-- Document Requests Table with Fixed Height -->
  <div class="p-4 rounded-4" style="background: #1e1e3f;">
    <div class="table-responsive" style="max-height: 1500px; overflow-y: auto;">
      <table id="maintable" class="table table-dark table-bordered table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Title</th>
            <th>Date Posted</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
            <?php
                if(isset($list) && count($list) > 0){
                    foreach ($list as $key => $value) {
                        
                        $downloadBtn = "<a href='' class='btn btn-sm btn-primary'>📥 VIEW DETAILS</a>";
                       
                          
                        ?>
                        <tr>
                            <td><?=$value["id"]?></td>
                            <td><?=$value["title"]?></td>
                            <td><?=$value["created_at"]?></td>
                            <td>
                            <button class='form-control btn btn-sm btn-primary openModalViewDocument' data-table="posts" data-folder="attachment" data-file="attachment"    data-id="<?=$value["id"]?>" >📥 VIEW DETAILS</button>
                            </td>
                        </tr>

                        <?php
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


  <!-- Notes Section -->
  <div class="mt-4 p-3 rounded-3" style="background: #1e1e3f;">
      <i class="bi bi-lightbulb-fill " style="font-size: 1.3rem;color: #ffc107;""></i>
      <span class="ms-2">Stay updated on important announcements and official memorandums from the ISUCC. These may include events, meetings, new policies, ordinances, and other community news. Click **View Details** for more information on each announcement.</span>
    </div>
</section>
