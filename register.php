<?php
include "config.php";

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already exists";
    } else {
        $sql = "INSERT INTO users (fullname, email, password)
                VALUES ('$fullname', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            $success = "Registration successful. You can now login.";
        } else {
            $error = "Something went wrong";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php
    if (isset($error)) {
        echo "<p style='color:red; text-align:center;'>$error</p>";
    }
    if (isset($success)) {
        echo "<p style='color:green; text-align:center;'>$success</p>";
    }
    ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="register">Register</button>
    </form>

    <div class="link">
        <p>Already have an account? <a href="index.php">Login</a></p>
    </div>
</div>

</body>
</html>