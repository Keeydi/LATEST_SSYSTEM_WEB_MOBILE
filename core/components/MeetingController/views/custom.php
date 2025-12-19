
<div style="
  flex: 1;
  min-width: 450px;
  max-width: 100%;
  background: #2a2a4a;
  padding: 22px;
  border-radius: 16px;
  color: #f1f1f1;
  font-family: 'Segoe UI', sans-serif; margin-top:1%; margin-bottom: 20px;
">

  <!-- Total Pendings Section -->
<div class="pending-section" style=" color: white; font-family: 'Segoe UI', sans-serif;">
  <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
    <h3 style="font-size: 1.3rem; font-weight: 600; white-space: nowrap;">
     📊 Meeting Appointments Overview
    </h3>
    <div style="flex-grow: 1; height: 1.5px; background-color: skyblue;"></div>
  </div>


  <div style="
    display: flex;
    justify-content: space-between;
    flex-wrap: nowrap;
    gap: 10px;
  ">
    <!-- Today -->
    <div id="todayCount" style="
      flex: 0 0 23%;
      background-color: #393964;
      border-radius: 1rem;
      padding: 1.25rem;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    " 
    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'"
    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
       <div style="
        background-color: #00b4d8;
        display: inline-block;
        padding: 6px 25px;
        border-radius: 999px;
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
      " id="totalToday">0</div>
      <div style="width: 100%; text-align: center;">
      <h6 style="margin: 0 auto;
    font-size: 14px !important;
    color: #fff;
    padding: 5px;
    width: 45%;
    border-radius: 15px;
    text-align: center;
    display: inline-block; background-color:rgb(115, 128, 155);">Today</h6>
    </div>
</div>
    

    <!-- Upcoming -->
    <div id="upcomingCount" style="
      flex: 0 0 23%;
      background-color: #393964;
      border-radius: 1rem;
      padding: 1.25rem;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    " 
    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'"
    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
       <div style="
        background-color: #00b4d8;
        display: inline-block;
        padding: 6px 25px;
        border-radius: 999px;
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
      " id="totalUpcoming">0</div>
      <div style="width: 100%; text-align: center;">
      <h6 style="margin: 0 auto;
    font-size: 14px !important;
    color: #fff;
    padding: 5px;
    width: 45%;
    border-radius: 15px;
    text-align: center;
    display: inline-block; background-color: #00b4d8">Upcoming</h6>
    </div>
</div>


    <!-- Completed -->
    <div id="completedCount" style="
      flex: 0 0 23%;
      background-color: #393964;
      border-radius: 1rem;
      padding: 1.25rem;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    " 
    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'"
    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
      <div style="
        background-color: #00b4d8;
        display: inline-block;
        padding: 6px 25px;
        border-radius: 999px;
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
      " id="totalCompleted">0</div>
      <div style="width: 100%; text-align: center;">
      <h6 style="margin: 0 auto;
    font-size: 14px !important;
    color: #fff;
    padding: 5px;
    width: 45%;
    border-radius: 15px;
    text-align: center;
    display: inline-block; background-color: #38b000">Completed</h6>
    </div>
</div>

    <!-- Cancelled -->
    <div id="cancelledCount" style="
      flex: 0 0 23%;
      background-color: #393964;
      border-radius: 1rem;
      padding: 1.25rem;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    " 
    onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'"
    onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
      <div style="
        background-color: #00b4d8;
        display: inline-block;
        padding: 6px 25px;
        border-radius: 999px;
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
      " id="totalCancelled">0</div>
      <div style="width: 100%; text-align: center;">
  
  <h6 style="
    margin: 0 auto;
    font-size: 14px !important;
    color: #fff;
    background-color: #d00000;
    padding: 5px;
    width: 45%;
    border-radius: 15px;
    text-align: center;
    display: inline-block;
  ">
    Cancelled
  </h6>
</div>

    </div>

  </div>
</div>
</div>


    <!-- Users Table -->
    <div style="background: #2a2a4a; padding: 22px; border-radius: 16px; margin-top: 2rem; color:white">
      <h3 style="margin-bottom: 1rem;">🗓️ Meeting Appointments
      </h3>
        <p style=" color: #ccc;">
          View and manage your scheduled meeting appointments with ISUCC staff, officials, or community organizations.
        </p>

      <button class="btn  btn-primary openmodaldetails-modal" data-type="add"><i class="fa fa-plus"></i> Add New</button>
        <hr>
      <!-- Filters -->
      <div style="display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
        <input type="text" id="searchInput" placeholder="Search username or name..." style="flex: 4; padding: 10px; border-radius: 6px;">
        <select id="filterStatus" style="flex: 1; padding: 10px; border-radius: 6px;">
          <option value="">All Statuses</option>
          <option value="Today">Today</option>
          <option value="Upcoming">Upcoming</option>
          <option value="Completed">Completed</option>
          <option value="Cancelled">Cancelled</option>
        </select>
        <button onclick="renderUserTable()" style="padding: 0.5rem 1rem; background: #00b4d8; border: none; border-radius: 6px;">Search</button>
      </div>

      <!-- Table -->
       
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; color: #f1f1f1;">
          <thead style="background: #414167;">
            <tr>
              <th style="padding: 10px;">Date</th>
              <th style="padding: 10px;">Time</th>
              <th style="padding: 10px;">With</th>
              <th style="padding: 10px; width: 28%;">Purpose</th>
              <th style="padding: 10px;">Location</th>
              <th style="padding: 10px;">Status</th>
              <th style="padding: 10px;">Details</th>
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

