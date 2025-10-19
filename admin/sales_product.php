<?php
include 'includes/session.php';
include 'includes/format.php';
include('includes/header.php');
?>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <?php include('includes/navbar.php'); ?>
    <?php include('includes/sidebar.php'); ?>

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
      <img class="animation__shake" src="../images/logo.jpg" alt="AdminLTELogo" height="60" width="60">
    </div>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Reports</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Total Sales</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <section class="content">
        <div class="row">
          <div class="col-12">
            <div class="box">
              <div class="box-header with-border">
                <div class="float-right">
                  <form method="POST" class="form-inline" action="salesbyproduct.php">
                    <div class="form-group">
                      <label for="date_from" class="mr-2">From</label>
                      <input type="text" class="form-control" id="date_from" name="date_from">
                    </div>
                    <div class="form-group ml-2">
                      <label for="date_to" class="mr-2">To</label>
                      <input type="text" class="form-control" id="date_to" name="date_to">
                    </div>
                    <!-- Hidden input to hold the combined date range for the print form -->
                    <input type="hidden" id="date_range_hidden" name="date_range">
                    <button type="submit" class="btn btn-success btn-sm btn-flat ml-2" name="print">
                      <span class="glyphicon glyphicon-print"></span> Print
                    </button>
                  </form>
                </div>
              </div>
              <div class="box-body">
                <div class="table-responsive">
                  <table id="example1" class="table table-bordered w-100">
                    <thead>
                      <tr>
                        <th>Product Name</th>
                        <th>Quantity Sold</th>
                      </tr>
                    </thead>
                    <tbody id="transaction-data">
  <!-- Fetched data will be inserted here -->
</tbody>

                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <?php include 'includes/footer.php'; ?>
    <?php include '../includes/profile_modal.php'; ?>

  </div>

  <?php include 'includes/scripts.php'; ?>

  <script>
    $(function () {
        function fetchQuantitySold(startDate, endDate) {
            $.ajax({
                type: 'POST',
                url: 'fetch_quantity.php', // Adjust the path if necessary
                data: { start_date: startDate, end_date: endDate },
                success: function (response) {
                    $('#transaction-data').html(response); // Adjust the ID to your table body
                },
                error: function () {
                    alert("Failed to fetch data.");
                }
            });
        }

        // Initialize date pickers
        var start = moment();
        var end = moment();

        function updateDateRange(start, end) {
            var from_date = start.format('YYYY-MM-DD');
            var to_date = end.format('YYYY-MM-DD');
            $('#date_from').val(from_date);
            $('#date_to').val(to_date);
            $('#date_range_hidden').val(from_date + ' - ' + to_date);
            fetchQuantitySold(from_date, to_date);
        }

        $('#date_from').daterangepicker({
            singleDatePicker: true,
            startDate: start,
            locale: { format: 'YYYY-MM-DD' }
        }, function(start, end) {
            updateDateRange(start, moment($('#date_to').val()));
        });

        $('#date_to').daterangepicker({
            singleDatePicker: true,
            startDate: end,
            locale: { format: 'YYYY-MM-DD' }
        }, function(start, end) {
            updateDateRange(moment($('#date_from').val()), end);
        });

        // Initial fetch for today's sales
        var today = moment().format('YYYY-MM-DD');
        updateDateRange(moment(today), moment(today));
    });
</script>

</body>

</html>
