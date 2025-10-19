<?php
include('includes/connect.php');
include('includes/header.php');
include('includes/session.php');

$con = $lib->openConnection();


// Check if latitude and longitude are set
if (isset($_POST['latitude']) && isset($_POST['longitude'])) {
// Store the delivery location in session
    $_SESSION['latitude'] = $_POST['latitude'];
    $_SESSION['longitude'] = $_POST['longitude'];

//     // Continue with the GCash payment process...
 } else {
//     // Handle the error if latitude or longitude is not set
     echo "Delivery location not set.";
     exit;
 }
 
 
 // Start by initializing line items and total
$line_items = [];
$total = 0;


// Initialize billing info
$billing_name = '';
$billing_email = '';
$billing_phone = '';

// If user is logged in, fetch cart details from the database
if (isset($_SESSION['user'])) {
    $user_id = $user['id'];
    $cart_query = "SELECT *, cart.quantity AS cart_quantity FROM cart LEFT JOIN products ON products.id=cart.product_id WHERE cart.user_id='$user_id' AND cart.type = 1";
    $cart_result = $conn->query($cart_query);
    
    if ($cart_result->num_rows > 0) {
        while ($row = $cart_result->fetch_assoc()) {
            $line_item = [
                'currency' => 'PHP',
                'amount' => intval($row['price'] * 100),
                'name' => $row['name'],
                'quantity' => intval($row['cart_quantity'])
            ];
            $line_items[] = $line_item;
            $total += ($row['price'] * $row['cart_quantity']) * 100;
        }
        // Set billing info from session user
        $billing_name = $user['firstname'] . ' ' . $user['lastname'];
        $billing_email = $user['email'];
        $billing_phone = $user['contact'];
        
        $_SESSION['checkout_session'] = $line_items;
    }
} 

