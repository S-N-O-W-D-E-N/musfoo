<?php
include 'includes/session.php';

if (isset($_POST['sales_id']) && isset($_POST['status'])) {
    $sales_id = intval($_POST['sales_id']);
    $status = intval($_POST['status']);

    $sql = "UPDATE details SET status = '$status' WHERE sales_id = '$sales_id'";
    if (mysqli_query($conn, $sql)) {
        echo 'success';
        // Redirect to view_deliver.php after successful update
    } else {
        echo 'error';
    }
} else {
    echo 'invalid';
}
?>
