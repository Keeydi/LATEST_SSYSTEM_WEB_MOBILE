<header>
  <a href="#" class="logo"><span> ISUCC-ROTC</span></a>

  <div class="bx bx-menu" id="menu-icon"></div>

  <ul class="navbar">
    <li><a href="index?page=register">Enroll Now</a></li>
    <li><a href="index">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="#brgy.-officials">Officials</a></li>
    <li><a href="#announcements">Announcements</a></li>
    <?php
      if(isset($_SESSION["username"])) {
        ?>
        <li><a href=""><?=$_SESSION["email"]?></a></li>
        <li><a href="<?=($_ENV['URL_HOST'] ?? 'http://localhost/LATEST_SSYSTEM_WEB_MOBILE/core/').'userLogout'?>">Logout</a></li>
        <?php
      } else {

    ?>
    <div class="icon-container" id="login_icon">
        <i class="fas fa-user" id="login_icon"></i>
      </div>

      <div class="popup" id="login-popup">
        <div class="popup-content">
            <span class="close" id="close-login-popup">&times;</span>
            <div class="login-box">
            <h2>LOGIN</h2>
            <form action="<?=($_ENV['URL_HOST'] ?? 'http://localhost/LATEST_SSYSTEM_WEB_MOBILE/core/').'auth' ?>" id="loginForm" method="POST" >
                <input type="hidden" name="login_type" value="customer">
                <div class="user-box">
                <input type="text" id="email" name="email" required="">
                <label>Email or Student ID</label>
                </div>
                <div class="user-box">
                <input type="password" id="password" name="password" required="">
                <label>Password</label>
                </div>

                <!-- Submit button instead of anchor tag -->
                <button type="submit" class="login-btn">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                Login
                </button>

                <!-- Message display -->
                <div id="message" style="text-align:center; margin-top:10px; font-weight: bold;"></div>

                <div class="text-body-secondary"
                style="font-size: 0.8rem; cursor: pointer; text-decoration: none; text-align: center; margin-top: 15px; margin-bottom: 5px;"
                onmouseover="this.style.textDecoration='underline'"
                onmouseout="this.style.textDecoration='none'" >
                
                <a href="<?=($_ENV['URL_HOST'] ?? 'http://localhost/LATEST_SSYSTEM_WEB_MOBILE/core/').'forgot_password' ?>">Forgot password?</a>
                </div>

                <hr style="border: none; height: 0.3px; background-color: #0a1394; width: 65%; text-align: center; margin: 12px auto;">

            </form>
            </div>
        </div>
        </div>

      
      <?php 
      }
      ?>
    
        <div class="bx bx-moon" id="darkmode"></div>
  </ul>
</header>
<!-- Navbar Section End -->