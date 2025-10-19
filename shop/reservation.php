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
              <h1 class="m-0">Reservation List</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">LIst Of All Reservation</li>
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
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Guest Information</th>
                                <th>Booking Information</th>
                                <th>Tools</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $stmt_booking = $con->prepare("SELECT *, tb.id as id FROM tblbooking tb
                            LEFT JOIN users u ON u.id = tb.user_id WHERE tb.shop_id = ? AND tb.type = ? And tb.status = ?");
                            $stmt_booking->execute([$_SESSION['shop'], 1, 0]);
                            $i=1;
                            while($row = $stmt_booking->fetch()){
                            ?>
                             <tr>
                                 <td><?=$i++;?></td>
                                 <td>
                                     <div>
                                         <label>Reservation ID: </label>
                                         <?=$row['rid'];?>
                                     </div>
                                     <div>
                                         <label>Fullname: </label>
                                         <?=$row['firstname'];?> <?=$row['middlename'];?> <?=$row['lastname'];?>
                                     </div>
                                     <div>
                                         <label>Address: </label>
                                         <?=$row['address'];?>
                                     </div>
                                     <div>
                                         <label>Email: </label>
                                         <?=$row['email'];?>
                                     </div>
                                     <div>
                                         <label>Mobile Number: </label>
                                         <?=$row['mobilenum'];?>
                                     </div>
                                 </td>
                                 <td>
                                     <div>
                                         <label>Date of Event: </label>
                                         <?=$row['booking_date'];?>
                                     </div>
                                     <div>
                                         <label>Type of Event: </label>
                                         <?=$row['booking_type'];?>
                                     </div>
                                     <div>
                                         <label>Guests: </label>
                                         <?=$row['booking_guest'];?>
                                     </div>
                                 </td>
                                 <td>
                                     <a href="reservation_approve.php?id=<?=$row['id'];?>" class="btn btn-success" name="btn_approve">Approve</a>
                                     <a href="reservation_decline.php?id=<?=$row['id'];?>" class="btn btn-danger" name="btn_decline">Decline</a>
                                 </td>
                             </tr>
                             <?php } ?>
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
    <?php include 'includes/category_modal.php'; ?>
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
</body>

</html>