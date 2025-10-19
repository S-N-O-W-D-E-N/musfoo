<?php
include('includes/header.php');
include('includes/session.php');
include('includes/connect.php');
$con = $lib->openConnection();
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
                <div class="box-header with-border">
                  <h5 class="box-title"><i class="fa fa-shop"></i> <b>Most Popular Shop</b></h5>
                </div>
                <div class="box-body">
                    <div class="alert" style="background: #009940;">
						<div class="table-responsive">
						<table class="table">
							<thead style="display: flex;">
								<tr>
								    <?php
                                    $stmt4 = $con->prepare("SELECT * FROM users u 
                                    INNER JOIN products p ON u.id = p.shop_id
                                    INNER JOIN details d ON d.product_id = p.id
                                    WHERE u.type=2 AND u.status=1
                                    GROUP BY p.shop_id
                                    ORDER BY COUNT(p.shop_id) DESC");
                                    $stmt4->execute();
								    if($stmt4->rowCount()>0){
								        while($row4=$stmt4->fetch()){
								            ?>
								            
											<th style="background: linear-gradient(135deg, #fff9c4, #ffe082, #ffd54f); border-radius: 10%; border: 10px solid #009940">
												<a href="./shop_product.php?user_id=<?=$row4['id'];?>" style="text-decoration: none; color: #222; font-size: 16px; display: flex; justify-content: space-between; align-items: center;">
												    <img src="./images/<?=$row4['profile'];?>" style="border-radius: 10px; margin-right: 10px" width="100" height="100" alt="">
												    <div>
												        <center><b><?=$row4['shopname'];?></b></center>
												        <span class="badge bg-success">Visit</span>
												    </div>
												    
												</a>
											</th>
											
								            <?php
								        }
								    }
								    ?>
								</tr>
							</thead>
						</table>
						</div>
					</div>
                </div>
              </div>
              <br>
              
              <div class="box box-solid" style="padding: 20px">
                <div class="box-header with-border">
                  <h5 class="box-title"><i class="fa fa-shop"></i> <b>Shop by store</b></h5>
                </div>
                <div class="box-body">
                    <table class="table table-hover">
                        <?php
                            $stmt5 = $con->prepare("SELECT * FROM users WHERE type=2 AND status=1");
                            $stmt5->execute();
						    if($stmt5->rowCount()>0){
						        while($row5=$stmt5->fetch()){
						            ?>
                                <tr class="alert">
                                    
                                    <td>
                                        <a href="./shop_product.php?user_id=<?=$row5['id'];?>" style="text-decoration: none; color: #222; font-size: 16px; display: flex; flex-direction: row; justify-content: flex-start; align-items: center">
                                            <img src="./images/<?=$row5['profile'];?>" style="border-radius: 10px; margin-right: 10px" width="80" height="80" alt="">
    									    <div>
    									        <center><b><?=$row5['shopname'];?></b></center>
    									        <small><i class="fas fa-motorcycle"></i> &#8369;<?=number_format(50, 2);?></small><br>
    									        <span class="badge d-block mb-2" style="width: 100px; font-size: 12px; padding: 4px; background: #F0FFF0; border: 1px solid green">
                                                      <div class="star-rating">
                                                        <i class="fas fa-star"></i>
                                                        <?php 
                                                        $avg = 0;
                                                        $sum = 0;
                                                        $count = 0;
                                                        $stmt_ratings = $con->prepare("SELECT * FROM tbl_ratings WHERE shop_id = ?");;
                                                        $stmt_ratings->execute([$row5['id']]);

                                                        if($stmt_ratings->rowCount()>0){
                                                            while($ratings = $stmt_ratings->fetch()){
                                                                $sum += $ratings['rating'];
                                                                $count++;
                                                            }
                                                            
                                                            $avg = $sum/$count;
                                                        }
                                                        echo number_format($avg,1);
                                                        ?>
                                                        / 5.0
                                                        
                                                      </div>
                                                </span>
    									    </div>
                                        </a>
                                    </td>
                                </tr>
                        <?php } } ?>
                    </table>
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
          <a href="shop_list.php" class="col-4 text-center" style=" color: #009940">
          <div style="display: flex; flex-direction: column">
              <i class="fas fa-store"></i>
              <span>Shop</span>
          </div>
          </a>
          <a href="./profile.php" class="col-4 text-center" style=" color: #000">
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
</body>

</html>