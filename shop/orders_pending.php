<?php
include 'includes/session.php';
include 'includes/header.php';

?>
<?php
$today = date('Y-m-d');
$year = date('Y');
if (isset($_GET['year'])) {
  $year = $_GET['year'];
}

?>
<?php include 'includes/header.php'; ?>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <?php include 'includes/navbar.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Pending Orders</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Pending Orders</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col">
              <div class="card">
                <div class="card-header">
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered" id="example1">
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
                                                         WHERE details.status = 0
                                                         GROUP BY sales.id 
                                                         ORDER BY sales.sales_date DESC");
                        // $stmt2->bind_param("i", $user['id']);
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
                          
                          echo "<td>
                          <button class='btn btn-sm btn-flat btn-info transact' data-id='" . $row2['id'] . "'><i class='fa fa-search'></i> View</button>
                          <a href='orders_declined.php?id=".$row2['id']."' class='btn btn-outline-danger'><i class='far fa-check-circle' style='margin-right: 4px'></i>Decline</a>
                          <a href='orders_confirmed.php?id=".$row2['id']."' class='btn btn-outline-success'><i class='far fa-check-circle' style='margin-right: 4px'></i>Confim</a>
                          </td>";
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
        </div>
      </section>
    </div>
    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/profile_modal.php'; ?>
  </div>
  <?php include 'includes/scripts.php'; ?>
  <script>
    $(function () {
      $(document).on('click', '.edit', function (e) {
        e.preventDefault();
        $('#edit').modal('show');
        var id = $(this).data('id');
        console.log('Edit ID:', id);  // Debugging: Log the ID
        getRow(id);
      });

      $(document).on('click', '.delete', function (e) {
        e.preventDefault();
        $('#delete').modal('show');
        var id = $(this).data('id');
        console.log('Delete ID:', id);  // Debugging: Log the ID
        getRow(id);
      });
    });

    function getRow(id) {
      $.ajax({
        type: 'POST',
        url: 'category_row.php',
        data: { id: id },
        dataType: 'json',
        success: function (response) {
          console.log('Response:', response);  // Debugging: Log the response
          $('.catid').val(response.id);
          $('#edit_name').val(response.name);
          $('.catname').html(response.name);
        },
        error: function (xhr, status, error) {
          console.error('AJAX Error:', status, error);  // Debugging: Log AJAX errors
        }
      });
    }
  </script>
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
            $('#receipt').html(response.receipt);
          }
        });
      });

      $("#transaction").on("hidden.bs.modal", function () {
        $('.prepend_items').remove();
      });
    });
  </script>
</body>

</html>