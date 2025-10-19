<?php
include('includes/connect.php');
include('includes/header.php');
include('includes/session.php');

$con = $lib->openConnection();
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
              <h3 class="page-header" style="background: #033047; color: yellow; padding: 15px">
                  <center>
                      Order Summary<br>
                      <small style="font-size: 12px"><i class="fa fa-shield"></i> Your data is safe with us</small>
                  </center>
              </h3>
              <div class="box box-solid" style="padding: 15px">
                <div class="box-body">
                  <div id="tbody" style="padding: 10px"></div>
                </div>
              </div>

              <!-- Delivery Location Confirmation -->
              <div id="delivery-location" class="alert" style="background: lightblue; display: none;">
                <h4>Confirm Your Delivery Address</h4>
                <div id="location-info">Click on the map to set your delivery location.</div>
                <br>
                
                <button id="confirm-address" class="btn btn-success" style="color: white; border-radius: 20px; padding: 5px 15px; font-size: 14px;">
                  Confirm Delivery Address
                </button>
              </div>

              <!-- GCash Payment Button (initially hidden) -->
              <div id="gcash-payment" class="alert" style="background: lightblue; display: none;">
                <?php
                if (isset($_SESSION['user'])) {
                  echo "<form action='checkoutpage3.php' method='post' id='paymentForm'>
                    <input type='hidden' name='latitude' id='latitude' value=''>
                    <input type='hidden' name='longitude' id='longitude' value=''>
                    <center>
                    <button type='submit' class='btn' style='background-color: #007bff; color: white; padding: 5px 15px; font-size: 14px;'>
                      Pay with GCash
                    </button>
                    </center>
                  </form><br>";
                  
                  echo "<form action='./redirect_cod.php' method='post' id='paymentForm'>
                    <input type='hidden' name='latitude' id='latitude2' value=''>
                    <input type='hidden' name='longitude' id='longitude2' value=''>
                
                    <center>
                    <button type='submit' class='btn' style='background-color: orange; color: white; padding: 5px 15px; font-size: 14px;'>
                      Cash On Delivery
                    </button>
                    </center>
                  </form>";
                } else {
                  echo "<h4>You need to <a href='login.php'>Login</a> to checkout.</h4>";
                }
                ?>
              </div>
              
              <?php 
              $stmt_check = $con->prepare("SELECT * FROM cart WHERE user_id = ? AND type = 0");
              $stmt_check->execute([$user['id']]);
              $result = $stmt_check->rowCount();
                
              if ($result > 0) {
              ?>
              <div id="map" style="height: 400px;"></div>
              <?php }else{ ?>
              <!--<div id="map" style="height: 400px;"></div>-->
              <?php } ?>
              
              <br><br>
              <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
              <script>
                let map, userMarker, deliveryMarker;

                function initMap() {
                  map = L.map('map').setView([7.7878611, 122.5962778], 13);
                  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                  }).addTo(map);
                  getLocation();

                  map.on('click', function(e) {
                    const deliveryLocation = e.latlng;
                    setDeliveryLocation(deliveryLocation);
                  });
                }

                function getLocation() {
                  if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(showPosition, showError);
                  } else {
                    alert("Geolocation is not supported by this browser.");
                  }
                }

                function showPosition(position) {
                  const userLocation = [position.coords.latitude, position.coords.longitude];
                  if (userMarker) {
                    userMarker.setLatLng(userLocation);
                  } else {
                    userMarker = L.marker(userLocation).addTo(map)
                      .bindPopup("Your Location")
                      .openPopup();
                  }
                  map.setView(userLocation, 13);
                }

                function showError(error) {
                  alert("Error getting location. Please enable location services.");
                }

                function setDeliveryLocation(location) {
                  if (deliveryMarker) {
                    deliveryMarker.setLatLng(location);
                  } else {
                    deliveryMarker = L.marker(location, {
                        draggable: true
                      }).addTo(map)
                      .bindPopup("Delivery Location")
                      .openPopup();
                  }
                  var lati = `${location.lat.toFixed(6)}`;
                  var long = `${location.lng.toFixed(6)}`;
                  
                  var url = 'https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + lati + '&lon=' + long + '&zoom=18&addressdetails=1';
            
                  var xhr = new XMLHttpRequest();
                  xhr.open('GET', url, true);
                  xhr.setRequestHeader('User-Agent', 'leaflet-example');
            
                  xhr.onload = function() {
                    if (xhr.status === 200) {
                      var response = JSON.parse(xhr.responseText);
                      var displayName = response.display_name || "Address not found";
            
                      document.getElementById('location-info').innerHTML = displayName;
                      document.getElementById('delivery-location').style.display = 'block';
                    }
                  };
            
                  xhr.send();
                }

                document.getElementById('confirm-address').onclick = function() {
                  if (deliveryMarker) {
                    const lat = deliveryMarker.getLatLng().lat;
                    const lng = deliveryMarker.getLatLng().lng;

                    console.log("Confirmed Delivery Location:", lat, lng);

                    // Set the latitude and longitude in the hidden fields
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;
                    document.getElementById('latitude2').value = lat;
                    document.getElementById('longitude2').value = lng;

                    // Show the GCash payment button after confirming the address
                    document.getElementById('gcash-payment').style.display = 'block';
                  } else {
                    alert("Please select a delivery location on the map.");
                  }
                }


                // Load the map on page load
                window.onload = initMap;
              </script>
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
        url: 'cart_details2.php',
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