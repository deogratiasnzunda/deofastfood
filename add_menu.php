<?php
session_start();
include "config.php";

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

/* chukua categories zote */
$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['add_menu'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $imageName = "";
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
    }

    $sql = "INSERT INTO menu (name, price, image, category_id)
            VALUES ('$name', '$price', '$imageName', '$category_id')";
    mysqli_query($conn, $sql);

    header("Location: add_menu.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Menu</title>
</head>
<body>

<h2>Add New Food</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Food Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Price (Tsh)</label><br>
    <input type="number" name="price" required><br><br>

    <label>Category</label><br>
    <select name="category_id" required>
        <option value="">-- Select Category --</option>
        <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
            <option value="<?php echo $cat['id']; ?>">
                <?php echo $cat['category_name']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Food Image</label><br>
    <input type="file" name="image"><br><br>

    <button type="submit" name="add_menu">Add Menu</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>