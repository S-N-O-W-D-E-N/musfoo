<?php
include 'includes/session.php';
include 'includes/connect.php';
$con = $lib->openConnection();

$id = $_POST['id'];
$quantity = $_POST['quantity'];

$stmt_del = $con->prepare("DELETE FROM cart WHERE user_id = ? AND type = ?");
$stmt_del->execute([$user['id'], 1]);

$stmt_check = $con->prepare("SELECT * FROM cart WHERE user_id = ? AND type = ? AND product_id = ?");
$stmt_check->execute([$user['id'], 1, $id]);

if($stmt_check->rowCount()>0){
    $row = $stmt_check->fetch();
    $qty = $row['quantity'];
    $new_qty = $qty+$quantity;
    
    $stmt_buynow = $con->prepare("UPDATE cart SET `quantity` = ? WHERE `user_id` = ? AND `product_id` = ? AND `type` = ?");
    $stmt_buynow->execute([$new_qty, $user['id'], $id, 1]);
    
}else{
    
    $stmt_buynow = $con->prepare("INSERT INTO cart (`user_id`,`product_id`,`quantity`,`type`) VALUES (?,?,?,?)");
    $stmt_buynow->execute([$user['id'], $id, $quantity, 1]);
    
}

?>
