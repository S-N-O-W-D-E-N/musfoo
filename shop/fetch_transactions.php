<?php
include 'includes/session.php';
include 'includes/format.php';

// Validate input dates
if (!isset($_POST['start_date']) || !isset($_POST['end_date'])) {
    die("Start date and end date are required.");
}

$startDate = $_POST['start_date'];
$endDate = $_POST['end_date'];

// Validate date format (assuming YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
    die("Invalid date format. Please use YYYY-MM-DD.");
}

// Prepare the SQL query with placeholders
$query = "SELECT t.id, t.transaction_id, 
                 CONCAT(u.firstname, ' ', u.lastname) AS owner_name, 
                 s.price,
                 s.service_name 
          FROM transactions t
          LEFT JOIN services s ON t.service_id = s.service_id
          LEFT JOIN users u ON t.owner_id = u.id
          WHERE t.date_created BETWEEN ? AND ? 
          ORDER BY t.id DESC";

// Prepare and execute the statement
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

$output = '';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Sanitize output to prevent XSS
        $transactionId = htmlspecialchars($row['transaction_id']);
        $serviceName = htmlspecialchars($row['service_name']);
        $price = number_format($row['price'], 2);

        $output .= "
          <tr>
            <td>{$transactionId}</td>
            <td>{$serviceName}</td>
            <td>&#8369; {$price}</td>
          </tr>
        ";
    }
} else {
    $output .= "<tr><td colspan='3'>No records found.</td></tr>";
}

echo $output;

// Close the statement and connection
$stmt->close();
$conn->close();
?>