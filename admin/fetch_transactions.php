<?php
include 'includes/session.php';
include 'includes/format.php';

$startDate = $_POST['start_date'];
$endDate = $_POST['end_date'];

$query = "SELECT t.id, t.transaction_id, 
                 CONCAT(u.firstname, ' ', u.lastname) AS owner_name, 
                 s.price,
                 s.service_name 
          FROM transactions t
          LEFT JOIN services s ON t.service_id = s.service_id
          LEFT JOIN users u ON t.owner_id = u.id
          WHERE t.date_created BETWEEN '$startDate' AND '$endDate' 
          ORDER BY t.id DESC"; // Ensure this matches your table structure

$result = mysqli_query($conn, $query);
$output = '';

if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
    $output .= "
      <tr>
        <td>" . $row['transaction_id'] . "</td>
        <td>" . $row['service_name'] . "</td>
        <td>&#8369; " . number_format($row['price'], 2) . "</td>
      </tr>
    ";
  }
} else {
  $output .= "<tr><td colspan='4'>No records found.</td></tr>";
}

echo $output;
?>
