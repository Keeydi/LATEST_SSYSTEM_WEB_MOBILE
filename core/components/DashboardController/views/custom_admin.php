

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
    <span>Hey there! Welcome to ISUCC - ROTC</span>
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





