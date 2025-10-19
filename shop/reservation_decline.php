<?php
session_start();
include("../includes/connect.php");
$con = $lib->openConnection();

$rid = $_GET['id'];
$stmt = $con->prepare("UPDATE tblbooking SET status = ? WHERE id = ?");
$stmt->execute([2, $rid]);

echo "<script>
window.alert('The reservation is now declined.');
window.location.href='reservation_declined.php';
</script>";



?>