<?php
include "db.php";

$name     = $_POST['customer_name'];
$phone    = $_POST['phone'];
$food_id  = $_POST['food_id'];
$quantity = $_POST['quantity'];
$price    = $_POST['price'];

$total = $quantity * $price;

$sql = "INSERT INTO orders 
(food_id, quantity, total_price, customer_name, phone) 
VALUES 
('$food_id','$quantity','$total','$name','$phone')";

if (mysqli_query($conn, $sql)) {
    echo "<h2>Order Successful ✅</h2>
          <p>Thank you $name, we will contact you soon.</p>
          <a href='menu.php'>Back to Menu</a>";
} else {
    echo "Error";
}
?>