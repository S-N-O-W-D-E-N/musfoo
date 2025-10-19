<?php
// Include session file to access session variables and database connection
include 'includes/session.php';

// Check if the form is submitted
if (isset($_POST['edit'])) {
    // Get the product ID from the form
    $prod_id = $_POST['id'];

    // Get other form data
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    // Update the product in the database
    
    $stmt = $con->prepare("UPDATE products SET name = ?, price = ?, description = ?, categ_id = ? WHERE id = ?");
    
    // Execute the query
    if ($stmt->execute([$name,$price,$description,$category,$prod_id])) {
        // If the update is successful, redirect to a page or display a success message
        header("Location: product.php?success=Product updated successfully");
        exit();
    } else {
        // If there is an error, redirect to a page or display an error message
        header("Location: product.php?error=Error updating product: " . mysqli_error($conn));
        exit();
    }
} else {
    // If the form is not submitted, redirect to a page or display an error message
    header("Location: product.php?error=Form submission error");
    exit();
}