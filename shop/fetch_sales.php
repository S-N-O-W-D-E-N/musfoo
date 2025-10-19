<?php
include 'includes/session.php';
include 'includes/format.php';
$uid = $user['id'];

if (isset($_POST['start_date']) && isset($_POST['end_date'])) {
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];

    // Query sales with details for total amount calculation
    $salesQuery = "SELECT s.id, s.pay_id, s.sales_date, u.firstname AS customer_firstname, u.lastname AS customer_lastname,
                          GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names,
                          SUM(d.quantity * p.price) AS total_amount
                   FROM sales s
                   LEFT JOIN users u ON u.id = s.user_id 
                   LEFT JOIN details d ON d.sales_id = s.id
                   LEFT JOIN products p ON p.id = d.product_id
                   WHERE p.shop_id = '$uid' AND s.sales_date BETWEEN '$startDate' AND '$endDate' 
                   GROUP BY s.id, u.firstname, u.lastname
                   ORDER BY s.sales_date DESC";
    $salesResult = $conn->query($salesQuery);

    // Prepare output
    $output = '';

    // Fetch sales data and display
    if ($salesResult->num_rows > 0) {
        while ($sale = $salesResult->fetch_assoc()) {
            $date = date('M d, Y', strtotime($sale['sales_date']));
            $buyerName = $sale['customer_firstname'] . ' ' . $sale['customer_lastname'];
            $transactionId = $sale['pay_id'];
            $productNames = $sale['product_names'] ?: 'N/A'; // List of product names
            $amount = '&#8369; ' . number_format($sale['total_amount'], 2); // Total amount from details

            $output .= "
                <tr>
                  <td>$date</td>
                  <td>$buyerName</td>
                  <td>$transactionId</td>
                  <td>$productNames</td>
                  <td>$amount</td>
                  <td>
                    <button type='button' class='btn btn-info btn-sm btn-flat transact' data-id='" . $sale['id'] . "'>
                      <i class='fa fa-search'></i> View
                    </button>
                  </td>
                </tr>
            ";
        }
    } else {
        $output = "<tr><td colspan='6'>No sales data available for the selected date range.</td></tr>";
    }

    echo $output;

    $conn->close();
} else {
    echo "No data available.";
}
?>
