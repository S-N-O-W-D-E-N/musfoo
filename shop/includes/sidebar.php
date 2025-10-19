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
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="../images/<?php echo $user['profile'] ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info" style="color: white">
                <span class="d-block">
                    <?php echo htmlspecialchars($user['firstname'] . " " . $user['lastname']); ?>
                    <span class="online-indicator ml-2 bg-success"></span>
                </span>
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
                <li class="nav-header">Manage</li>
                <li class="nav-item">
                    <a href="product.php" style="color: white" class="nav-link <?php echo is_active(['/product.php']); ?>">
                    <i class="nav-icon fas fa-box"></i>

                        <p>Product List</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="inventory.php" style="color: white" class="nav-link <?php echo is_active(['/inventory.php']); ?>">
                    <i class="nav-icon fas fa-box"></i>

                        <p>Inventory</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="event_types.php" style="color: white" class="nav-link <?php echo is_active(['/event_types.php']); ?>">
                    <i class="nav-icon fas fa-list"></i>

                        <p>Event Types</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="booking.php" style="color: white" class="nav-link <?php echo is_active(['/booking.php']); ?>">
                    <i class="nav-icon fas fa-calendar-check"></i>

                        <p>Booking</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reservation.php" style="color: white" class="nav-link <?php echo is_active(['/reservation.php']); ?>">
                    <i class="nav-icon fas fa-clipboard-list"></i>

                        <p>Pending Reservation</p>
                    </a>
                </li>
                                <li class="nav-item">
                    <a href="reservation_approved.php" style="color: white" class="nav-link <?php echo is_active(['/reservation_approved.php']); ?>">
                    <i class="nav-icon fas fa-clipboard-list"></i>

                        <p>Approved Reservation</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reservation_declined.php" style="color: white" class="nav-link <?php echo is_active(['/reservation_declined.php']); ?>">
                    <i class="nav-icon fas fa-clipboard-list"></i>

                        <p>Declined Reservation</p>
                    </a>
                </li>
                
                
                <li class="nav-header">Orders</li>
                <li class="nav-item">
                    <a href="orders_pending.php" style="color: white" class="nav-link <?php echo is_active(['/orders_pending.php']); ?>">
                    <i class="nav-icon fas fa-shopping-bag"></i>

                        <p>Preparing</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="orders_toship.php" style="color: white" class="nav-link <?php echo is_active(['/orders_toship.php']); ?>">
                    <i class="nav-icon fas fa-truck"></i>
                        <p>To Ship</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="orders_shipped.php" style="color: white" class="nav-link <?php echo is_active(['/orders_shipped.php']); ?>">
                    <i class="nav-icon fas fa-truck"></i>
                        <p>Shipped</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="orders_delivered.php" style="color: white" class="nav-link <?php echo is_active(['/orders_delivered.php']); ?>">
                    <i class="nav-icon fas fa-check-circle"></i>

                        <p>Delivered</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="orders_declined2.php" style="color: white" class="nav-link <?php echo is_active(['/orders_declined2.php']); ?>">
                    <i class="nav-icon fas fa-list"></i>

                        <p>Declined</p>
                    </a>
                </li>
                
                
                <li class="nav-header">Reports</li>
                <li class="nav-item">
                    <a href="#" style="color: white"
                        class="nav-link <?php echo is_active(['/sales_product.php', '/sales_category.php', '/sales.php']); ?>">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>
                            Sales
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="sales_product.php" style="color: white"
                                class="nav-link <?php echo is_active(['/sales_product.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sales by Product</p>
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a href="sales_category.php"
                                class="nav-link <?php echo is_active(['/sales_category.php']); ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Sales in Services</p>
                            </a>
                        </li> -->
                        <!--<li class="nav-item">-->
                        <!--    <a href="sales.php" style="color: white" class="nav-link <?php echo is_active(['/sales.php']); ?>">-->
                        <!--        <i class="far fa-circle nav-icon"></i>-->
                        <!--        <p>Total Sales</p>-->
                        <!--    </a>-->
                        <!--</li>-->
                    </ul>
                </li>
                
                
                <li class="nav-header">Other</li>
                <li class="nav-item">
                    <a href="settings.php" style="color: white" class="nav-link <?php echo is_active(['/settings.php']); ?>">
                    <i class="nav-icon fas fa-gear"></i>

                        <p>Manage Settings</p>
                    </a>
                </li>
               
                
                
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>