<?php
include "db.php";

if (!isset($_GET['id'])) {
    die("Invalid request. Food ID not found.");
}

$food_id = intval($_GET['id']);

$sql = "SELECT * FROM menu WHERE id = $food_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Food item not found.");
}

$food = mysqli_fetch_assoc($result);

if (isset($_POST['order'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $quantity = intval($_POST['quantity']);

    $total = $quantity * $food['price'];

    $insert = "INSERT INTO orders (food_id, quantity, total_price, customer_name, phone)
               VALUES ($food_id, $quantity, $total, '$name', '$phone')";

    mysqli_query($conn, $insert);

    header("Location: order_success.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Food</title>
</head>
<body>

<h2>Order: <?php echo $food['name']; ?></h2>
<p>Price: <?php echo $food['price']; ?> Tsh</p>

<form method="POST">
    <label>Your Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Phone Number</label><br>
    <input type="text" name="phone" required><br><br>

    <label>Quantity</label><br>
    <input type="number" name="quantity" min="1" required><br><br>

    <button type="submit" name="order">Confirm Order</button>
</form>

</body>
</html>