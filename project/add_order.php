<?php include "db.php"; ?>

<form method="POST">
    Product ID: <input name="product_id"><br>
    Amount: <input name="amount"><br>
    <button type="submit">Add Order</button>
</form>

<?php
if ($_POST) {
    $product_id = $_POST['product_id'];
    $amount = $_POST['amount'];

    $conn->query("INSERT INTO orders(product_id, amount) VALUES('$product_id','$amount')");
    echo "Order added!";
}
?>