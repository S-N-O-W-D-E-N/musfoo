<?php 
session_start();
error_reporting(0);
include './includes/connect.php'; // Database connection
$con = $lib->openConnection();

$uid = $_GET['uid'];
$stmt_users = $con->prepare("SELECT * FROM users WHERE id = ?");
$stmt_users->execute([$uid]);
$stmt_user = $stmt_users->fetch();

$stmt_verify = $con->prepare("UPDATE users SET status = ? WHERE id = ?");

if($stmt_verify->execute([1, $uid])){
    
    if ($stmt_user['type'] == 3) {
        $_SESSION['admin'] = $uid;
    } elseif ($stmt_user['type'] == 2) {
        $_SESSION['shop'] = $uid;
    } elseif ($stmt_user['type'] == 1) {
        $_SESSION['rider'] = $uid;
    } 
    else {
        $_SESSION['user'] = $uid;
    }
    
    $stmt_otp_check = $con->prepare("UPDATE tbl_otp SET stat = ? WHERE id = ?");
    $stmt_otp_check->execute([1, $uid]);
    
    echo "<script>window.location.href='./index.php';</script>";
}else{
    
    echo "<script>window.alert('Something went wrong! please try again later.')</script>";
    echo "<script>history.back();</script>";
}


?>