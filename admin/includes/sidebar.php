<?php
// Function to normalize a URL
function normalize_url($url)
{
    return rtrim($url, '/');
}

// Define the base URL function (modify this as per your environment)
function base_url()
{
    return '/admin';
}

// Normalize the current page URL
$current_page = normalize_url($_SERVER['REQUEST_URI']);
$current_page = str_replace(base_url(), '', $current_page);

// Function to check if the current page matches any of the target links and return appropriate class
function is_active($target_urls)
{
    // Get the current URL without query parameters
    $current_url = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

    // Remove base URL from the current URL
    $current_url = str_replace(base_url(), '', $current_url);

    // Check if the current URL ends with any of the target URLs
    foreach ($target_urls as $target_url) {
        if (substr($current_url, -strlen($target_url)) === $target_url) {
            return 'active';
        }
    }
    return '';
}
?>
<style>
    .active{
        background: linear-gradient(135deg, #4caf50, #ffeb3b);
        color: white !important;
    }
    /* Background image and styling */
    .content-wrapper {
        background: url('../images/bg.jpg') no-repeat center center fixed;
        background-blend-mode: screen;
        opacity: 0.95;
        background-size: cover;
    }

    .content-wrapper::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(0, 0, 0, 0.5; /* Adjust 0.5 to make it darker or lighter */
      z-index: -1;
    }
</style>

<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4" style="background: linear-gradient(to bottom, #2e7d32, #43a047, #66bb6a, #a5d6a7);
">
    <!-- Brand Logo -->
    <a href="home.php" class="brand-link">
        <img src="../images/halal logo MUSFOO.png" alt="MUSFOO Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light" style="color: white">MUSFOO</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="home.php" style="color: white" class="nav-link <?php echo is_active(['/home.php']); ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-header" style="color: white">Manage</li>
                
                <li class="nav-item">
                    <a href="#" style="color: white"
                        class="nav-link <?php echo is_active(['/users.php', '/users_registered.php', '/users_denied.php']); ?>">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Users
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="users.php" style="color: white" class="nav-link <?php echo is_active(['/users.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Pending Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="users_registered.php" style="color: white"
                                class="nav-link <?php echo is_active(['/users_registered.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Registered Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="users_denied.php" style="color: white" class="nav-link <?php echo is_active(['/users_denied.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Denied Users</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#"  style="color: white"
                        class="nav-link <?php echo is_active(['/shop.php', '/shop_registered.php', '/shop_denied.php']); ?>">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Shop
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="shop.php" style="color: white" class="nav-link <?php echo is_active(['/shop.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Pending Shop</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="shop_registered.php" style="color: white"
                                class="nav-link <?php echo is_active(['/shop_registered.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Registered Shop</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="shop_denied.php" style="color: white" class="nav-link <?php echo is_active(['/shop_denied.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Denied Shop</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#"  style="color: white"
                        class="nav-link <?php echo is_active(['/rider.php', '/rider_registered.php', '/rider_denied.php']); ?>">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Rider
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="rider.php" style="color: white" class="nav-link <?php echo is_active(['/rider.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Pending Rider</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="rider_registered.php" style="color: white"
                                class="nav-link <?php echo is_active(['/rider_registered.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Registered Rider</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="rider_denied.php" style="color: white" class="nav-link <?php echo is_active(['/rider_denied.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Denied Rider</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-header" style="color: white">Reports</li>
                <li class="nav-item">
                    <a href="#" style="color: white"
                        class="nav-link <?php echo is_active(['/sales_product.php', '/sales_category.php', '/sales.php']); ?>">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>
                            Users
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="sales_product.php" style="color: white"
                                class="nav-link <?php echo is_active(['/sales_product.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Shops</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="sales_category.php" style="color: white"
                                class="nav-link <?php echo is_active(['/sales_category.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Riders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="sales.php" style="color: white" class="nav-link <?php echo is_active(['/sales.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>All</p>
                            </a>
                        </li>
                    </ul>
                </li>
                
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>