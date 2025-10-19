<?php
include('includes/session.php');
include('includes/connect.php');
$con = $lib->openConnection();
$search = $_POST['search'];

$query = "SELECT * FROM users u 
INNER JOIN products p  ON p.shop_id = u.id 
WHERE p.delete_flag = 0 AND u.status = 1 AND p.inventory = 1 AND p.name LIKE '%$search%'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
echo "<div class='row'>";
while ($row = $result->fetch_assoc()) {
  $image = !empty($row['photo']) ? 'images/' . $row['photo'] : 'images/noimage.jpg';
  $price_display = number_format($row['price'], 2);
  $sold = $row['sold'];
  $avstock = $row['available_stock'];

  echo "
    <div class='col-6 col-sm-4 col-lg-3' style='margin-bottom: 10px'>
      <div class='box box-solid' style='background: #F4F3EE; padding: 10px'>
        <div class='box-body prod-body'>
          <a href='product.php?product=" . $row['id'] . "'>
            <div style='position: relative;'>
              <img src='" . htmlspecialchars($image) . "' style='width: 100%; height: 150px' class='img-thumbnail'>
            </div>
            <h5 style='font-weight: bold; color: limegreen; margin-top: 4px; text-align: center'>" . htmlspecialchars($row['name']) . "</h5>
          </a>
        </div>
        <div class='box-footer' style='display: flex; justify-content: space-between; align-items: center; color: #222'>
        
          <b>&#8369; " . $price_display . "</b>
          <div style='display: flex; flex-direction: column; justify-content: flex-end; align-items: center; color: #222'>
            <small>Stocks: " . $avstock . "</small>
            <small>Sold: " . $sold . "</small>
          </div>
          
        </div>
      </div>
    </div>
  ";
}
echo "</div>";
} else {
echo "<div class='alert alert-warning'>No products found.</div>";
}
?>