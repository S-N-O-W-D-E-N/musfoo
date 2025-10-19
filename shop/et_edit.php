<?php
include ('includes/session.php');

// Check if the user ID is provided and the form is submitted
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $sql = "UPDATE event_types SET name = '$name' WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: event_types.php");
        exit(); // Make sure to exit after redirecting
    } else {
        // Handle error if query execution fails
        // Redirect or show an error message
    }

} else {
    // Handle error if user ID is not provided or form is not submitted
    // Redirect or show an error message
}