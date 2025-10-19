<?php
session_start();
include("../includes/connect.php");
$con = $lib->openConnection();

$salesid = $_GET['id'];
$stmt = $con->prepare("UPDATE details SET status = ? WHERE sales_id = ?");
$stmt->execute([10, $salesid]);

echo "<script>
window.alert('The order is now rejected.');
window.location.href='orders_declined2.php';
</script>";



?>