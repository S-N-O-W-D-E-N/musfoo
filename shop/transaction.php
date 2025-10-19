<?php
include 'includes/session.php';

$id = $_POST['id'];
$shipping = 50;

$output = array('list' => '');

$stmt = $conn->prepare("
    SELECT *
    FROM details
    LEFT JOIN products ON products.id = details.product_id
    LEFT JOIN sales ON sales.id = details.sales_id
    WHERE details.sales_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
while ($row = $result->fetch_assoc()) {
    $output['transaction'] = $row['pay_id'];
    $output['date'] = date('M d, Y', strtotime($row['sales_date']));
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $receipt = $row['receipt'];
    $output['list'] .= "
        <tr class='prepend_items'>
            <td>" . $row['name'] . "</td>
            <td>&#8369; " . number_format($row['price'], 2) . "</td>
            <td>" . $row['quantity'] . "</td>
            <td>&#8369; " . number_format($subtotal, 2) . "</td>
        </tr>
    ";
}

$output['shipping'] = '&#8369; ' . number_format($shipping, 2);
$output['total'] = '<b>&#8369; ' . number_format($total+$shipping, 2) . '<b>';
$output['receipt'] = '<center><img src="../'.$receipt.'" style="width: 250px"></center>';

echo json_encode($output);