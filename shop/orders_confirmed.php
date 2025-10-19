<?php
session_start();
include("../includes/connect.php");
$con = $lib->openConnection();

$salesid = $_GET['id'];
$stmt = $con->prepare("UPDATE details SET status = ? WHERE sales_id = ?");
$stmt->execute([2, $salesid]);

echo "<script>
window.alert('The order is prepared and ready to be shipped.');
window.location.href='orders_toship.php';
</script>";



?>