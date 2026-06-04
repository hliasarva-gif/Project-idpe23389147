<?php include "db.php"; ?>

<form method="POST">
    <input name="name" placeholder="Product Name">
    <input name="quantity" placeholder="Quantity">
    <button type="submit">Add Product</button>
</form>

<?php
if ($_POST) {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];

    $conn->query("INSERT INTO products(name, quantity) VALUES('$name','$quantity')");
    echo "Product added!";
}
?>