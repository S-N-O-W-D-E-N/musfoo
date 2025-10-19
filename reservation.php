<?php 
session_start();
include("./includes/connect.php");
$con = $lib->openConnection();

if(isset($_POST['reserve_now'])){
    $rid = $_POST['rid'];
    $user_id = $_POST['user_id'];
    $shop_id = $_POST['shop_id'];
    $booking_date = $_POST['dateofevent'];
    $booking_type = $_POST['typeofevent'];
    $booking_guest = $_POST['guestnum'];
    $email = $_POST['email'];
    $mobilenum = $_POST['mobilenum'];
    
    $stmt_check = $con->prepare("SELECT * FROM tblbooking WHERE user_id = ? AND booking_date = ? AND status = ? AND type = ?");
    $stmt_check->execute([$user_id, $booking_date, 0, 1]);
    
    if($stmt_check->rowCount()==0){
        $stmt_in = $con->prepare("INSERT INTO tblbooking (`user_id`,`shop_id`,`booking_date`,`booking_type`,`booking_guest`,`email`,`mobilenum`, `type`, `rid`) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt_in->execute([$user_id,$shop_id,$booking_date,$booking_type,$booking_guest,$email,$mobilenum,1,$rid]);
        echo "<script>window.alert('Your booking request has been received and is currently pending. Please note that it requires administrative approval before confirmation. You will be notified once the approval process is complete. Thank You!');</script>";
        echo "<script>window.location.href='shop_product.php?user_id=$shop_id';</script>";
    }else{
        echo "<script>window.alert('You already have a booking on this date. Please select a different date to proceed.');</script>";
        echo "<script>window.location.href='shop_product.php?user_id=$shop_id';</script>";
    }
    
    
}


?>