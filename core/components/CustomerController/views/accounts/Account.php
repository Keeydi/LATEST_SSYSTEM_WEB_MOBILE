<div class="page-content my-account__edit">
            <div class="my-account__edit-form">
              <form action="<?=$_ENV['URL_HOST'].'changepassword' ?>" method="POST">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-floating my-3">
                      <input type="text" class="form-control" id="account_first_name" placeholder="First Name" value="<?=$_SESSION["account_first_name"]?>" disabled>
                      <label for="account_first_name">First Name</label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-floating my-3">
                      <input type="text" class="form-control" id="account_last_name" placeholder="Last Name" value="<?=$_SESSION["account_last_name"]?>" disabled>
                      <label for="account_last_name">Last Name</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="text" class="form-control" id="account_display_name" placeholder="Display Name" value="<?=$_SESSION["username"]?>" disabled>
                      <label for="account_display_name">Username</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" value="<?=$_SESSION["email"]?>" readonly>
                      <label for="email">Email Address</label>
                    </div>
                  </div>
                 
                  <div class="col-md-12">
                    <div class="my-3">
                      <h5 class="text-uppercase mb-0">Password Change</h5>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" id="account_current_password" placeholder="Current password" required>
                      <label for="account_current_password">Current password</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" id="account_new_password" placeholder="New password" required>
                      <label for="account_new_password">New password</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" data-cf-pwd="#account_new_password" name="password" id="account_confirm_password" placeholder="Confirm new password" required>
                      <label for="account_confirm_password">Confirm new password</label>
                      <div class="invalid-feedback">Passwords did not match!</div>
                    </div>
                  </div>
                  
                  <div class="col-md-12">
                    <div class="my-3">
                      <button class="btn btn-primary">Save Changes</button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>

          