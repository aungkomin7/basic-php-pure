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

// Check ID
if (isset($_GET["id"])) {

    $id = $_GET["id"];

    // Delete Query
    $sql = "DELETE FROM products WHERE id = '$id'";

    // Execute Query
    if (mysqli_query($conn, $sql)) {

        // Redirect to list page
        header("Location: list.php");
        exit;
    } else {

        echo "Delete failed: " . mysqli_error($conn);
    }
} else {

    echo "Invalid product ID.";
}