?>
<style>
      /* Background image and styling */
      .content-wrapper {
      /*  background: url('images/bg.jpg') no-repeat center center fixed;*/
      /*  background-blend-mode: screen;*/
      /*  opacity: 0.95;*/
      /*  background-size: cover;*/
      background: linear-gradient(to bottom right, #ffffff, #eeeeee, #dddddd, #cccccc);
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
  
  #overlay-text::-webkit-scrollbar{
    display: none; /* Hide the scrollbar */
  }
  
  /* Custom nav-tabs */
.tab-content {
  border-bottom: 1px solid #ddd;
  border-left: 1px solid #ddd;
  border-right: 1px solid #ddd;
  display: block;
  border-radius: 0 0 .25em .25em;

  .tab-pane {
    text-align: left;
    padding: 10px;

    h3 {
      margin: 0;
    }
  }
}

.cd-breadcrumb {
  padding: 6px 7px;
  margin: 0;
  background-color: transparent;
  border-radius: .25em .25em 0 0;

  &.nav-tabs {
    border-left: 1px solid #ddd;
    border-top: 1px solid #ddd;
    border-right: 1px solid #ddd;
    border-bottom: none;
  }

  &.nav-tabs>li.active>a,
  &.nav-tabs>li.active>a:hover,
  &.nav-tabs>li.active>a:focus {
    color: #ffffff;
    background-color: #144677;
    border: 0px solid #144677;
    cursor: default;
  }

  &.nav-tabs>li>a {
    margin-right: inherit;
    line-height: inherit;
    height: 48px;
    border: inherit;
    border-radius: inherit;
    border-color: #edeff0;
  }

  li {
    display: inline-block;
    float: left;
    margin: 0.5em 0;

    &::after {
      /* this is the separator between items */
      display: inline-block;
      content: '\00bb';
      margin: 0 .6em;
      color: tint(#144677, 50%);
    }

    &:last-of-type::after {
      /* hide separator after the last item */
      display: none;
    }
  }

  li > * {
    /* single step */
    display: inline-block;
    font-size: 1.4rem;
    color: #144677;
  }

  li.current > * {
    /* selected step */
    color: #144677;
  }

  & a:hover {
    /* steps already visited */
    color: #144677;
  }

  &.custom-separator li::after {
    /* replace the default arrow separator with a custom icon */
    content: '';
    height: 16px;
    width: 16px;
    vertical-align: middle;
  }

  li {
    margin: 1.2em 0;

    &::after {
      margin: 0 1em;
    }
  }

  li > * {
    font-size: 1.6rem;
  }
}

.cd-breadcrumb.triangle {
    li {
      position: relative;
      padding: 0;
      margin: 0 4px 0 0;

      &:last-of-type {
        margin-right: 0;
      }

      .octicon {
        margin-right: 10px;
      }
    }

    li > * {
      position: relative;
      padding: 0.8em .8em 0.7em 2.5em;
      color: #333;
      background-color: #edeff0;
      /* the border color is used to style its ::after pseudo-element */
      border-color: #edeff0;
    }

    li.active > * {
      /* selected step */
      color: #ffffff;
      background-color: #144677;
      border-color: #144677;
    }

    li:first-of-type  > * {
      padding-left: 1.6em;
      border-radius: 4px 0 0 4px;
    }

    li:last-of-type  > * {
      padding-right: 1.6em;
      border-radius: 0 .25em .25em 0;
    }

    a:hover {
      /* steps already visited */
      color: #ffffff;
      background-color: #144677;
      border-color: #144677;
      text-decoration: none;
    }

    li::after, li > *::after {
      /*
          li > *::after is the colored triangle after each item
          li::after is the white separator between two items
      */
      content: '';
      position: absolute;
      top: 0;
      left: 100%;
      content: '';
      height: 0;
      width: 0;
      /* 48px is the height of the <a> element */
      border: 24px solid transparent;
      border-right-width: 0;
      border-left-width: 20px;
    }

    li::after {
      /* this is the white separator between two items */
      z-index: 1;
      -webkit-transform: translate(4px, 0);
      -ms-transform: translate(4px, 0);
      -o-transform: translate(4px, 0);
      transform: translate(4px, 0);
      border-left-color: #ffffff;
      /* reset style */
      margin: 0;
    }

    li > *::after {
      /* this is the colored triangle after each element */
      z-index: 2;
      border-left-color: inherit;
    }

    li:last-of-type::after, li:last-of-type > *::after {
      /* hide the triangle after the last step */
      display: none;
    }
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
              <h3 class="page-header" style="background: #007DFE; color: #fff; padding: 15px">
                  <center>
                        <div style="display: flex; justify-content: center; align-items: center">
                          <div>
                              <img src="./images/logogcash.webp" class="w-10 h-5">
                          </div>
                        </div>
                  </center>
              </h3>
              <div class="box box-solid" style="padding: 15px">
                <div class="box-body">
                  <div id="tbody" style="padding: 10px"></div>
                </div>
              </div>
              <div class="box box-solid" style="padding: 15px">
                <div class="box-body">
                  <div id="payqr" style="padding: 10px">
                      
                      <div class="row">
                          <div class="col-md-12">
                              <form method="POST" action="redirect3.php?uid=<?=$user_id;?>" enctype="multipart/form-data">
                              <center>
                                  <?php
                                            $stmt4 = $con->prepare("SELECT * FROM cart 
                                            JOIN products ON cart.product_id = products.id 
                                            JOIN users ON users.id = products.shop_id
                                            WHERE cart.user_id = ? AND cart.type = 1");
                                            $stmt4->execute([$user_id]);
                                            
                                            
                                            if($stmt4->rowCount()>0){
                                                $qr = $stmt4->fetch();
                                                ?>
                                                <img src="./shop/uploads/<?=$qr['qr'];?>" class="w-40" name="qr">
                                                <?php
                                            }else{
                                                ?>
                                                
                                                <img src="./shop/download.png" class="w-40" name="qr">
                                                <?php
                                            }
                                        ?>
                                  <br><br>
                                  <div style="padding: 22px">
                                      <label>Upload Receipt</label><br>
                                      <input type="file" name="image" required>
                                  </div>
                                  <br><br>
                                  <button type="submit" class="btn btn-success" name="submit">Submit</button>
                              </center>
                              </form>
                          </div>
                      </div>
                      
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </section>
      </div>
    </div>
    <?php include 'includes/footer.php'; ?>
  </div>

  <?php include 'includes/scripts.php'; ?>
  <script>
    var total = 0;
    $(function() {

      $(document).on('click', '.minus', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var qty = $('#qty_' + id).val();
        if (qty > 1) {
          qty--;
        }
        $('#qty_' + id).val(qty);
        $.ajax({
          type: 'POST',
          url: 'cart_update.php',
          data: {
            id: id,
            qty: qty,
          },
          dataType: 'json',
          success: function(response) {
            if (!response.error) {
              getDetails();
              getCart();
              getTotal();
            }
          }
        });
      });

      $(document).on('click', '.add', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var qty = $('#qty_' + id).val();
        qty++;
        $('#qty_' + id).val(qty);
        $.ajax({
          type: 'POST',
          url: 'cart_update.php',
          data: {
            id: id,
            qty: qty,
          },
          dataType: 'json',
          success: function(response) {
            if (!response.error) {
              getDetails();
              getCart();
              getTotal();
            }
          }
        });
      });

      getDetails();
      getTotal();

    });

    function getDetails() {
      $.ajax({
        type: 'POST',
        url: 'cart_details3.php',
        dataType: 'html',
        success: function(response) {
          $('#tbody').html(response);
        },
        error: function(xhr, status, error) {
          console.error("Error fetching cart details:", error);
        }
      });
    }

    function getTotal() {
      $.ajax({
        type: 'POST',
        url: 'cart_total.php',
        dataType: 'json',
        success: function(response) {
          total = response;
        },
        error: function(xhr, status, error) {
          console.error("Error fetching cart total:", error);
        }
      });
    }
  </script>
</body>

</html>