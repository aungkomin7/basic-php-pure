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

// Get Product ID
$id = $_GET["id"];

// Get Product Data
$sql = "SELECT * FROM products WHERE id = '$id'";

$result = mysqli_query($conn, $sql);

$product = mysqli_fetch_assoc($result);



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <form method="POST" action="update.php"
        class="bg-white p-6 rounded-xl shadow-md w-full max-w-md">

        <h1 class="text-2xl font-bold mb-5 text-center">
            Edit Product
        </h1>

        <div class="mb-4 hidden">
            <label class="block mb-2 font-medium">
                #
            </label>

            <input
                type="hidden"
                name="id"
                value="<?php echo $product['id']; ?>"
                class="w-full border rounded-lg px-4 py-2">
        </div>

        <!-- Product Name -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Product Name
            </label>

            <input
                type="text"
                name="name"
                value="<?php echo $product['name']; ?>"
                required
                class="w-full border rounded-lg px-4 py-2">
        </div>

        <!-- Price -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Price
            </label>

            <input
                type="number"
                step="0.01"
                name="price"
                value="<?php echo $product['price']; ?>"
                required
                class="w-full border rounded-lg px-4 py-2">
        </div>

        <!-- Stock -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Stock
            </label>

            <input
                type="number"
                name="stock"
                value="<?php echo $product['stock']; ?>"
                required
                class="w-full border rounded-lg px-4 py-2">
        </div>

        <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
            Update Product
        </button>

    </form>

</body>

</html>