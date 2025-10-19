<?php
include 'includes/session.php';
$user_id = $_GET['uid'];

$prod_items = [];
if (isset($_SESSION['checkout_session_id'])) {
    
    $payid = $_SESSION['checkout_session_id'];
    $date = date('Y-m-d');

    // Fetch the checkout session data using cURL
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.paymongo.com/v1/checkout_sessions/$payid",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "accept: application/json",
            "authorization: Basic c2tfdGVzdF9VTVVNaGM2TERoNVo1NXo0UDhyUXNHVWk6"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        echo "cURL Error: " . $err;
        exit;
    }

    $checkout_session = json_decode($response, true);

    // Check if the response contains the expected structure
    if (isset($checkout_session['data'])) {
        $payments = $checkout_session['data']['attributes']['payments'] ?? [];
        $line_items = $checkout_session['data']['attributes']['line_items'] ?? [];
        
        print_r($line_items);

        // Check if payments array is not empty
        $payment_id = null;
        $payment_status = null; // Initialize payment_status
        if (!empty($payments)) {
            foreach ($payments as $payment) {
                $payment_id = $payment['id'];
                $payment_status = $payment['status'] ?? null; // Use null coalescing
            }
        }

        // Log payment information for debugging
        if ($payment_status === null) {
            echo "No payment status available.<br>";
        }

        // Retrieve latitude and longitude from the session
        $latitude = $_SESSION['latitude'] ?? null;
        $longitude = $_SESSION['longitude'] ?? null;

        // Insert into sales table
        try {
            $stmt = $conn->prepare("INSERT INTO sales (user_id, pay_id, sales_date) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $payment_id, $date);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $salesid = $conn->insert_id;

                // Insert line items into details table
                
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
                $sql = "DELETE FROM cart WHERE user_id = ? AND type = 0";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();

                $_SESSION['success'] = 'Transaction successful. Thank you.';
            } else {
                $_SESSION['error'] = 'Transaction failed. Please try again.';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
    } else {
        $_SESSION['error'] = 'Invalid checkout session data.';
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
