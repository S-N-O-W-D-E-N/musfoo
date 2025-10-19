<?php
include 'includes/session.php';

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
    $cart_query = "SELECT *, cart.quantity AS cart_quantity FROM cart LEFT JOIN products ON products.id=cart.product_id WHERE cart.user_id='$user_id' AND cart.type = 0";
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
    }
} else {
    // User is not logged in, fetch cart details from the session
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $row) {
            $product_id = $row['productid'];
            $product_query = "SELECT * FROM products WHERE id='$product_id'";
            $product_result = $conn->query($product_query);
            if ($product_result->num_rows > 0) {
                $product = $product_result->fetch_assoc();
                $line_item = [
                    'currency' => 'PHP',
                    'amount' => intval($product['price'] * 100),
                    'name' => $product['name'],
                    'quantity' => $row['quantity']
                ];
                $line_items[] = $line_item;
                $total += $product['price'] * $row['quantity'] * 100;
            }
        }
    }
}

// Add the shipping fee (fixed PHP 50)
$shipping_fee = 5000; // 50 PHP, converted to cents
$line_items[] = [
    'currency' => 'PHP',
    'amount' => $shipping_fee,
    'name' => 'Delivery Fee',
    'quantity' => 1
];


// Adjust total to include the shipping fee
$total += $shipping_fee;


// Create cURL request
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paymongo.com/v1/checkout_sessions",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => json_encode([  
        'data' => [
            'attributes' => [
                'cancel_url' => 'https://musfoo.com/cart_view.php',
                'billing' => [
                    'name' => $billing_name,
                    'email' => $billing_email,
                    'phone' => $billing_phone
                ],
                'description' => 'Checkout for purchase',
                'line_items' => $line_items,
                'payment_method_types' => ['gcash'],
                'reference_number' => '123123', // Replace with a unique reference number if needed
                'send_email_receipt' => false,
                'show_description' => true,
                'show_line_items' => true,
                'success_url' => 'https://musfoo.com/redirect.php?uid='.$user_id,
                'statement_descriptor' => 'Your Business Name' // Replace with your business name
            ]
        ]
    ]),
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "accept: application/json",
        "authorization: Basic c2tfdGVzdF9VTVVNaGM2TERoNVo1NXo0UDhyUXNHVWk6"// Replace with your actual API key
    ],
]);

// Execute cURL request
$response = curl_exec($curl);
$err = curl_error($curl);

// Close cURL session
curl_close($curl);

// Check for cURL errors
if ($err) {
    echo "cURL Error #:" . $err;
} else {
    // Decode cURL response
    $decoded = json_decode($response, true);
    if (isset($decoded['data']['attributes']['checkout_url'])) {
        // Redirect to the checkout URL
        $checkout_url = $decoded['data']['attributes']['checkout_url'];
        $checkout_session_id = $decoded['data']['id'];
        $_SESSION['checkout_session_id'] = $checkout_session_id;
        echo "<script>window.location.href='$checkout_url'</script>";
    } else {
        echo "Error creating checkout session. Please try again.";
        var_dump($decoded); // Debugging output to see the error response
    }
}
?>
