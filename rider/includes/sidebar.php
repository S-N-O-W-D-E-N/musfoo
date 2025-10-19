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
</style>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background: linear-gradient(to bottom, #2e7d32, #43a047, #66bb6a, #a5d6a7);
">
    <!-- Brand Logo -->
    <a href="home.php" class="brand-link">
        <img src="../images/halal logo MUSFOO.png" alt="MUSFOO Logo" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">MUSFOO</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="../images/<?php echo $user['profile'] ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?php echo $user['firstname'] . " " . $user['lastname']; ?></a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2" style="color: white">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="home.php" style="color: white" class="nav-link <?php echo is_active(['/home.php']); ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
               
                
                
                <!-- <li class="nav-header">Reports</li>
                <li class="nav-item">
                    <a href="#"
                        class="nav-link <?php echo is_active(['/sales_product.php', '/sales_category.php', '/sales.php']); ?>">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>
                            Sales
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="sales_product.php"
                                class="nav-link <?php echo is_active(['/sales_product.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sales by Product</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="sales_category.php"
                                class="nav-link <?php echo is_active(['/sales_category.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sales by Category</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="sales.php" class="nav-link <?php echo is_active(['/sales.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Total Sales</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="backup.php" class="nav-link <?php echo is_active(['/backup_database.php']); ?>">
                        <i class="nav-icon far fa-image"></i>
                        <p>Backup Database</p>
                    </a>
                </li> -->
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>