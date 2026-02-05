<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .navbar {
            background: #e63946;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            background: #c92f3c;
            padding: 8px 15px;
            border-radius: 5px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .container h2 {
            margin-bottom: 25px;
        }

        .container a {
            display: block;
            text-decoration: none;
            background: #e63946;
            color: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            font-size: 16px;
        }

        .container a:hover {
            background: #c92f3c;
        }
    </style>
</head>
<body>

<div class="navbar">
    <h3>Deo Fast Food - Admin</h3>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Admin Dashboard</h2>

    <p>Welcome, <b><?php echo $_SESSION['email']; ?></b></p>

    <a href="add_menu.php">➕ Add Menu</a>
    <a href="view_orders.php">📋 View Orders</a>
</div>

</body>
</html>