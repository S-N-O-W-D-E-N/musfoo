<?php
include('includes/header.php');
include('includes/session.php');
include('includes/connect.php');
$con = $lib->openConnection();
?>

<style>
    /* Background image and styling */
    .content-wrapper {
    background: url('images/bg.png') no-repeat center center fixed;
    background-blend-mode: screen;
    opacity: 0.95;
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
    
    #overlay-text::-webkit-scrollbar{
    display: none; /* Hide the scrollbar */
    }
    
    .carousel {
      height: 400px; /* Set your desired height */
      overflow: hidden; /* Hide anything that exceeds the container */
      position: relative;
    }
    
    .carousel img {
      height: 400px;
      width: 100%;
      object-fit: cover; /* Options: cover, contain, fill */
      display: block;
    }
    
    .funnel-icon {
      font-size: 12px;
      cursor: pointer;
    }

  .search-input {
    width: 0;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 25px;
    outline: none;
    opacity: 0;
    transition: all 0.4s ease;
  }

  .search-input.active {
    width: 250px;
    opacity: 1;
  }

  .search-btn {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    position: absolute;
    right: 8px;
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
            
              <!-- Carousel -->
              <br><br><br>
              
             
              <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" style="border: 10px solid #f2f2f2">
                <ol class="carousel-indicators">
                  <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                  <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                  <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                  <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
                </ol>
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img class="d-block w-100 img-thumbnail" src="images/slide.jpg" alt="First slide">
                  </div>
                  <div class="carousel-item">
                    <img class="d-block w-100 img-thumbnail" src="images/slide1.jpg" alt="Second slide">
                  </div>
                  <div class="carousel-item">
                    <img class="d-block w-100 img-thumbnail" src="images/slide2.webp" alt="Third slide">
                  </div>
                  <!-- Centered Search Bar -->
                  <div class="carousel-caption d-flex justify-content-center align-items-center" style="top: 50%; transform: translateY(-50%);">
                    
                  </div>
                </div>
                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="sr-only">Next</span>
                </a>
              </div>
              <br>
              
              <!--EXPLORE SHOP-->
    		  <div class="row">
    				<div class="col-md-12">
    					<div class="alert" style="background: #009940;">
    						<h4 style="color: yellow">Explore Shops </h4>
    						<hr style="border: 1px dashed yellow">
    						<div class="table-responsive">
    						<table class="table">
    							<thead style="display: flex;">
    								<tr>
    								    <?php
                                        $stmt4 = $con->prepare("SELECT * FROM users WHERE type=2 AND status=1");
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
    			
              <!--BEST SELLER PRODUCTS-->
    		  <div class="row">
    				<div class="col-md-12">
    					<div class="alert" style="background: white;">
    						<h4 style="color: black">Most Popular </h4>
    						<hr style="border: 1px dashed black">
    						<div class="table-responsive">
    						<table class="table">
    							<thead style="display: flex;">
    								<tr>
    								    <?php
                                        $stmt5 = $con->prepare("SELECT *, p.id AS id FROM users u 
                                          INNER JOIN products p  ON p.shop_id = u.id 
                                          INNER JOIN details d ON d.product_id = p.id
                                          WHERE p.delete_flag = 0 AND u.status = 1 AND p.inventory = 1
                                          GROUP BY d.product_id
                                          ORDER BY COUNT(d.product_id) DESC");
                                        $stmt5->execute();
    								    if($stmt5->rowCount()>0){
    								        while($row=$stmt5->fetch()){
    								            ?>
    								            
    											<th style="background: linear-gradient(135deg, #fff9c4, #ffe082, #ffd54f); border-radius: 10%; border: 10px solid white; padding: 0;">
    											    <?php
    											          echo "<div class='row' style='width: 200px'>";
                                                          $image = !empty($row['photo']) ? 'images/' . $row['photo'] : 'images/noimage.jpg';
                                                          $price_display = number_format($row['price'], 2);
                                                          $sold = $row['sold'];
                                                          $avstock = $row['available_stock'];
                                        
                                                          echo "
                                                            <div class='col-12 col-sm-12 col-lg-12' style='margin-bottom: 10px'>
                                                              <div class='box box-solid' style='background: none !important;; padding: 0'>
                                                                <div class='box-body prod-body'>
                                                                
                                                                  <a href='product.php?product=" . $row['id'] . "'>
                                                                    <div style='position: relative;'>
                                                                      <img src='" . htmlspecialchars($image) . "' style='width: 100%; height: 200px' class='img-thumbnail'>
                                                                    </div>
                                                                  </a>
                                                                  
                                                                </div>
                                                                
                                                                <div class='box-footer' style='color: #222; padding: 10px'>
                                                                  <b>&#8369; " . $price_display . "</b><br>
                                                                  <h5 style='font-weight: bold; color: limegreen; margin-top: 4px;'>" . htmlspecialchars($row['name']) . "    </h5>
                                                                </div>
                                                                
                                                              </div>
                                                            </div>
                                                          ";
                                                        echo "</div>";
    											    ?>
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
    			
              <!-- Products Section -->
              <form style="position: relative; padding: 4px; display: flex; justify-content: space-between; align-items: center; background: #009940" class="w-100">
                      <input class="form-control me-2 search-input" type="search" placeholder="Search..." id="search_prod" aria-label="Search">
                      <button type="button" class="search-btn" id="search-icon">🔍</button>
                    </form>
                    
                    
            <script>
              const searchBtn = document.getElementById('search-icon');
              const searchInput = document.querySelector('.search-input');
            
              searchBtn.addEventListener('click', () => {
                searchInput.classList.toggle('active');
                if (searchInput.classList.contains('active')) {
                  searchInput.focus();
                } else {
                  searchInput.blur();
                }
              });
            </script>
              <h3 style="display: flex; justify-content: space-between; align-items: center; background: #009940; padding: 10px; color: yellow; font-weight: bold">
                  <div>Products</div>
                  <div>    
                    <span class="funnel-icon dropdown-toggle" id="funnelDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      🔽 Filter by
                    </span>
                    <div class="dropdown-menu" aria-labelledby="funnelDropdown">
                        <?php 
                        $stmt_categ = $con->prepare("SELECT * FROM category c WHERE c.id IN (SELECT p.categ_id FROM products p WHERE p.inventory = 1 AND p.delete_flag = 0)");
                        $stmt_categ->execute();
                        while($row_categ=$stmt_categ->fetch()){
                            ?>
                            <a class="dropdown-item categ_list" data-id="<?=$row_categ['id'];?>" href="#">Filter by <?=$row_categ['name'];?></a>
                            <?php
                        }
                        ?>
                    </div>
                  </div>
              </h3>
              <div id="product_container">
              <?php
              $query = "SELECT * FROM users u 
              INNER JOIN products p  ON p.shop_id = u.id 
              WHERE p.delete_flag = 0 AND u.status = 1 AND p.inventory = 1";
              $result = $conn->query($query);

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
                    echo "<div class='alert alert-warning'>No products found.</div>";
              }
              ?>
              </div>
            </div>
          </div><!-- /.content -->
        </div><!-- /.container -->
      </div><!-- /.content-wrapper -->
      <?php include('includes/footer.php'); ?>
    </div><!-- ./wrapper -->
    <br><br><br>
   
    <?php if (isset($_SESSION['user'])): ?>
      <div class="row" style="position: fixed; bottom: 0; left: 0; width: 100%; background: white; padding: 10px">
          <a href="./index.php" class="col-4 text-center" style=" color: #009940">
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
        $(document).ready(function () {
          $('[data-widget="pushmenu"]').PushMenu();
        });

    </script>
    <script>
      function getDetails() {
        $.ajax({
          type: 'POST',
          url: 'cart_details.php',
          dataType: 'html', // Changed to 'html'
          success: function(response) {
            $('#tbody').html(response);
          },
          error: function(xhr, status, error) {
            console.error("Error fetching cart details:", error);
          }
        });
      }

      // Call getDetails to update the cart details on page load
      $(document).ready(function() {
        getDetails();
        
        $('#search_prod').on('keyup', function(){
            $.ajax({
              type: 'POST',
              url: 'search_prod.php',
              data: {
                  search: $(this).val()
              },
              success: function(response) {
                $('#product_container').html(response);
              },
              error: function(xhr, status, error) {
                console.error("Error fetching products:", error);
              }
            });
        })
      });
      
      $(function(){
          
        $(document).on('click', '.categ_list', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.ajax({
              type: 'POST',
              url: 'search_prod2.php',
              data: {
                search: id,
              },
              success: function(response) {
                $('#product_container').html(response);
              },
              error: function(xhr, status, error) {
                console.error("Error fetching products:", error);
              }
            });
        });
      })
    </script>
</body>

</html>