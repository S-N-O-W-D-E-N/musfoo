<?php
include 'includes/session.php';

if (isset($_POST['sales_id']) && isset($_POST['status'])) {
    $sales_id = intval($_POST['sales_id']);
    $status = intval($_POST['status']);

    // Prepare the SQL statement to prevent SQL injection
    $sql = "UPDATE details SET status = ? WHERE sales_id = ?";

    // Use prepared statements for better security
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, 'ii', $status, $sales_id);
        
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            // Check if any rows were affected
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                echo 'success'; // Respond with success
            } else {
                echo 'no_change'; // No change made
            }
        } else {
            echo 'error'; // Execution error
        }
        mysqli_stmt_close($stmt); // Close the statement
    } else {
        echo 'prepare_error'; // Preparation error
    }
} else {
    echo 'invalid'; // Invalid request
}
?>
