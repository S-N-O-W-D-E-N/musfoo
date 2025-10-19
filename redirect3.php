<?php
include 'includes/session.php';
$user_id = $_GET['uid'];

$prod_items = [];
if (isset($_SESSION['checkout_session'])) {
    
    $line_items = $_SESSION['checkout_session'];
    $pay_id = '111';
    $date = date('Y-m-d');
    
    // Folder where images will be stored
    $targetDir = "images/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    
    
    // print_r($line_items);

    // Retrieve latitude and longitude from the session
    $latitude = $_SESSION['latitude'] ?? null;
    $longitude = $_SESSION['longitude'] ?? null;

    // Insert into sales table 
    try {
        $stmt = $conn->prepare("INSERT INTO sales (user_id, pay_id, sales_date, receipt) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $pay_id, $date, $targetFile);
        $stmt->execute();
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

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
