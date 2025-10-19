<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-light fixed-top" style="background: linear-gradient(135deg, #ffe29a, #ffc837, #ff8008);">
  <!-- Left navbar links -->
  <ul id="left-navbar" class="navbar-nav">
    <li class="nav-item d-inline-block d-sm-none">
      <a class="nav-link" href="index.php" role="button" style="color: white">
          <img src="./images/halal logo MUSFOO.png" style="width: 40px; height: 40px; border-radius: 50%; margin-top: -10px">
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="index.php" class="nav-link" style="color: white">
          <img src="./images/halal logo MUSFOO.png" style="width: 40px; height: 40px; border-radius: 50%; margin-top: -10px">
      </a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- Cart -->
    <li class="nav-item dropdown">
      <a class="nav-link" href="#" data-toggle="dropdown" style="color: white">
        <i class="fas fa-shopping-cart"></i> <span class="badge badge-primary cart_count"></span>
      </a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right cart-dropdown">
        <span class="dropdown-item dropdown-header" style="color: #222">You have <span class="cart_count"></span> item(s) in cart</span>
        <div id="cart_menu">
          <!-- Cart items will be populated here dynamically -->
        </div>
        <div class="dropdown-divider"></div> <!-- Divider -->
        <a class="dropdown-item text-center" href="cart_view.php" style="color: #222">Go to Cart</a>
      </div>
    </li>

    <?php if (isset($_SESSION['user'])): ?>
    
      <!-- Notifications Dropdown Menu -->
      <!--<li class="nav-item dropdown">-->
      <!--  <a class="nav-link" data-toggle="dropdown" id="notify-btn" href="#" style="color: white">-->
      <!--    <i class="far fa-bell"></i>-->
      <!--    <span class="badge badge-warning navbar-badge" id="show_notif"></span>-->
      <!--  </a>-->
      <!--  <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="notify-menu">-->
      <!--  </div>-->
      <!--</li>-->
      
      <!-- Profile Dropdown -->
      <!--<li class="nav-item dropdown">-->
      <!--  <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"-->
      <!--    aria-haspopup="true" aria-expanded="false" style="color: white">-->
      <!--    <img src="images/<?php echo $user['profile']; ?>" class="rounded-circle" style="width: 26px; height: 26px;"-->
      <!--      alt="User Image">-->
      <!--  </a>-->
      <!--  <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" aria-labelledby="userDropdown">-->
      <!--    <div class="dropdown-header text-white text-center" style="background: #166534">-->
      <!--      <img src="images/<?php echo $user['profile']; ?>" class="rounded-circle" style="width: 50px; height: 50px; border: 1px solid white"-->
      <!--        alt="User Image">-->
      <!--      <p class="mt-2 mb-0"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></p>-->
      <!--      <small style="color: white">Member since <?php echo date('Y-m-d', strtotime($user['date_created'])); ?></small>-->
      <!--    </div>-->
      <!--    <div class="dropdown-divider"></div>-->
      <!--    <a href="profile.php" class="dropdown-item btn btn-default btn-flat" style="color: #222">My Profile</a>-->
        
      <!--    <a href="logout.php" class="dropdown-item btn btn-default btn-flat float-right" style="color: #222">Sign out</a>-->
      <!--  </div>-->
      <!--</li>-->
    <?php else: ?>
      <li><a href="login.php" class="nav-link navigate" style="color: white"><i class="fas fa-user-lock"></i></a></li>
      <li><a href="signup.php" class="nav-link navigate" style="color: white"><i class="fas fa-address-card"></i></a></li>
    <?php endif; ?>
  </ul>
</nav>
<!-- /.navbar -->