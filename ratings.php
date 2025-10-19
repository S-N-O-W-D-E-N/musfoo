<?php include 'includes/header.php'; ?>
<?php include 'includes/session.php'; ?>
<?php
include('includes/connect.php');
$con = $lib->openConnection();

$prod_items = $_SESSION['prod_items']; 
if (isset($_SESSION['user'])) {
    $user_id = $user['id'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $rating = $_POST['rating'];
    $review = $_POST['review'];
    
    $result = [];
    foreach ($prod_items as $prod_item){
        $stmt_check = $con->prepare("SELECT * FROM products WHERE id = ?");
        $stmt_check->execute([$prod_item]);
        $row_check = $stmt_check->fetch();
        $shop_id = $row_check['shop_id'];
        
        // if (!in_array($shop_id, $result)) {
        //     $result[] = $shop_id;
        // }
        
        $stmt_in = $con->prepare("INSERT INTO tbl_ratings (user_id, shop_id, prod_id, rating, review) VALUES (?, ?, ?, ?, ?)");
        $stmt_in->execute([$user_id,$shop_id,$prod_item,$rating,$review]);
        
    }
    
    // foreach ($result as $val){
        
    //     $stmt_in = $con->prepare("INSERT INTO tbl_ratings (user_id, shop_id, rating, review) VALUES (?, ?, ?, ?)");
    //     $stmt_in->execute([$user_id,$val,$rating,$review]);
        
    // }
    
    
header('location: profile.php');


}

$reviews = $con->prepare("SELECT * FROM tbl_ratings a 
INNER JOIN users b ON a.user_id = b.id ORDER BY a.created_at DESC");
$reviews->execute();
?>
<style>
  /* Background image and styling */
  body {
    background: url('images/bg.png') no-repeat center center fixed;
    background-size: cover;
  }

  .login-box {
    margin-top: 10%;
    background: rgba(255, 255, 255, 0.95);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
  }

  .login-box-body {
    padding: 20px;
  }
  
          .review-form {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            height: 50vh;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            font-size: 2em;
            color: #ddd;
            cursor: pointer;
        }

        .star-rating input[type="radio"]:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffc107;
        }

        .card-review {
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
        }

        .badge-rating {
            font-size: 1rem;
            color: #fff;
            background-color: #28a745;
            padding: 5px 10px;
            border-radius: 0.25rem;
        }

        textarea {
            resize: none;
            font-size: 40px;
        }
</style>
<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-box-body">
      <p class="login-box-msg"><center><h5>LEAVE A REVIEW</h5></center></p>
      <hr>

      <form method="POST">
            <div class="form-group">
                <label>Your Rating</label>
                <div class="star-rating d-flex justify-content-center">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>" required>
                        <label for="star<?= $i ?>">★</label>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="form-group">
                <label>Your Review</label>
                <textarea name="review" rows="4" class="form-control" placeholder="Share your thoughts..." required></textarea>
            </div>
            <br><br>
            <center>
                <a href="index.php" class="btn btn-sm btn-danger w-25">Skip</a>
                <button class="btn btn-sm btn-success  w-50">Submit Review</button>
            </center>
     
      </form>
    </div>
  </div>

  <?php include 'includes/scripts.php' ?>

</body>

</html>
