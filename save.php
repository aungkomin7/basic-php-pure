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


// Insert Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST["name"];
    $product_price = $_POST["price"];
    $product_stock = $_POST["stock"];

    $sql = "INSERT INTO products(name, price, stock)
            VALUES('$product_name', '$product_price', '$product_stock')";

    if (mysqli_query($conn, $sql)) {
        header("Location:list.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
