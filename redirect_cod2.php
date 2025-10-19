<?php
include 'includes/session.php';
$user_id = $user['id'];
$line_items = [];
$prod_items = [];
$total = 0;
$paymeth = 1;

// Check if latitude and longitude are set
if (isset($_POST['latitude']) && isset($_POST['longitude'])) {
// Store the delivery location in session
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];

//     // Continue with the GCash payment process...
} else {
//     // Handle the error if latitude or longitude is not set
echo "Delivery location not set.";
exit;
}

function generateOrderID($prefix = "ORD") {
    // Get current date/time
    $datePart = date("YmdHis"); // YYYYMMDDHHMMSS

    // Generate a 4-digit random number
    $randomPart = mt_rand(1000, 9999);

    // Combine all parts
    return $prefix . '-' . $datePart . '-' . $randomPart;
}

$payid = generateOrderID();
$date = date('Y-m-d');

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
        $total += $row['price'] * $row['cart_quantity'] * 100;
    }
    // Set billing info from session user
    $billing_name = $user['firstname'] . ' ' . $user['lastname'];
    $billing_email = $user['email'];
    $billing_phone = $user['contact'];
    
    $stmt = $conn->prepare("INSERT INTO sales (user_id, pay_id, paymeth, sales_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $user_id, $payid, $paymeth, $date);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $salesid = $conn->insert_id;

        // Insert line items into details table
        
        $_SESSION['line_items'] =  $line_items;
        foreach ($line_items as $item) {
            $product_id = getProductIdByName($item['name'], $conn);
            if ($product_id !== null) {
                $quantity = $item['quantity'];
                $stmt = $conn->prepare("INSERT INTO details (sales_id, product_id, quantity, latitude, longitude) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iiiss", $salesid, $product_id, $quantity, $latitude, $longitude);
                $stmt->execute();
                $prod_items[] = $product_id;
            } else {
                echo "Product ID is null for " . $item['name'] . "<br>";
            }
        }

        // Clear the cart for the user after successful transaction
        $sql = "DELETE FROM cart WHERE user_id = ? AND type = 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        $_SESSION['success'] = 'Transaction successful. Thank you.';
    } else {
        $_SESSION['error'] = 'Transaction failed. Please try again.';
    }
}


 
$_SESSION['prod_items'] = $prod_items;
header('location: ratings.php');

function getProductIdByName($name, $conn) {
    $stmt = $conn->prepare("SELECT id FROM products WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0 ? $result->fetch_assoc()['id'] : null;
}
?>
