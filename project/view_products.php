<?php include "db.php"; ?>

<h2>Products</h2>

<?php
$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()) {
    echo "ID: ".$row['id']." | ".$row['name']." | Qty: ".$row['quantity']."<br>";
}
?>