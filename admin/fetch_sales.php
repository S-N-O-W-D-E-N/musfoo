<?php
include 'includes/session.php';
include 'includes/format.php';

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
                   WHERE s.sales_date BETWEEN '$startDate' AND '$endDate' 
                   GROUP BY s.id, u.firstname, u.lastname
                   ORDER BY s.sales_date DESC";
    $salesResult = $conn->query($salesQuery);

    // Query transactions
    $transactionsQuery = "SELECT t.transaction_id, t.owner_id, t.pet_id, t.service_id, t.date_created, 
                          s.service_name, s.price, u.firstname AS owner_firstname, u.lastname AS owner_lastname 
                          FROM transactions t
                          LEFT JOIN services s ON s.service_id = t.service_id
                          LEFT JOIN users u ON u.id = t.owner_id
                          WHERE t.date_created BETWEEN '$startDate' AND '$endDate'
                          ORDER BY t.date_created DESC";
    $transactionsResult = $conn->query($transactionsQuery);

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
    }

    // Fetch transactions data and display
    if ($transactionsResult->num_rows > 0) {
        while ($transaction = $transactionsResult->fetch_assoc()) {
            $date = date('M d, Y', strtotime($transaction['date_created']));
            $buyerName = $transaction['owner_firstname'] . ' ' . $transaction['owner_lastname'];
            $transactionId = $transaction['transaction_id'];
            $serviceName = $transaction['service_name'];
            $amount = '&#8369; ' . number_format($transaction['price'], 2);

            $output .= "
                <tr>
                  <td>$date</td>
                  <td>$buyerName</td>
                  <td>$transactionId</td>
                  <td>$serviceName</td>
                  <td>$amount</td>
                  <td>
                    <button type='button' class='btn btn-info btn-sm btn-flat transact' data-id='" . $transaction['transaction_id'] . "'>
                      <i class='fa fa-search'></i> View
                    </button>
                  </td>
                </tr>
            ";
        }
    }

    echo $output;

    $conn->close();
} else {
    echo "No data available.";
}
?>
