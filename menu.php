<?php
include "db.php";

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu - Deo Fast Food</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .category-title {
            margin: 30px 20px 10px;
            font-size: 22px;
            color: #e63946;
            border-bottom: 2px solid #e63946;
            display: inline-block;
        }

        .menu-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .food-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
        }

        .food-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
        }

        .food-card a {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background: #e63946;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Our Menu</h2>

<?php while ($cat = mysqli_fetch_assoc($categories)) { ?>

    <h3 class="category-title"><?php echo $cat['category_name']; ?></h3>

    <div class="menu-container">
        <?php
        $cat_id = $cat['id'];
        $foods = mysqli_query($conn, "SELECT * FROM menu WHERE category_id = $cat_id");

        while ($row = mysqli_fetch_assoc($foods)) {
        ?>
            <div class="food-card">
                <img src="uploads/<?php echo $row['image']; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <p>Price: <?php echo $row['price']; ?> Tsh</p>
                <a href="order.php?id=<?php echo $row['id']; ?>">Order</a>
            </div>
        <?php } ?>
    </div>

<?php } ?>

</body>
</html>