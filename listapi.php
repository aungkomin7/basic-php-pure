<?php

header("Content-Type: application/json");

$host = "localhost";
$username = "akm";
$password = "akm";
$database = "shop";

// Database Connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check Connection
if (!$conn) {

    echo json_encode([
        "success" => false,
        "message" => "Connection failed"
    ]);

    exit;
}

// Read Data
$sql = "SELECT * FROM products";

$result = mysqli_query($conn, $sql);

$products = [];

// Fetch Data
while ($row = mysqli_fetch_assoc($result)) {

    $products[] = [
        "id" => $row["id"],
        "name" => $row["name"],
        "price" => $row["price"],
        "stock" => $row["stock"]
    ];
}

// JSON Response
echo json_encode([
    "success" => true,
    "data" => $products
], JSON_PRETTY_PRINT);

?>