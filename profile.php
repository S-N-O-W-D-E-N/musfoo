<?php
include('includes/header.php');
include('includes/session.php');
?>
<style>
  .profile-info {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    /* Space between items */
  }

  .profile-item {
    flex: 1;
    min-width: 200px;
    /* Adjust width as needed */
    box-sizing: border-box;
    margin-bottom: 10px;
    border: 1px solid #222;
    padding: 10px;
  }

  .profile-item strong {
    display: block;
    font-weight: bold;
  }

  .profile-item span {
    display: block;
  }

  .profile-edit {
    margin-top: 10px;
    flex-basis: 100%;
    /* Make sure the edit button takes full width */
  }

  /* Ensure the table is responsive and full-width */
  .table {
    width: 100%;
    margin-bottom: 1rem;
    color: #212529;
  }
        /* Background image and styling */
      .content-wrapper {
        background: url('images/bg.jpg') no-repeat center center fixed;
        background-blend-mode: screen;
        opacity: 0.95;
        background-size: cover;
      }
    
    .content-wrapper::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(0, 0, 0, 0.2); /* Adjust 0.5 to make it darker or lighter */
      z-index: -1;
    }

  .box {
    background-color:
      white;
  }
</style>

<body class="hold-transition layout-top-nav sidebar-collapse">
  <div class="wrapper">
    <?php include('includes/navbar.php'); ?>
    <br><br><br>
    <div class="content-wrapper">
      <div class="container">
        <section class="content">
          <div class="row">
            <div class="col-sm-12">
              <div class="box box-solid" style="padding: 20px">
                <div class="box-body">
                  <div class="row">
                    <div class="col-sm-3">
                      <img
                        src="<?php echo (!empty($user['profile'])) ? 'images/' . $user['profile'] : 'images/profile.jpg'; ?>"
                        width="100%">
                    </div>
                    <div class="col-sm-9">
                        <br>
                        <div class="profile-item">
                          <strong>Name:</strong>
                          <span><?php echo $user['firstname'] . ' ' . $user['lastname']; ?></span>
                        </div>
                        <div class="profile-item">
                          <strong>Email:</strong>
                          <span><?php echo $user['email']; ?></span>
                        </div>
                        <div class="profile-item">
                          <strong>Contact Info:</strong>
                          <span><?php echo (!empty($user['contact'])) ? $user['contact'] : 'N/a'; ?></span>
                        </div>
                        <div class="profile-item">
                          <strong>Address:</strong>
                          <span><?php echo (!empty($user['address'])) ? $user['address'] : 'N/a'; ?></span>
                        </div>
                        <div class="profile-item">
                          <strong>Member Since:</strong>
                          <span><?php echo date('M d, Y', strtotime($user['date_created'])); ?></span>
                        </div>
                        <div class="profile-edit">
                          <a href="#edit" class="btn btn-success btn-flat btn-sm" data-toggle="modal">
                            <i class="fa fa-edit"></i> Edit
                          </a>
                        </div>
                    </div>
                  </div>
                  <div class="row">
                      <div class="col-sm-12">
                          <br><br>
                          <center>
                              <a href="logout.php" class="btn btn-outline-danger btn-block w-25">Log out</a>
                          </center>
                          <br><br>
                      </div>
                  </div>
                </div>
              </div>
              <br>
              <div class="box box-solid" style="padding: 20px">
                <div class="box-header with-border">
                 <center><h4><b>Orders</b></h4></center>
                 <hr>
                  <div class="row" style="padding: 10px">
                      <div class="col-3 text-center">
                        <button type="button" id="btn_all" style="width: 90%; height: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto; border: 1px solid lightgrey; border-radius: 10px" class="btn btn-success">
                            <i class="fas fa-list"></i>
                            <span>All</span>
                        </button>
                      </div>
                      <div class="col-3 text-center">
                        <button type="button" id="btn_toship" style="width: 90%; height: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto; border: 1px solid lightgrey; border-radius: 10px" class="btn">
                            <i class="fas fa-list"></i>
                            <span>To ship</span>
                        </button>
                      </div>
                      <div class="col-3 text-center">
                        <button type="button" id="btn_shipped" style="width: 90%; height: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto; border: 1px solid lightgrey; border-radius: 10px" class="btn">
                            <i class="fas fa-list"></i>
                            <span>Shipped</span>
                        </button>
                      </div>
                      <div class="col-3 text-center">
                        <button type="button" id="btn_delivered" style="width: 90%; height: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto; border: 1px solid lightgrey; border-radius: 10px" class="btn">
                            <i class="fas fa-list"></i>
                            <span>Delivered</span>
                        </button>
                      </div>
                      <div class="col-3 text-center">
                        <button type="button" id="btn_declined" style="width: 90%; height: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 0 auto; border: 1px solid lightgrey; border-radius: 10px" class="btn">
                            <i class="fas fa-list"></i>
                            <span>Declined</span>
                        </button>
                      </div>
                  </div>
                </div>
                <div class="box-body">
                  <!--ALL-->
                  <div class="table-responsive" id="all">
                  <br>
                  <h4 class="box-title"><i class="fa fa-calendar"></i> <b>List of all orders</b></h4>
                  <table class="table table-bordered" id="example1">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Date</th>
                        <th>Transaction#</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Full Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      try {
                        // Prepare and execute the main query to fetch sales data
                        $stmt = $conn->prepare("SELECT sales.id, sales.sales_date, sales.pay_id, SUM(products.price * details.quantity) AS total_amount, details.status 
                                                         FROM sales 
                                                         LEFT JOIN details ON sales.id = details.sales_id 
                                                         LEFT JOIN products ON products.id = details.product_id 
                                                         WHERE sales.user_id = ? 
                                                         GROUP BY sales.id 
                                                         ORDER BY sales.sales_date DESC");
                        $stmt->bind_param("i", $user['id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $i = 1;
                        while ($row = $result->fetch_assoc()) {
                          // Output each row of sales data
                          echo "<tr>";
                          echo "<td>".$i++."</td>";
                          echo "<td>" . date('M d, Y', strtotime($row['sales_date'])) . "</td>";
                          echo "<td>" . $row['pay_id'] . "</td>";
                          echo "<td>&#8369; " . number_format($row['total_amount']+50, 2) . "</td>";
                          
                          if($row['status']==0){
                              echo "<td>
                                <button class='btn btn-outline-warning'><i class='fas fa-hourglass-half' style='margin-right: 4px'></i>Preparing</button>
                                
                              </td>";
                          }else if($row['status']==1){
                              echo "<td><button class='btn btn-outline-success'>Delivered</button></td>";
                          }else if($row['status']==2){
                              echo "<td><button class='btn btn-outline-info'>Ready To Ship</button></td>";
                          }else if($row['status']==3){
                              echo "<td><button class='btn btn-outline-primary'>Shipped</button></td>";
                          }
                          
                          
                          echo "<td><button class='btn btn-sm btn-flat btn-info transact' data-id='" . $row['id'] . "'><i class='fa fa-search'></i> View</button></td>";
                          echo "</tr>";
                        }
                      } catch (Exception $e) {
                        // Display error message if there's an issue with the database connection or query
                        echo "<tr><td colspan='6'>There is some problem in connection: " . $e->getMessage() . "</td></tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                  </div>
                  <!--TOSHIP-->
                  <div class="table-responsive" id="toship" style="display: none">
                    <br>
                    <h4 class="box-title"><i class="fa fa-calendar"></i> <b>To Ship Orders</b></h4>
                    <table class="table table-bordered" id="example2">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Date</th>
                        <th>Transaction#</th>
                        <th>Amount</th>
                        <th>Full Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      try {
                        // Prepare and execute the main query to fetch sales data
                        $stmt2 = $conn->prepare("SELECT sales.id, sales.sales_date, sales.pay_id, SUM(products.price * details.quantity) AS total_amount, details.status 
                                                         FROM sales 
                                                         LEFT JOIN details ON sales.id = details.sales_id 
                                                         LEFT JOIN products ON products.id = details.product_id 
                                                         WHERE sales.user_id = ? AND details.status = 2
                                                         GROUP BY sales.id 
                                                         ORDER BY sales.sales_date DESC");
                        $stmt2->bind_param("i", $user['id']);
                        $stmt2->execute();
                        $result2 = $stmt2->get_result();
                        $i = 1;
                        while ($row2 = $result2->fetch_assoc()) {
                          // Output each row of sales data
                          echo "<tr>";
                          echo "<td>".$i++."</td>";
                          echo "<td>" . date('M d, Y', strtotime($row2['sales_date'])) . "</td>";
                          echo "<td>" . $row2['pay_id'] . "</td>";
                          echo "<td>&#8369; " . number_format($row2['total_amount']+50, 2) . "</td>";
                          
                          echo "<td><button class='btn btn-sm btn-flat btn-info transact' data-id='" . $row2['id'] . "'><i class='fa fa-search'></i> View</button></td>";
                          echo "</tr>";
                        }
                      } catch (Exception $e) {
                        // Display error message if there's an issue with the database connection or query
                        echo "<tr><td colspan='5'>There is some problem in connection: " . $e->getMessage() . "</td></tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                  </div>
                  <!--SHIPPED-->
                  <div class="table-responsive" id="shipped" style="display: none">
                    <br>
                    <h4 class="box-title"><i class="fa fa-calendar"></i> <b>Shipped Orders</b></h4>
                    <table class="table table-bordered" id="example4">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Date</th>
                        <th>Transaction#</th>
                        <th>Amount</th>
                        <th>Full Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      try {
                        // Prepare and execute the main query to fetch sales data
                        $stmt2 = $conn->prepare("SELECT sales.id, sales.sales_date, sales.pay_id, SUM(products.price * details.quantity) AS total_amount, details.status 
                                                         FROM sales 
                                                         LEFT JOIN details ON sales.id = details.sales_id 
                                                         LEFT JOIN products ON products.id = details.product_id 
                                                         WHERE sales.user_id = ? AND details.status = 3
                                                         GROUP BY sales.id 
                                                         ORDER BY sales.sales_date DESC");
                        $stmt2->bind_param("i", $user['id']);
                        $stmt2->execute();
                        $result2 = $stmt2->get_result();
                        $i = 1;
                        while ($row2 = $result2->fetch_assoc()) {
                          // Output each row of sales data
                          echo "<tr>";
                          echo "<td>".$i++."</td>";
                          echo "<td>" . date('M d, Y', strtotime($row2['sales_date'])) . "</td>";
                          echo "<td>" . $row2['pay_id'] . "</td>";
                          echo "<td>&#8369; " . number_format($row2['total_amount']+50, 2) . "</td>";
                          echo "<td><button class='btn btn-sm btn-flat btn-info transact' data-id='" . $row2['id'] . "'><i class='fa fa-search'></i> View</button></td>";
                          echo "</tr>";
                        }
                      } catch (Exception $e) {
                        // Display error message if there's an issue with the database connection or query
                        echo "<tr><td colspan='5'>There is some problem in connection: " . $e->getMessage() . "</td></tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                  </div>
                  <!--DELIVERED-->
                  <div class="table-responsive" id="delivered" style="display: none">
                    <br>
                    <h4 class="box-title"><i class="fa fa-calendar"></i> <b>Delivered Orders</b></h4>
                    <table class="table table-bordered" id="example3">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Date</th>
                        <th>Transaction#</th>
                        <th>Amount</th>
                        <th>Full Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      try {
                        // Prepare and execute the main query to fetch sales data
                        $stmt2 = $conn->prepare("SELECT sales.id, sales.sales_date, sales.pay_id, SUM(products.price * details.quantity) AS total_amount, details.status 
                                                         FROM sales 
                                                         LEFT JOIN details ON sales.id = details.sales_id 
                                                         LEFT JOIN products ON products.id = details.product_id 
                                                         WHERE sales.user_id = ? AND details.status = 1
                                                         GROUP BY sales.id 
                                                         ORDER BY sales.sales_date DESC");
                        $stmt2->bind_param("i", $user['id']);
                        $stmt2->execute();
                        $result2 = $stmt2->get_result();
                        $i = 1;
                        while ($row2 = $result2->fetch_assoc()) {
                          // Output each row of sales data
                          echo "<tr>";
                          echo "<td>".$i++."</td>";
                          echo "<td>" . date('M d, Y', strtotime($row2['sales_date'])) . "</td>";
                          echo "<td>" . $row2['pay_id'] . "</td>";
                          echo "<td>&#8369; " . number_format($row2['total_amount']+50, 2) . "</td>";
                          echo "<td><button class='btn btn-sm btn-flat btn-info transact' data-id='" . $row2['id'] . "'><i class='fa fa-search'></i> View</button></td>";
                          echo "</tr>";
                        }
                      } catch (Exception $e) {
                        // Display error message if there's an issue with the database connection or query
                        echo "<tr><td colspan='5'>There is some problem in connection: " . $e->getMessage() . "</td></tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                  </div>
                  <!--DECLINED-->
                  <div class="table-responsive" id="declined" style="display: none">
                    <br>
                    <h4 class="box-title"><i class="fa fa-calendar"></i> <b>Declined Orders</b></h4>
                    <table class="table table-bordered" id="example3">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Date</th>
                        <th>Transaction#</th>
                        <th>Amount</th>
                        <th>Full Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      try {
                        // Prepare and execute the main query to fetch sales data
                        $stmt2 = $conn->prepare("SELECT sales.id, sales.sales_date, sales.pay_id, SUM(products.price * details.quantity) AS total_amount, details.status 
                                                         FROM sales 
                                                         LEFT JOIN details ON sales.id = details.sales_id 
                                                         LEFT JOIN products ON products.id = details.product_id 
                                                         WHERE sales.user_id = ? AND details.status = 10
                                                         GROUP BY sales.id 
                                                         ORDER BY sales.sales_date DESC");
                        $stmt2->bind_param("i", $user['id']);
                        $stmt2->execute();
                        $result2 = $stmt2->get_result();
                        $i = 1;
                        while ($row2 = $result2->fetch_assoc()) {
                          // Output each row of sales data
                          echo "<tr>";
                          echo "<td>".$i++."</td>";
                          echo "<td>" . date('M d, Y', strtotime($row2['sales_date'])) . "</td>";
                          echo "<td>" . $row2['pay_id'] . "</td>";
                          echo "<td>&#8369; " . number_format($row2['total_amount']+50, 2) . "</td>";
                          echo "<td><button class='btn btn-sm btn-flat btn-info transact' data-id='" . $row2['id'] . "'><i class='fa fa-search'></i> View</button></td>";
                          echo "</tr>";
                        }
                      } catch (Exception $e) {
                        // Display error message if there's an issue with the database connection or query
                        echo "<tr><td colspan='5'>There is some problem in connection: " . $e->getMessage() . "</td></tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
    <br><br><br>
   
    <?php if (isset($_SESSION['user'])): ?>
      <div class="row" style="position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 10px">
          <a href="./index.php" class="col-4 text-center" style=" color: #000">
          <div style="display: flex; flex-direction: column;">
              <i class="fas fa-utensils"></i>
              <span>Food</span>
          </div>
          </a>
          <a href="shop_list.php" class="col-4 text-center" style=" color: #000">
          <div style="display: flex; flex-direction: column">
              <i class="fas fa-store"></i>
              <span>Shop</span>
          </div>
          </a>
          <a href="./profile.php" class="col-4 text-center" style=" color: #009940">
          <div style="display: flex; flex-direction: column">
              <i class="far fa-user"></i>
              <span>Account</span>
          </div>
          </a>
      </div>
    <?php endif; ?>
    <?php include 'includes/profile_modal.php'; ?>
    <?php include 'includes/footer.php'; ?>

  </div>

  <?php include 'includes/scripts.php'; ?>
  <script>
    $(function () {
      $(document).on('click', '.transact', function (e) {
        e.preventDefault();
        $('#transaction').modal('show');
        var id = $(this).data('id');
        $.ajax({
          type: 'POST',
          url: 'transaction.php',
          data: { id: id },
          dataType: 'json',
          success: function (response) {
            $('#date').html(response.date);
            $('#transid').html(response.transaction);
            $('#detail').prepend(response.list);
            $('#total').html(response.total);
            $('#shipping').html(response.shipping);
          }
        });
      });

      $("#transaction").on("hidden.bs.modal", function () {
        $('.prepend_items').remove();
      });
    });
  </script>
  <script>
      $(document).ready(function(){
          $('#btn_all').on('click', function(){
              $('#all').show();
              $('#toship').hide();
              $('#shipped').hide();
              $('#delivered').hide();
              $('#declined').hide();
              $(this).addClass('btn-success');
              $('#btn_toship').removeClass('btn-success');
              $('#btn_shipped').removeClass('btn-success');
              $('#btn_delivered').removeClass('btn-success');
              $('#btn_declined').removeClass('btn-success');
          });
          $('#btn_shipped').on('click', function(){
              $('#all').hide();
              $('#toship').hide();
              $('#shipped').show();
              $('#delivered').hide();
              
              $('#declined').hide();
              $(this).addClass('btn-success');
              $('#btn_all').removeClass('btn-success');
              $('#btn_toship').removeClass('btn-success');
              $('#btn_delivered').removeClass('btn-success');
              
              $('#btn_declined').removeClass('btn-success');
          });
          $('#btn_toship').on('click', function(){
              $('#all').hide();
              $('#toship').show();
              $('#shipped').hide();
              $('#delivered').hide();
              
              $('#declined').hide();
              $(this).addClass('btn-success');
              $('#btn_all').removeClass('btn-success');
              $('#btn_shipped').removeClass('btn-success');
              $('#btn_delivered').removeClass('btn-success');
              
              $('#btn_declined').removeClass('btn-success');
          });
          $('#btn_delivered').on('click', function(){
              $('#all').hide();
              $('#toship').hide();
              $('#shipped').hide();
              $('#delivered').show();
              
              $('#declined').hide();
              $(this).addClass('btn-success');
              $('#btn_toship').removeClass('btn-success');
              $('#btn_shipped').removeClass('btn-success');
              $('#btn_all').removeClass('btn-success');
              
              $('#btn_declined').removeClass('btn-success');
          });          
          $('#btn_declined').on('click', function(){
              $('#all').hide();
              $('#toship').hide();
              $('#shipped').hide();
              $('#delivered').hide();
              $('#declined').show();
              $(this).addClass('btn-success');
              $('#btn_toship').removeClass('btn-success');
              $('#btn_shipped').removeClass('btn-success');
              $('#btn_all').removeClass('btn-success');
              
              $('#btn_delivered').removeClass('btn-success');
          });
      })
  </script>
</body>

</html>