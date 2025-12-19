 <!-- Dashboard Header -->
<h2 class="dashboard-title" >
  Barangay Pala-o Purok President Dashboard
</h2>


<!-- Overview Container -->
<div class="overview-container" style="
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
  margin-bottom: 2rem;
">

  <!-- Welcome message  -->
<div style="
  flex: 1 1 60%;
  background: #1e1e3f;
  border-radius: 10px;
  padding: 16px 24px;
  display: flex;
  align-items: center;
  color: #fff;
  min-height: 77px;
">
  <div style="display: flex; gap: 2rem; align-items: center;">
    <i class="bi bi-chat-smile-fill" style="font-size: 1.5rem;"></i>
    <span>Hey there! Welcome to Barangay Pala-o's online hub — we're here to help!</span>
  </div>
</div>


  <!-- User Info Box -->
<div style="
  flex: 1 1 38%;
  background: #1e1e3f;
  border-radius: 10px;
  padding: 16px 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  color: #fff;
  min-height: 77px;
">
  <span style="opacity: 0.8;">User Logged In:</span>
  <span style="font-weight: bold; font-size: 1.1rem;">
    <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?>
  </span>
</div>

</div>


<!-- Page Header -->
    <div class="pending-section" style="color: white;">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 5px;">
        <h3 style="font-size: 1.3rem; font-weight: 600;">📑 Barangay Applications</h3>
        <div style="flex-grow: 1; height: 2px; background-color: skyblue;"></div>
      </div>
      <p style="color: #ccc; margin-left:10px">Manage Brgy. ID, Solo Parent, PWD, and Senior Citizen applications across 19 Puroks.</p>
    </div>
 <!-- Summary Cards -->
    <div style="display: flex; justify-content: space-between; flex-wrap: nowrap; gap: 10px; margin-top: 1.5rem;">
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalRequests" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">📦 Total Applications</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalPending" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">⏳ Pending</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalVerify" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">⏳ Verify</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalApproved" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">✅ Approved</h6>
      </div>
    </div>
 <?php
    echo '<script>';
    echo 'const viewlist = ' . json_encode($list, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';';
    echo '</script>';
?>    


<br>
 <!-- Page Header -->
    <div class="pending-section" style="color: white;">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 5px;">
        <h3 style="font-size: 1.3rem; font-weight: 600;">📜 Barangay Certification & Permit Requests</h3>
        <div style="flex-grow: 1; height: 2px; background-color: skyblue;"></div>
      </div>
      <p style="color: #ccc; margin-left:10px">Request official documents such as certifications, permits, or affidavits issued by the barangay.</p>
    </div>

    <!-- Summary Cards -->
    <div style="display: flex; justify-content: space-between; flex-wrap: nowrap; gap: 10px; margin-top: 1.5rem;">
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalRequests2" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">📦 Total Request</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalPending2" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">⏳ Pending</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalVerify2" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">⏳ Verify</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalApproved2" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">✅ Approved</h6>
      </div>
    </div>
<?php
    echo '<script>';
    echo 'const viewlist2 = ' . json_encode($list2, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';';
    echo '</script>';
?>    


<br>
     <!-- Page Header -->
    <div class="pending-section" style="color: white;">
      <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 5px;">
        <h3 style="font-size: 1.3rem; font-weight: 600;">👐 Barangay Assistance Programs</h3>
        <div style="flex-grow: 1; height: 2px; background-color: skyblue;"></div>
      </div>
      <p style="color: #ccc; margin-left:10px">View Barangay Pala-o Assistance Programs and apply for available support services.</p>
    </div>

    <!-- Summary Cards -->
    <div style="display: flex; justify-content: space-between; flex-wrap: nowrap; gap: 10px; margin-top: 1.5rem;">
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalRequests3" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">📦 Total Assistance Programs</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalPending3" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">⏳ Pending</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalVerify3" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">⏳ Verify</h6>
      </div>
      <div style="flex: 0 0 24%; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center;">
        <h5 id="totalApproved3" style="background-color: #00b4d8; padding: 10px 25px; border-radius: 999px;">0</h5>
        <h6 style="color: #a8c4ff;">✅ Approved</h6>
      </div>
    </div>

    <?php
    echo '<script>';
    echo 'const viewlist3 = ' . json_encode($list3, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';';
    echo '</script>';
?>    