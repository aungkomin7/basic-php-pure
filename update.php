<?php

$host = "localhost";
$username = "akm";
$password = "akm";
$database = "shop";

// Database Connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check Connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


// Update Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $name = $_POST["name"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];

    $update_sql = "UPDATE products 
                   SET 
                   name='$name',
                   price='$price',
                   stock='$stock'
                   WHERE id='$id'";

    if (mysqli_query($conn, $update_sql)) {

        header("Location: list.php");
        exit;
    } else {

        echo "Update failed: " . mysqli_error($conn);
    }
}