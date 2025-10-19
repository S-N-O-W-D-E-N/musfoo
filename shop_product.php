<?php
include('includes/header.php');
include('includes/session.php');
include('includes/connect.php');
$con = $lib->openConnection();

// Get the user_id from the URL
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

$stmt_shopname = $con->prepare("SELECT * FROM users WHERE id = ?");
$stmt_shopname->execute([$user_id]);
$shopname = $stmt_shopname->fetch();

$stmt_user = $con->prepare("SELECT * FROM users WHERE id = ?");
$stmt_user->execute([$_SESSION['user']]);
$user = $stmt_user->fetch();

$stmt_ratings = $con->prepare("SELECT * FROM tbl_ratings WHERE shop_id = ?");;
$stmt_ratings->execute([$user_id]);

?>

<style>
    /* Background image and styling */
    .content-wrapper {
        /*background: white;*/
        background: url('images/bg.jpg');
        background-blend-mode: screen;
        /*opacity: 0.95;*/
        background-size: cover;
    }
    
    .content-wrapper::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(0, 0, 0, 0.7); /* Adjust 0.5 to make it darker or lighter */
      z-index: -1;
    }

    .box {
        background-color:
          white;
    }
  
    .card{

        width: 380px;
        border: none;
        border-radius: 15px;
        padding: 8px;
        background-color: #fff;
        position: relative;
        height: 370px;
    }

    .upper{

        height: 100px;

    }

    .upper img{

        width: 100%;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;

    }

    .user{
        position: relative;
    }

    .profile img{

        
        height: 80px;
        width: 80px;
        margin-top:2px;
        border: 2px solid green;

       
    }

    .profile{

        position: absolute;
        top:-50px;
        left: 38%;
        height: 90px;
        width: 90px;
        border:3px solid #fff;

        border-radius: 50%;

    }

    .follow{

        border-radius: 15px;
        padding-left: 20px;
        padding-right: 20px;
        height: 35px;
    }

    .stats span{

        font-size: 20px;
    }
       
    .modal-content {
      color: #222;
      border: none;
      border-radius: 1rem;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    
    .modal-content label{
        float: left;
    }

    #reservationmodal .modal-header,
    #reservationmodal .modal-footer {
      color: white !important;
      background: linear-gradient(135deg, #4facfe, #00f2fe); /* gradient */
      border: none;
    }
    
    #bookingmodal .modal-header,
    #bookingmodal .modal-footer {
      color: white !important;
      background: linear-gradient(135deg, #a8e063, #56ab2f); /* gradient */
      border: none;
    }    
    
    

    .btn-custom {
      background-color: crimson;
      color: #fff;
      border: none;
    }

    .btn-custom:hover {
      background-color: #f1f1f1;
    }
    .star-rating .fa-star {
      color: #ffc107; /* Bootstrap warning color (gold) */
    }
    .star-rating .fa-star-half-alt {
      color: #ffc107;
    }
    .star-rating .fa-star-empty {
      color: #e4e5e9; /* light gray for empty stars */
    }
</style>
<body class="hold-transition layout-top-nav sidebar-collapse">
  <div class="wrapper">
    <?php include('includes/navbar.php'); ?>

    <div class="content-wrapper">
      <div class="container">
        <div class="content">
          <div class="row">
            <div class="col-sm-12">
                
              
               <br><br><br>
               <div class="container d-flex justify-content-center align-items-center">
             
                 <div class="card">
    
                  <div class="upper">
    
                    <img src="./images/banner.jpg" class="img-fluid">
                    
                  </div>
                  <div class="user text-center">
    
                    <div class="profile">
    
                      <img src="./images/<?=$shopname['profile'];?>" class="rounded-circle" width="80">
                      
                    </div>
    
                  </div>
    
    
                  <div class="mt-5 text-center">
    
                    <h4 class="mb-0"><?=$shopname['shopname'];?></h4>
                    <span class="text-muted d-block mb-2"><?=$shopname['address'];?></span>
                    <center>
                        <!--<a href="#">-->
                        <span class="badge d-block mb-2" style="width: 100px; font-size: 12px; padding: 4px; background: #F0FFF0; border: 1px solid green">
                              <div class="star-rating">
                                <i class="fas fa-star"></i>
                                <?php 
                                $avg = 0;
                                $sum = 0;
                                $count = 0;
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
                        <!--</a>-->
                    </center>
                    <?php
                    if(isset($_SESSION['user'])){
                        ?>
                        <button class="btn btn-success btn-sm follow" data-toggle="modal" data-target="#bookingmodal">Book Now</button>
                        <button class="btn btn-info btn-sm follow" data-toggle="modal" data-target="#reservationmodal">Reserve Now</button>
                        <?php
                    }else{
                        ?>
                        <button class="btn btn-success btn-sm follow" onclick="window.alert('Please login first!')">Book Now</button>
                        <button class="btn btn-info btn-sm follow" onclick="window.alert('Please login first!')">Reserve Now</button>
                        <?php
                    }
                    ?>
                    
                    
                    <!--Modals-->
                      <!-- For reservation -->
                      <form method="POST" action="booking.php" class="modal fade" id="bookingmodal" tabindex="-1" aria-labelledby="gradientModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="gradientModalLabel">Booking Form</h5>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="user_id" value="<?=$_SESSION['user'];?>">
                              <input type="hidden" name="shop_id" value="<?=$shopname['id'];?>">
                              <div>
                                  <label>Name: </label><br>
                                  <input type="text" class="form-control" name="name" value="<?=$user['firstname'].' '.$user['middlename'].' '.$user['lastname'];?>" readonly>
                              </div><br>
                              <div>
                                  <label>Date of Event / Service: </label><br>
                                  <input type="date" placeholder="Choose date of event..." class="form-control" name="dateofevent" required>
                              </div><br>
                              <div>
                                  <label>Type of Event: </label><br>
                                  <input type="text" placeholder="Enter type of event..." class="form-control" name="typeofevent" required>
                              </div><br>
                              <div>
                                  <label>How many guest: </label><br>
                                  <input type="number" placeholder="Enter number of guest..." class="form-control" name="guestnum" required>
                              </div><br>
                              <div>
                                  <label>Dietary Requirements: </label><br><br>
                                  <div class="alert alert-default" style="border-left: 4px groove orange; text-align: left">
                                      Halal food only (prepared and certified according to Islamic dietary laws).
                                  </div>
                              </div><br>
                              <h3>Contact Information</h3><br>
                              <div>
                                  <label>Email: </label><br>
                                  <input type="email" placeholder="Enter email..." class="form-control" value="<?=$user['email'];?>" name="email">
                              </div><br>
                              <div>
                                  <label>Phone Number: </label><br>
                                  <input type="text" placeholder="Enter mobile number..." class="form-control" value="<?=$user['contact'];?>" name="mobilenum">
                              </div><br>
                              
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-custom" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-light" name="book_now">Book now</button>
                            </div>
                          </div>
                        </div>
                      </form>
                      <form method="POST" action="reservation.php" class="modal fade" id="reservationmodal" tabindex="-1" aria-labelledby="gradientModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="gradientModalLabel">Reservation Form</h5>
                            </div>
                            <div class="modal-body">
                              <?php
                              function generateReservationID() {
                                // Prefix with "RSV" and current date
                                $prefix = 'RSV';
                                $date = date('Ymd'); // e.g., 20250502
                            
                                // Generate a random 6-character string
                                $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));
                            
                                // Combine to form reservation ID
                                $reservationID = $prefix . '-' . $date . '-' . $random;
                            
                                return $reservationID;
                            }
                                $reservationID = generateReservationID();
                                echo "Your Reservation ID: " . $reservationID;

                              ?>
                              
                              <input type="hidden" name="user_id" value="<?=$_SESSION['user'];?>">
                              <input type="hidden" name="shop_id" value="<?=$shopname['id'];?>">
                              <input type="hidden" name="rid" value="<?=$reservationID;?>">
                              <div>
                                  <label>Name: </label><br>
                                  <input type="text" class="form-control" name="name" value="<?=$user['firstname'].' '.$user['middlename'].' '.$user['lastname'];?>" readonly>
                              </div><br>
                              <div>
                                  <label>Date of Event / Service: </label><br>
                                  <input type="date" placeholder="Choose date of event..." class="form-control" name="dateofevent" required>
                              </div><br>
                              <div>
                                  <label>Type of Event: </label><br>
                                  <input type="text" placeholder="Enter type of event..." class="form-control" name="typeofevent" required>
                              </div><br>
                              <div>
                                  <label>How many guest: </label><br>
                                  <input type="number" placeholder="Enter number of guest..." class="form-control" name="guestnum" required>
                              </div><br>
                              <div>
                                  <label>Dietary Requirements: </label><br><br>
                                  <div class="alert alert-default" style="border-left: 4px groove orange; text-align: left">
                                      Halal food only (prepared and certified according to Islamic dietary laws).
                                  </div>
                              </div><br>
                              <h3>Contact Information</h3><br>
                              <div>
                                  <label>Email: </label><br>
                                  <input type="email" placeholder="Enter email..." class="form-control" value="<?=$user['email'];?>" name="email">
                              </div><br>
                              <div>
                                  <label>Phone Number: </label><br>
                                  <input type="text" placeholder="Enter mobile number..." class="form-control" value="<?=$user['contact'];?>" name="mobilenum">
                              </div><br> 
                              
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-custom" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-light" name="reserve_now">Reserve now</button>
                            </div>
                          </div>
                        </div>
                      </form>
    
    
                    <div class="d-flex justify-content-center align-items-center mt-4 px-4">
    
                      <div class="stats" style="padding-right: 20px; padding-left: 20px; border-right: 2px solid grey">
                        <h6 class="mb-0">Products</h6>
                        <?php 
                        $stmt2 = $con->prepare("SELECT * FROM products WHERE shop_id = ?");
                        $stmt2->execute([$shopname['id']]);
                        $tot_prod = $stmt2->rowCount();
                        ?>
                        <span><?=number_format($tot_prod,0);?></span>
    
                      </div>
    
    
                      <div class="stats" style="padding-right: 20px; padding-left: 20px; ">
                        <h6 class="mb-0">Stocks</h6>
                        <?php
                        $stmt4 = $con->prepare("SELECT * FROM products a 
                        WHERE a.shop_id = ?");
                        $stmt4->execute([$shopname['id']]);
                        ?>
                        <span>
                        <?php 
                        $tot_stock=0;
					        if($stmt4->rowCount()>0){
					            
					            while($row4=$stmt4->fetch()){
					                
					                $stock = $row4['available_stock'];
					                $tot_stock += $stock;
					                
					            }
					        }
					        echo number_format($tot_stock,0);
					    ?>
                        </span>
    
                      </div>
                      
                    </div>
                    
                  </div>
                   
                 </div>
    
               </div>
              <!-- Products Section -->
              <h4 style="background: #009940; padding: 10px; color: yellow; font-weight: bold"><?=$shopname['shopname'];?> Products</h4>
              <?php
              // Query to get products where shop_id matches user_id
              $query = "SELECT * FROM products WHERE delete_flag = 0 AND shop_id = ?";
              $stmt = $conn->prepare($query);
              $stmt->bind_param("i", $user_id);
              $stmt->execute();
              $result = $stmt->get_result();

              if ($result->num_rows > 0) {
                echo "<div class='row'>";
                while ($row = $result->fetch_assoc()) {
                  $image = !empty($row['photo']) ? 'images/' . $row['photo'] : 'images/noimage.jpg';
                  $price_display = number_format($row['price'], 2);
                  $sold = $row['sold'];
                  $avstock = $row['available_stock'];
                  echo "
                    <div class='col-6 col-sm-4 col-lg-3' style='margin-bottom: 10px'>
                      <div class='box box-solid' style='background: #F4F3EE; padding: 10px'>
                        <div class='box-body prod-body'>
                          <a href='product.php?product=" . $row['id'] . "'>
                            <div style='position: relative;'>
                              <img src='" . htmlspecialchars($image) . "' style='width: 100%; height: 150px' class='img-thumbnail'>
                            </div>
                            <h5 style='font-weight: bold; color: limegreen; margin-top: 4px; text-align: center'>" . htmlspecialchars($row['name']) . "</h5>
                          </a>
                        </div>
                        <div class='box-footer' style='display: flex; justify-content: space-between; align-items: center; color: #222'>
                          <b>&#8369; " . $price_display . "</b>
                          <div style='display: flex; flex-direction: column; justify-content: flex-end; align-items: center; color: #222'>
                            <small>Stocks: " . $avstock . "</small>
                          </div>
                        </div>
                      </div>
                    </div>
                  ";
                }
                echo "</div>";
              } else {
                echo "No products found for this shop.";
              }
              ?>
            </div>
          </div><!-- /.content -->
        </div><!-- /.container -->
      </div><!-- /.content-wrapper -->

      <?php include('includes/footer.php'); ?>
    </div><!-- ./wrapper -->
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
    <?php include('includes/scripts.php'); ?>
    <script>
      function getDetails() {
        $.ajax({
          type: 'POST',
          url: 'cart_details.php',
          dataType: 'html',
          success: function (response) {
            $('#tbody').html(response);
          },
          error: function (xhr, status, error) {
            console.error("Error fetching cart details:", error);
          }
        });
      }

      // Call getDetails to update the cart details on page load
      $(document).ready(function() {
        getDetails();
      });
    </script>
</body>

</html>
