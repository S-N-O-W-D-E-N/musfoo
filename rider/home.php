<?php
include 'includes/session.php';
include 'includes/header.php';
?>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
      <img class="animation__shake" src="../images/halal logo MUSFOO.png" alt="HalalLogo" height="300" width="300">
    </div>

    <?php include 'includes/navbar.php'; ?>
    <?php include 'includes/sidebar.php'; ?>
    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Order List</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Order List</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                      <thead>
                        <tr>
                          <th>Customer Name</th>
                          <th>Products</th>
                          <th>Total Quantity</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sql = "SELECT 
                                  d.sales_id, 
                                  SUM(d.quantity) AS total_quantity, 
                                  s.user_id, 
                                  CONCAT(u.firstname, ' ', u.lastname) AS customer_name,
                                  GROUP_CONCAT(CONCAT(p.name, ' (', d.quantity, ')') ORDER BY p.name ASC SEPARATOR ', ') AS product_details
                                FROM details d
                                JOIN sales s ON d.sales_id = s.id
                                JOIN users u ON s.user_id = u.id
                                JOIN products p ON d.product_id = p.id
                                WHERE d.status = '2' 
                                GROUP BY d.sales_id, s.user_id"; // Group by sales_id and user_id

                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                          while ($row = mysqli_fetch_assoc($result)) {
                            echo "
                              <tr>
                                <td>" . htmlspecialchars($row['customer_name']) . "</td>
                                <td>" . htmlspecialchars($row['product_details']) . "</td>
                                <td>" . htmlspecialchars($row['total_quantity']) . "</td>
                                <td>
                                    <a class='btn btn-info btn-sm view-more btn-flat' href='view_orders.php?sales_id=" . htmlspecialchars($row['sales_id']) . "'>View More</a>
                                </td>
                              </tr>";
                          }
                        } else {
                          echo "<tr><td colspan='4'><center>No records found.</center></td></tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <?php include 'includes/footer.php'; ?>
  </div>

  <?php include 'includes/scripts.php'; ?>

</body>

</html>
