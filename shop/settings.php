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

if(isset($_POST['submit'])){
    $fileName = $_FILES['qr']['name'];
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($fileName);
    
    
    $stmt1 = $con->prepare("SELECT * FROM users WHERE id = ?");
    $stmt1->execute([$_SESSION['shop']]);
    
    if($stmt1->rowCount()>0){
        $stmt2 = $con->prepare("UPDATE users SET qr = ? WHERE id = ?");
        $stmt2->execute([$fileName, $_SESSION['shop']]);
        move_uploaded_file($_FILES['qr']['tmp_name'], $targetFile); 
    
    }else{
        $stmt3 = $con->prepare("UPDATE users SET qr = ? WHERE id = ?");
        $stmt3->execute([$fileName, $_SESSION['shop']]);
        move_uploaded_file($_FILES['qr']['tmp_name'], $targetFile); 
    
    }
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
          <h1 class="m-0">Manage Gcash QR for scanning</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">QR Code</li>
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
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="card">
                                    <div class="card-body">
                                        <?php
                                            $stmt4 = $con->prepare("SELECT * FROM users WHERE id = ? AND qr != ''");
                                            $stmt4->execute([$_SESSION['shop']]);
                                            
                                            if($stmt4->rowCount()>0){
                                                $qr = $stmt4->fetch();
                                                ?>
                                                <img src="./uploads/<?=$qr['qr'];?>" class="w-40" name="qr">
                                                <?php
                                            }else{
                                                ?>
                                                <img src="./download.png" class="w-40" name="qr">
                                                <?php
                                            }
                                        ?>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <label>Add QR Image for payment</label>
                                <input type="file" name="qr" class="form-control">
                                <br>
                                <button type="submit" name="submit" class="btn btn-default">Submit</button>
                            </div>
                            <div class="col-lg-3"></div>
                        </div>
                        <div>
                            
                        </div>
                    </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/et_modal.php'; ?>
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
        url: 'et_row.php',
        data: { id: id },
        dataType: 'json',
        success: function (response) {
          console.log('Response:', response);  // Debugging: Log the response
          $('.etid').val(response.id);
          $('#edit_name').val(response.name);
          $('.etname').html(response.name);
        },
        error: function (xhr, status, error) {
          console.error('AJAX Error:', status, error);  // Debugging: Log AJAX errors
        }
      });
    }
  </script>
</body>

</html>