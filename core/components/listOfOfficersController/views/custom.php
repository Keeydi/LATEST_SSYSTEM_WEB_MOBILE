
    <!-- Page Header -->
    <div class="pending-section" style="color: white;">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 5px;">
        <h3 style="font-size: 1.3rem; font-weight: 600;">👥 List of Officers</h3>
        <div style="flex-grow: 1; height: 2px; background-color: skyblue;"></div>
      </div>
      <p style="color: #ccc; margin-left:10px">
      </p>
    </div>



    <!-- Users Table -->
    <div style="background: #2a2a4a; padding: 22px; border-radius: 16px; margin-top: 2rem; color:white">
      <h3 style="margin-bottom: 1rem;">📋 List of Officers 
      </h3>
        <hr>
      <!-- Filters -->
      <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
        <select id="filterRole" style="flex: 1; padding: 10px; border-radius: 6px;">
          <option value="">All Roles</option>
          <option value="Officer" selected>Officer</option>
        </select>
       
        <select id="filterStatus" style="flex: 1; padding: 10px; border-radius: 6px;">
          <option value="">All Statuses</option>
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>
        <input type="text" id="searchInput" placeholder="Search username or name..." style="flex: 2; padding: 10px; border-radius: 6px;">
        <button onclick="renderUserTable()" style="padding: 0.5rem 1rem; background: #00b4d8; border: none; border-radius: 6px;">Search</button>
      </div>

      <!-- Table -->
       
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; color: #f1f1f1;">
          <thead style="background: #414167;">
            <tr>
              <th style="padding: 10px;">#</th>
              <th style="padding: 10px;">Username</th>
              <th style="padding: 10px;">Email</th>
              <th style="padding: 10px;">Role</th>
              <th style="padding: 10px;">Date Created</th>
              <th style="padding: 10px;">Status</th>
              <th style="padding: 10px;">Action</th>
            </tr>
          </thead>
          <tbody id="userTableBody">
            <?php
                echo '<script>';
                echo 'const users = ' . json_encode($list, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';';
                echo '</script>';
            ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div id="modal" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.6); align-items:center; justify-content:center;">
      <div style="background:#222; padding:2rem; border-radius:10px; width:90%; max-width:500px;">
        <h3 style="color:#00b4d8;">🔧 Update User Status</h3>
        <label>Status:</label>
        <select id="modalStatus" style="width:100%; padding:0.5rem; margin-bottom:1rem;">
          <option value="Active">Active</option>
          <option value="Inactive">Inactive</option>
        </select>
        <label>Message to User:</label>
        <textarea id="modalMessage" rows="3" style="width:100%; padding:0.5rem;"></textarea>
        <div style="margin-top:1rem; text-align:right;">
          <button onclick="closeModal()" style="margin-right:1rem;">Cancel</button>
          <button onclick="submitUpdate()" style="background:#00b4d8; border:none; padding:0.5rem 1rem;">Update</button>
        </div>
      </div>
    </div>

