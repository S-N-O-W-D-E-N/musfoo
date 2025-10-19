<?php
include 'includes/session.php';
include 'includes/header.php';

// Get sales_id from URL
$sales_id = isset($_GET['sales_id']) ? intval($_GET['sales_id']) : 0;

// Fetch sales details based on sales_id
$sql = "SELECT 
            d.product_id, 
            d.quantity, 
            d.latitude AS delivery_latitude, 
            d.longitude AS delivery_longitude, 
            d.status,
            s.user_id, 
            CONCAT(c.firstname, ' ', c.lastname) AS customer_name,
            p.name AS product_name
        FROM details d
        JOIN sales s ON d.sales_id = s.id
        JOIN users c ON s.user_id = c.id
        JOIN products p ON d.product_id = p.id
        WHERE d.sales_id = '$sales_id'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row) {
    $delivery_latitude = htmlspecialchars($row['delivery_latitude']);
    $delivery_longitude = htmlspecialchars($row['delivery_longitude']);
    $status = $row['status'];
} else {
    echo "<p>No records found for this sales ID.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Leaflet CSS and other headers -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
</head>
<body>
  <div id="map" style="height: 400px; width: 100%;"></div>
  <!-- Button to update status -->
  <?php if($status == 1): ?>
  <center><button id="updateStatusDel" class="btn btn-success" onclick="updateStatusDel()">Mark as Delivered</button></center>
  <?php endif; ?>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery for AJAX -->

  <script>
    let routingControl; // Variable to hold the routing control
    let map; // Variable to hold the map instance
    let userMarker; // Marker for user's current location
    const deliveryLocation = [<?php echo $delivery_latitude; ?>, <?php echo $delivery_longitude; ?>];

    document.addEventListener("DOMContentLoaded", function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(initMap, showError);
            setInterval(updateLocation, 5000); // Update location every 5 seconds
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    });

    function initMap(position) {
        const userLocation = [position.coords.latitude, position.coords.longitude];
        map = L.map('map').setView(userLocation, 13);

        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        // Add user's current location marker
        userMarker = L.marker(userLocation).addTo(map)
            .bindPopup("You are here")
            .openPopup();

        // Fit bounds for user location
        map.fitBounds([userLocation]);

        // Start routing to the delivery location
        routeToDelivery(userLocation);
    }

    function routeToDelivery(userLocation) {
        // Clear existing routing control if it exists
        if (routingControl) {
            routingControl.remove();
        }

        // Route from current location to delivery location
        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(userLocation),
                L.latLng(deliveryLocation)
            ],
            routeWhileDragging: true
        }).addTo(map);
    }

    function updateLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                const newUserLocation = [position.coords.latitude, position.coords.longitude];
                // Update user's current location marker
                userMarker.setLatLng(newUserLocation);
                // Re-route to the delivery location
                routeToDelivery(newUserLocation);
                // Optionally, you can fit the map to show the new location
                map.setView(newUserLocation);
            }, showError);
        }
    }

    // AJAX function to update the status in the database
    // AJAX function to update the status in the database
    function updateStatusDel() {
    $.ajax({
        url: 'update_status_del.php', // Endpoint for updating status
        method: 'POST',
        data: { sales_id: <?php echo $sales_id; ?>, status: 1 },
        success: function(response) {
            if (response === 'success') {
                // Redirect to view_deliver.php with sales_id after successful status update
                window.location.href = "home.php";
            } else {
                alert("Failed to update status.");
            }
        },
        error: function() {
            alert("Error updating status.");
        }
    });
}


    function showError(error) {
        switch(error.code) {
            case error.PERMISSION_DENIED:
                alert("User denied the request for Geolocation.");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Location information is unavailable.");
                break;
            case error.TIMEOUT:
                alert("The request to get user location timed out.");
                break;
            case error.UNKNOWN_ERROR:
                alert("An unknown error occurred.");
                break;
        }
    }
  </script>
</body>
</html>
