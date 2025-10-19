<?php
include ('includes/session.php');
$userid = $_SESSION['shop'];
// Check if the user ID is provided and the form is submitted
if (isset($_POST['add'])) {
    $name = $_POST['name'];

    $sql = "SELECT * FROM event_types WHERE name = '$name'";
    $result = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($result);

    if ($count > 0) {
        $_SESSION['error'] = 'Event type already exists';
    } else {
        $cat_slug = strtolower($name);
        $sql = "INSERT INTO event_types (name, shop_id) VALUES ('$name', '$userid')";
        $result = mysqli_query($conn, $sql);
        header("Location: event_types.php");
        exit();

    }
} else {
    // Handle error if user ID is not provided or form is not submitted
    // Redirect or show an error message
}