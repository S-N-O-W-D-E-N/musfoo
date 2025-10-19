<?php 
include 'includes/session.php'; 
if (isset($_SESSION['user'])) {
  header('location: cart_view.php');
}

include 'includes/header.php'; 

?>
<style>
  /* Background image and styling */
  body {
    background: url('images/bg.png') no-repeat center center fixed;
    background-size: cover;
  }

  .register-box {
    margin-top: 10%;
    background: rgba(255, 255, 255, 0.9);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
  }

  .alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 4px;
  }

  .alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 4px;
  }
</style>

<body class="hold-transition register-page" style="height: 100%;">
  <div class="register-box">
    <?php
    if (isset($_SESSION['error'])) {
      echo "<div class='alert alert-danger text-center'>" . $_SESSION['error'] . "</div>";
      unset($_SESSION['error']);
    }

    if (isset($_SESSION['success'])) {
      echo "<div class='alert alert-success text-center'>" . $_SESSION['success'] . "</div>";
      unset($_SESSION['success']);
    }
    ?>

    <div class="register-box-body">
      <p class="login-box-msg">Sign Up</p>

      <!-- Tabs for Different Registrations -->
      <ul class="nav nav-tabs" id="registrationTabs" role="tablist">
        <li class="nav-item">
          <a class="nav-link active" id="user-tab" data-toggle="tab" href="#user" role="tab" aria-controls="user" aria-selected="true">User</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="shop-tab" data-toggle="tab" href="#shop" role="tab" aria-controls="shop" aria-selected="false">Shop</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" id="rider-tab" data-toggle="tab" href="#rider" role="tab" aria-controls="rider" aria-selected="false">Rider</a>
        </li>
      </ul>

      <div class="tab-content" id="registrationTabsContent">
        <!-- User Registration Form -->
        <div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
          <form method="POST" action="register.php" enctype="multipart/form-data">
            <br>
            <div class="card">
                <div class="card-body">
                    <div class="form-group has-feedback">
                      <label for="firstname">First Name</label>
                      <input type="text" class="form-control" name="firstname" placeholder="Firstname" required>
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="middlename">Middle Name</label>
                      <input type="text" class="form-control" name="middlename" placeholder="(Optional)">
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="lastname">Last Name</label>
                      <input type="text" class="form-control" name="lastname" placeholder="Lastname" required>
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="contact">Contact No.</label>
                      <input type="text" class="form-control" name="contact" placeholder="Contact" pattern="\d{0,11}" maxlength="11"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);" required>
                      <span class="glyphicon glyphicon-phone-alt form-control-feedback"></span>
                    </div>
                    <!-- User Registration Form -->
                    <div class="form-group has-feedback">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="user_province">City/Province</label>
                            <select class="form-control w-100" name="province" id="user_province" required></select>
                          </div>
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="user_municipality">Municipality</label>
                            <select class="form-control w-100" name="municipality" id="user_municipality" required></select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="user_barangay">Barangay</label>
                            <select class="form-control w-100" name="barangay" id="user_barangay" required></select>
                          </div>
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="user_street">Street/Purok</label>
                            <input type="text" class="form-control w-100" placeholder="Purok or Additional Info" name="additional_address_info">
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-body">
                    <div class="form-group has-feedback">
                      <label for="email">Email</label>
                      <input type="email" class="form-control" name="email" placeholder="Email" required>
                      <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="password">Password</label>
                        <div class="input-group">
                        <input type="password" class="form-control" id="password_user" name="password" placeholder="Password" pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" required>
                        <span class="input-group-btn">
                          <button type="button" class="btn btn-secondary" id="togglePassword_user">
                            <i class="fa fa-eye"></i>
                          </button>
                        </span>
                        </div>
                      <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                      <small class="form-text text-muted">
                        Password must be at least 8 characters long, contain at least one letter, one number, and one special character.
                      </small>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="repassword">Re-Enter Password</label>
                      <div class="input-group">
                      <input type="password" class="form-control" id="password_user2" name="repassword" placeholder="Retype password" pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" required>
                      <span class="input-group-btn">
                          <button type="button" class="btn btn-secondary" id="togglePassword_user2">
                            <i class="fa fa-eye"></i>
                          </button>
                      </span>
                      </div>
                      <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
                    </div>
                    
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-body">
                    <div class="form-group has-feedback">
                      <label for="valid_id_type">Valid ID Type</label>
                      <?php
                      $sql = "SELECT * FROM valid_id_type";
                      $result = $conn->query($sql);
        
                      if ($result->num_rows > 0) {
                        echo '<select name="valid_id_type" class="form-control input-sm" id="valid_id_type" required>';
                        $separator_added = false;
                        while ($row = $result->fetch_assoc()) {
                          if ($row['type'] == 2 && !$separator_added) {
                            // Add a separator before the first type=2 option
                            echo '<option disabled>Secondary Valid IDs</option>';
                            $separator_added = true;
                          }
                          echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                        }
                        echo '</select>';
                      } else {
                        echo '<select name="valid_id_type" id="valid_id_type">';
                        echo '<option value="">No valid ID types available</option>';
                        echo '</select>';
                      }
                      ?>
                    </div>
                    <hr>
                    <div class="form-group">
                      <label for="valid_id_user" class="control-label">Valid ID</label><br>
                      <input type="file" id="valid_id_user" name="valid_id_user" required>
                    </div>
                    <hr>
                    <div class="form-group">
                      <label for="valid_id2_user" class="control-label">Upload a Selfie with Your Valid ID </label>
                      <input type="file" id="valid_id2_user" name="valid_id2_user" required>
                    </div>
                    <hr>
                    <div class="form-group">
                      <label for="profile_user" class="control-label">Profile</label>
                      <input type="file" id="profile_user" name="profile_user" required>
                    </div>
                </div>
            </div>
            <br>
            <div class="row">
              <div class="col-12">
                <br><hr>
                <button type="submit" class="btn btn-primary btn-block btn-flat" name="signup"><i class="fa fa-pencil"></i>
                  Sign Up</button>
              </div>
            </div>
          </form>
        </div>

        <!-- Shop Registration Form -->
        <div class="tab-pane fade" id="shop" role="tabpanel" aria-labelledby="shop-tab">
          <form action="register_shop.php" method="POST" enctype="multipart/form-data">
            <br>
            <div class="card">
                <div class="card-body">
                    <div class="form-group has-feedback">
                      <label for="firstname">First Name</label>
                      <input type="text" class="form-control" name="firstname" placeholder="Firstname" required>
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="middlename">Middle Name</label>
                      <input type="text" class="form-control" name="middlename" placeholder="(Optional)">
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="lastname">Last Name</label>
                      <input type="text" class="form-control" name="lastname" placeholder="Lastname" required>
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="shopname">Shop Name</label>
                      <input type="text" class="form-control" name="shopname" placeholder="Shopname" required>
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>  
                    <div class="form-group has-feedback">
                      <label for="contact">Contact No.</label>
                      <input type="text" class="form-control" name="contact" placeholder="Contact" pattern="\d{0,11}" maxlength="11"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);" required>
                      <span class="glyphicon glyphicon-phone-alt form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="address">Address</label>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="shop_province">City/Province</label>
                            <select class="form-control w-100" name="province" id="shop_province" required></select>
                          </div>
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="shop_municipality">Municipality</label>
                            <select class="form-control w-100" name="municipality" id="shop_municipality" required></select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="shop_barangay">Barangay</label>
                            <select class="form-control w-100" name="barangay" id="shop_barangay" required></select>
                          </div>
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="shop_street">Street/Purok</label>
                            <input type="text" class="form-control w-100" placeholder="Purok or Additional Info" name="additional_address_info">
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>  
            <br>
            <div class="card">
                <div class="card-body">
                    <div class="form-group has-feedback">
                      <label for="email">Email</label>
                      <input type="email" class="form-control" name="email" placeholder="Email" required>
                      <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="password">Password</label>
                      <div class="input-group">
                        <input type="password" class="form-control" id="password_shop" name="password" placeholder="Password" pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" required>
                        <span class="input-group-btn">
                          <button type="button" class="btn btn-secondary" id="togglePassword_shop">
                            <i class="fa fa-eye"></i>
                          </button>
                        </span>
                      </div>
                      
                      <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                      <small class="form-text text-muted">
                        Password must be at least 8 characters long, contain at least one letter, one number, and one special character.
                      </small>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="repassword">Re-Enter Password</label>
                      <div class="input-group">
                        <input type="password" class="form-control" id="password_shop2" name="repassword" placeholder="Retype password" pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" required>
                        <span class="input-group-btn">
                          <button type="button" class="btn btn-secondary" id="togglePassword_shop2">
                            <i class="fa fa-eye"></i>
                          </button>
                        </span>
                      </div> 
                      <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                      <label for="valid_id" class="control-label">Business Permit taken in a selfie</label><br>
                      <input type="file" id="valid_id" name="valid_id" required>
                    </div>
                    <div class="form-group">
                      <label for="halal_cert" class="control-label">Halal Certificate or permit (Photo)</label><br>
                      <input type="file" id="halal_cert" name="halal_cert" required>
                    </div>
                    <div class="form-group">
                      <label for="profile" class="control-label">Profile</label><br>
                      <input type="file" id="profile" name="profile" required>
                    </div>        
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-body">
                    <div class="form-group has-feedback">
                      <label for="address">Shop Location</label>
                      <div id="map" style="height: 400px;"></div>
                    </div>            
                </div>
            </div>
            <br>
            <input type="hidden" id="latitude" name="latitude" class="form-control" readonly>
            <input type="hidden" id="longitude" name="longitude" class="form-control" readonly>
            <hr>
            
            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-block btn-flat" name="signup_shop"><i class="fa fa-pencil"></i>
                  Sign Up</button>
              </div>
            </div>


          </form>
        </div>

        <!-- Rider Registration Form -->
        <div class="tab-pane fade" id="rider" role="tabpanel" aria-labelledby="rider-tab">
          <form action="register_rider.php" method="POST" enctype="multipart/form-data">
            <div class="card">
                <div class="card-body">
                    <div class="form-group has-feedback">
                      <label for="firstname">First Name</label>
                      <input type="text" class="form-control" name="firstname" placeholder="Firstname" required>
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="middlename">Middle Name</label>
                      <input type="text" class="form-control" name="middlename" placeholder="(Optional)">
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="lastname">Last Name</label>
                      <input type="text" class="form-control" name="lastname" placeholder="Lastname" required>
                      <span class="glyphicon glyphicon-user form-control-feedback"></span>
                    </div>
                    <div class="form-group has-feedback">
                      <label for="contact">Contact No.</label>
                      <input type="text" class="form-control" name="contact" placeholder="Contact" pattern="\d{0,11}" maxlength="11"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);" required>
                      <span class="glyphicon glyphicon-phone-alt form-control-feedback"></span>
                    </div>
                    <!-- Rider Registration Form -->
                    <div class="form-group has-feedback">
                      <label for="address">Address</label>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="rider_province">Province</label>
                            <select class="form-control w-100" name="province" id="rider_province" required></select>
                          </div>
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="rider_municipality">Municipality</label>
                            <select class="form-control w-100" name="municipality" id="rider_municipality" required></select>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="rider_barangay">Barangay</label>
                            <select class="form-control w-100" name="barangay" id="rider_barangay" required></select>
                          </div>
                          <div class="input-group mb-3 d-flex flex-column">
                            <label for="shop_street">Street/Purok</label>
                            <input type="text" class="form-control w-100" placeholder="Purok or Additional Info" name="additional_address_info">
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>  
            
            <div class="form-group has-feedback">
              <label for="email">Email</label>
              <input type="email" class="form-control" name="email" placeholder="Email" required>
              <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
              <label for="password">Password</label>
              <div class="input-group">
                <input type="password" class="form-control" id="password_rider" name="password" placeholder="Password" pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" required>
                <span class="input-group-btn">
                  <button type="button" class="btn btn-secondary" id="togglePassword_rider">
                    <i class="fa fa-eye"></i>
                  </button>
                </span>
              </div>
              <span class="glyphicon glyphicon-lock form-control-feedback"></span>
              <small class="form-text text-muted">
                Password must be at least 8 characters long, contain at least one letter, one number, and one special character.
              </small>
            </div>
            <div class="form-group has-feedback">
              <label for="repassword">Re-Enter Password</label>
              <div class="input-group">
                <input type="password" class="form-control" id="password_rider2" name="repassword" placeholder="Retype password" pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$" required>
                <span class="input-group-btn">
                  <button type="button" class="btn btn-secondary" id="togglePassword_rider2">
                    <i class="fa fa-eye"></i>
                  </button>
                </span>
              </div>
              <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
            </div>

            <div class="form-group has-feedback">
              <label for="valid_id_type">Valid ID Type</label>
              <?php
              $sql = "SELECT * FROM valid_id_type";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                echo '<select name="valid_id_type" class="form-control input-sm" id="valid_id_type" required>';
                $separator_added = false;
                while ($row = $result->fetch_assoc()) {
                  if ($row['type'] == 2 && !$separator_added) {
                    // Add a separator before the first type=2 option
                    echo '<option disabled>Secondary Valid IDs</option>';
                    $separator_added = true;
                  }
                  echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
                }
                echo '</select>';
              } else {
                echo '<select name="valid_id_type" id="valid_id_type">';
                echo '<option value="">No valid ID types available</option>';
                echo '</select>';
              }
              ?>
            </div>
            <div class="form-group">
              <label for="valid_id" class="control-label">Valid ID</label><br>
              <input type="file" id="valid_id" name="valid_id" required>
            </div>
            <div class="form-group">
              <label for="profile" class="control-label">Profile</label><br>
              <input type="file" id="profile" name="profile" required>
            </div>
            <hr>
            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-block btn-flat" name="signup_rider"><i class="fa fa-pencil"></i>
                  Sign Up</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <br>
      <a href="login.php">I already have an account</a><br>
      <a href="index.php"><i class="fa fa-home"></i> Home</a>
    </div>
  </div>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      // Initialize the map centered at a default location
      const map = L.map("map").setView([7.7878611, 122.5962778], 13); // Example location, adjust as needed

      // Add OpenStreetMap tiles
      L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "© OpenStreetMap"
      }).addTo(map);

      let marker;

      // Event to set marker and get coordinates on map click
      map.on("click", function(e) {
        const {
          lat,
          lng
        } = e.latlng;

        if (marker) {
          marker.setLatLng(e.latlng);
        } else {
          marker = L.marker(e.latlng).addTo(map);
        }

        // Update the latitude and longitude inputs
        document.getElementById("latitude").value = lat.toFixed(6);
        document.getElementById("longitude").value = lng.toFixed(6);
      });
    });
  </script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const forms = document.querySelectorAll('form');
      forms.forEach(form => {
        form.addEventListener('submit', function(event) {
          const password = form.querySelector('input[name="password"]').value;
          const repassword = form.querySelector('input[name="repassword"]').value;

          const passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/;

          if (!passwordPattern.test(password)) {
            alert('Password must be at least 8 characters long, contain at least one letter, one number, and one special character.');
            event.preventDefault();
          } else if (password !== repassword) {
            alert('Passwords do not match.');
            event.preventDefault();
          }
        });
      });
    });
  </script>
  
  <script>
    // Toggle password visibility
    const togglePassword1 = document.querySelector('#togglePassword_user');
    const passwordField1 = document.querySelector('#password_user');
    
    const togglePassword1_ = document.querySelector('#togglePassword_user2');
    const passwordField1_ = document.querySelector('#password_user2');

    togglePassword1.addEventListener('click', function () {
      // Toggle the type attribute
      const type_user = passwordField1.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField1.setAttribute('type', type_user);

      // Toggle the eye icon
      this.querySelector('i').classList.toggle('fa-eye');
      this.querySelector('i').classList.toggle('fa-eye-slash');
    });
    
    togglePassword1_.addEventListener('click', function () {
      // Toggle the type attribute
      const type_user_ = passwordField1_.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField1_.setAttribute('type', type_user_);

      // Toggle the eye icon
      this.querySelector('i').classList.toggle('fa-eye');
      this.querySelector('i').classList.toggle('fa-eye-slash');
    });
  </script>
  
  <script>
    // Toggle password visibility
    const togglePassword2 = document.querySelector('#togglePassword_shop');
    const passwordField2 = document.querySelector('#password_shop');
    const togglePassword2_ = document.querySelector('#togglePassword_shop2');
    const passwordField2_ = document.querySelector('#password_shop2');

    togglePassword2.addEventListener('click', function () {
      // Toggle the type attribute
      const type_shop = passwordField2.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField2.setAttribute('type', type_shop);

      // Toggle the eye icon
      this.querySelector('i').classList.toggle('fa-eye');
      this.querySelector('i').classList.toggle('fa-eye-slash');
    });
    
    togglePassword2_.addEventListener('click', function () {
      // Toggle the type attribute
      const type_shop_ = passwordField2_.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField2_.setAttribute('type', type_shop_);

      // Toggle the eye icon
      this.querySelector('i').classList.toggle('fa-eye');
      this.querySelector('i').classList.toggle('fa-eye-slash');
    });
  </script>
  
   <script>
    // Toggle password visibility
    const togglePassword3 = document.querySelector('#togglePassword_rider');
    const passwordField3 = document.querySelector('#password_rider');
    const togglePassword3_ = document.querySelector('#togglePassword_rider2');
    const passwordField3_ = document.querySelector('#password_rider2');

    togglePassword3.addEventListener('click', function () {
      // Toggle the type attribute
      const type_rider = passwordField3.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField3.setAttribute('type', type_rider);

      // Toggle the eye icon
      this.querySelector('i').classList.toggle('fa-eye');
      this.querySelector('i').classList.toggle('fa-eye-slash');
    });
    
    togglePassword3_.addEventListener('click', function () {
      // Toggle the type attribute
      const type_rider_ = passwordField3_.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField3_.setAttribute('type', type_rider_);

      // Toggle the eye icon
      this.querySelector('i').classList.toggle('fa-eye');
      this.querySelector('i').classList.toggle('fa-eye-slash');
    });
  </script>

  <?php include 'includes/scripts.php' ?>
</body>

</html>