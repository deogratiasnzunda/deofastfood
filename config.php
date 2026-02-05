<?php
$host = "localhost";
$user = "root";
$pasword = "";
$database = "deofastfood";
$conn = mysqli_connect($host, $user, $pasword, $database);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>