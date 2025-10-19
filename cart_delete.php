<?php
session_start();
include ('includes/connect.php');
$con=$lib->openConnection();
// Check if 'id' is set in POST data
if (isset($_POST['id'])) {
    
    if (isset($_SESSION['user'])) {
        $stmt_delete = $con->prepare("DELETE FROM cart WHERE id = ?");
        $stmt_delete->execute([$_POST['id']]);

    } else {
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $key => $row) {
                if ($row['productid'] == $id) {
                    unset($_SESSION['cart'][$key]);
                }
            }
        }
    }
}

