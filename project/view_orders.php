<?php include "db.php"; ?>

<h2>Orders</h2>

<?php
$result = $conn->query("SELECT * FROM orders");

while($row = $result->fetch_assoc()) {
    echo "Order ID: ".$row['id']." | Product: ".$row['product_id']." | Amount: ".$row['amount']."<br>";
}
?>