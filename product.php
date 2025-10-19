<?php
include ('includes/session.php');
include ('includes/header.php');
include ('includes/connect.php');
$con = $lib->openConnection();
$slug = $_GET['product'];

try {
    // Retrieve product details without category and counter
    $stmt = $conn->prepare("
        SELECT *, p.name AS prodname, p.id AS prodid 
        FROM products p
        INNER JOIN users u ON p.shop_id=u.id
        WHERE p.id = ? AND p.delete_flag=0");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    $stmt2 = $con->prepare("SELECT * FROM products WHERE shop_id = ?");
    $stmt2->execute([$product['shop_id']]);
    
    $stmt3 = $con->prepare("SELECT * FROM products a 
    INNER JOIN details b ON a.id = b.product_id
    WHERE a.shop_id = ?");
    $stmt3->execute([$product['shop_id']]);
    
    $stmt4 = $con->prepare("SELECT * FROM products WHERE shop_id = ? AND inventory = ?");
    $stmt4->execute([$product['shop_id'], 1]);
    
    $stmt5 = $con->prepare("SELECT * FROM users WHERE id = ?");
    $stmt5->execute([$product['shop_id']]);
    $row5 = $stmt5->fetch();


    if (!$product) {
        $_SESSION['error'] = 'Product not found.';
        header('Location: index.php');
        exit();
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Error: ' . $e->getMessage();
    header('Location: index.php');
    exit();
}
?>

<style>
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
      background-color: rgba(0, 0, 0, 0.5; /* Adjust 0.5 to make it darker or lighter */
      z-index: -1;
    }

  .box {
    background-color:
      white;
  }
  
  #overlay-text::-webkit-scrollbar{
    display: none; /* Hide the scrollbar */
  }
    .review-card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .star-rating .fa-star{
      color: goldenrod !important;
    }

    .star-rating .fa-star-o {
      color: #e4e5e9;
    }

    .review-img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 15px;
    }

    .review-header {
      display: flex;
      align-items: center;
    }
</style>
<body class="hold-transition layout-top-nav sidebar-collapse">
    <div class="wrapper">
        <?php include ('includes/navbar.php'); ?>

        <div class="content-wrapper">
            <div class="container">
                <section class="content">
                    <div class="row">
                        <div class="col-sm-12">
                            
                            <br><br><br>
                            <div class="callout" id="callout" style="display:none">
                                <button type="button" class="close"><span aria-hidden="true">&times;</span></button>
                                <span class="message">Alert</span>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <img src="<?php echo (!empty($product['photo'])) ? 'images/' . $product['photo'] : 'images/noimage.jpg'; ?>"
                                        width="100%" class="zoom"
                                        data-magnify-src="<?php echo 'images/large-' . $product['photo']; ?>">
                                    <br><br>
                                    <form class="form-inline" id="productForm" style="position: fixed; bottom: 0; right: 0; width: 100%; z-index: 999; background: #f2f2f2; padding: 10px; border-top: 10px groove orange">
                                        <div class="form-group" style="width: 100%; display: flex; flex-direction: row; justify-content: space-between; align-items: center;">
                                            <div class="input-group col-md-6">
                                                <span class="input-group-btn">
                                                    <button type="button" id="minus"
                                                        class="btn btn-default btn-flat btn-lg">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </span>
                                                <input type="text" name="quantity" id="quantity"
                                                    class="input-lg" value="1" pattern="\d{1,11}" 
                                                    oninput="this.value = this.value.replace(/[^1-9]/g, '').slice(0, 11);" 
                                                    style="text-align: center; width: 80px; height: 48px">
                                                <span class="input-group-btn">
                                                    <button type="button" id="add"
                                                        class="btn btn-default btn-flat btn-lg">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </span>
                                                <input type="hidden" value="<?php echo $product['prodid']; ?>"
                                                    name="id">
                                            </div>
                                            <div style="width: 50%">
                                            <button type="submit" id="addToCartBtn" value="addtocart"
                                                class="btn btn-lg" style="margin-bottom: 4px; font-size: 12px; width: 100%; background: #033047; color: #F4F3EE">
                                                <i class="fa fa-shopping-cart"></i> Add to Cart
                                            </button><br>
                                            <button type="submit" id="buyNowBtn" value="buynow"
                                                class="btn btn-lg" style="font-size: 12px; width: 100%; background: limegreen; color: #F4F3EE">
                                                 Buy now
                                            </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-sm-6">
                                    <h2 class="page-header" style="color: limegreen; font-weight: bold"><?php echo htmlspecialchars($product['prodname']); ?></h2>
                                    <h3><b>&#8369; <?php echo number_format(!empty($product['discount_price']) ? $product['discount_price'] : $product['price'], 2); ?></b> <small>only</small></h3>
                                    <hr>
                                    <p><b>About this product:</b></p>
                                    <p><?php echo nl2br($product['description']); ?></p>
                                </div>
                            </div>
                            <br>
                            <hr> 
                            
        					<div class="row">
        						<div class="col-md-12">
        							<div class="alert" style="display: flex; justify-content: space-between; align-items: center; background: #033047">
        								<div style="display: flex; justify-content: space-between; align-items: center">
        									<img src="<?php echo (!empty($row5['profile'])) ? 'images/' . $row5['profile'] : 'images/shop_logo.jpg'; ?>" width="80" height="80" style="border-radius: 10px; border: 5px groove #222" alt="Store Image">
        									<h3 style="margin-left: 10px; color: #F4F3EE"><?php echo $product['shopname'];?></h3>
        								</div>
        								<div><a href="./shop_product.php?user_id=<?=$product['shop_id'];?>" style="text-decoration: none; background: goldenrod" class="btn">Visit</a></div>
        							</div>
        							<div class="alert" style="width: 100%">
        								<div style="display: flex; justify-content: flex-start; align-items: center">
        									<p style="padding: 10px; border-right: 1px solid #ddd">
        									    <b><?=$stmt2->rowCount();?></b>
        									    <br> products
        									</p>
        									
        									<p style="padding: 10px; border-right: 1px solid #ddd">
        									    <b><?=$product['available_stock']; ?></b> 
        									    <br> Available stock
        									</p>
        								</div>
        							</div>
        						</div>
        					</div>
        					<hr> 
        					<div class="container py-5">
                              <h2 class="text-center mb-5">Customer Reviews</h2>
                              <div class="row">
                                  
                                <?php 
                                $stmt_reviews = $con->prepare("SELECT * FROM tbl_ratings tr 
                                INNER JOIN users u ON u.id = tr.user_id WHERE tr.prod_id = ?");
                                $stmt_reviews->execute([$slug]);
                                if($stmt_reviews->rowCount()>0){
                                while($review=$stmt_reviews->fetch()){
                                    $dateString = $review['created_at']; // or any valid date string
                                    $timestamp = strtotime($dateString);
                                    
                                    // Convert to readable format
                                    $readableDate = date("F j, Y H:i a", $timestamp);
                                    
                                ?>
                            
                                <!-- Review 1 -->
                                <div class="col-md-6 col-lg-4">
                                  <div class="card review-card p-4">
                                    <div class="review-header mb-3">
                                      <div>
                                        <h5 class="mb-0"><?=$review['firstname'];?> <?=$review['lastname'];?></h5>
                                        <small class="text-muted">Reviewed on <?=$readableDate;?></small>
                                      </div>
                                    </div>
                                    <div class="star-rating mb-2">
                                      <?php 
                                      if($review['rating']==1){
                                      ?>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <?php } ?>
                                      <?php 
                                      if($review['rating']==2){
                                      ?>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <?php } ?>
                                      <?php 
                                      if($review['rating']==3){
                                      ?>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <?php } ?>
                                      <?php 
                                      if($review['rating']==4){
                                      ?>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="far fa-star" style="color: goldenrod"></i>
                                      <?php } ?>
                                      <?php 
                                      if($review['rating']==5){
                                      ?>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <i class="fas fa-star" style="color: goldenrod"></i>
                                      <?php } ?>
                                    </div>
                                    <p class="mb-0"><?=$review['review'];?></p>
                                  </div>
                                </div>
                                
                                <?php } ?>
                                <?php }else{
                                    ?>
                                    <div class="col-md-12 alert alert-warning">No reviews yet!</div>
                                    <?php
                                }?>
                              </div>
                            </div>
        					<div class="row">
        						<div class="col-md-12">
        							<div class="alert bg-light" style="background: white">
        								<h4>More from this shop </h4><hr>
        								
        								<div class="table-responsive">
        								<table class="table table-bordered">
        									<thead style="display: flex;">
        										<tr>
        										    <?php
        										    if($stmt4->rowCount()>0){
        										        while($row4=$stmt4->fetch()){
        										            ?>
        										            
                											<th>
                												<a href="./product.php?product=<?=$row4['id'];?>" style="text-decoration: none; color: #222; font-size: 16px">
                												<img src="./images/<?=$row4['photo'];?>" width="100" height="100" alt=""><br>
                												<b><span style="color: limegreen"><?= $row4['name']; ?></span></b><br>
                												<small>&#8369; <?= number_format($row4['price'], 2); ?></small>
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
        					<br>
        					<br>
        					<br>
        					<br>
                            <div class="fb-comments"
                                data-href="http://localhost/final_caps/product.php?product=<?php echo urlencode($slug); ?>"
                                data-numposts="10" width="100%">
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

    </div>

    <?php include 'includes/scripts.php'; ?>
    <script>
$(function () {
    $('#add').click(function (e) {
        e.preventDefault();
        var quantity = parseInt($('#quantity').val());
        if (!isNaN(quantity)) {
            $('#quantity').val(quantity + 1);
        }
    });

    $('#minus').click(function (e) {
        e.preventDefault();
        var quantity = parseInt($('#quantity').val());
        if (!isNaN(quantity) && quantity > 1) {
            $('#quantity').val(quantity - 1);
        }
    });

    $('#productForm').submit(function (e) {
        e.preventDefault();
        var quantity = parseInt($('#quantity').val());
        if (isNaN(quantity) || quantity < 1) {
            alert('Please enter a valid quantity.');
            return;
        }
        // Submit form or perform AJAX request here
    });
});
    </script>
</body>

</html>
 