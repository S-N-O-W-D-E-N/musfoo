<?php
include("includes/session.php");

// Start output buffering
ob_start();

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data and sanitize input
    $productName = trim($_POST['name']);
    $description = $_POST['description'];
    $categ = $_POST['category'];
    $productPrice = (int)$_POST['price']; // Cast to integer
    $productStatus = (int)$_POST['status']; // Cast to integer

    // Validate input
    if (empty($productName)) {
        echo "<script>alert('Product name is required.'); window.location.href='product.php';</script>";
        exit();
    }

    if ($productPrice < 1) {
        echo "<script>alert('Product price must be 1 or above.'); window.location.href='product.php';</script>";
        exit();
    }

    // Handle file upload
    $uploadDir = '../images/';
    $originalFileName = basename($_FILES['product_image']['name']);
    $imageFileType = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));

    // Validate image file type
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowedTypes)) {
        echo "<script>alert('Invalid image format. Only JPG, JPEG, PNG, and GIF are allowed.'); window.location.href='product.php';</script>";
        exit();
    }

    // Generate a unique filename using timestamp and random string
    $uniqueFileName = time() . '_' . uniqid() . '.' . $imageFileType;
    $uploadFile = $uploadDir . $uniqueFileName;

    // Move the uploaded file to the target directory
    if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadFile)) {
        echo "<script>alert('Error uploading the file.'); window.location.href='product.php';</script>";
        exit();
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO products (shop_id, name, description, price, status, photo, categ_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo "<script>alert('Prepare failed: (" . $conn->errno . ") " . $conn->error . "'); window.location.href='product.php';</script>";
        exit();
    }
    $stmt->bind_param("ississi", $userId, $productName, $description, $productPrice, $productStatus, $uniqueFileName, $categ);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!'); window.location.href='product.php';</script>";
    } else {
        echo "<script>alert('Error adding product: " . $stmt->error . "'); window.location.href='product.php';</script>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();

    // Flush the output buffer
    ob_end_flush();
    exit();
} else {
    // If the form was not submitted properly, redirect to the main page
    echo "<script>window.location.href='product.php';</script>";
    exit();
}

?>
