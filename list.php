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

// Read Products
$sql = "SELECT * FROM products ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Product Management
                </h1>

                <p class="text-gray-500 mt-1">
                    Manage your products easily
                </p>
            </div>

            <a href="index.php"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow transition">
                + Add Product
            </a>

        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-200">

            <!-- Table -->
            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50 border-b">

                        <tr class="text-gray-600 text-sm">

                            <th class="px-6 py-4 text-left font-semibold">
                                ID
                            </th>

                            <th class="px-6 py-4 text-left font-semibold">
                                Product
                            </th>

                            <th class="px-6 py-4 text-right font-semibold">
                                Price
                            </th>

                            <th class="px-6 py-4 text-right font-semibold">
                                Stock
                            </th>

                            <th class="px-6 py-4 text-right font-semibold">
                                Created
                            </th>

                            <th class="px-6 py-4 text-right font-semibold">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>

                            <tr class="hover:bg-gray-50 transition">

                                <!-- ID -->
                                <td class="px-6 py-4 text-gray-500">
                                    #<?php echo $row["id"]; ?>
                                </td>

                                <!-- Product -->
                                <td class="px-6 py-4">

                                    <div class="font-semibold text-gray-800">
                                        <?php echo htmlspecialchars($row["name"]); ?>
                                    </div>

                                </td>

                                <!-- Price -->
                                <td class="px-6 py-4 text-right font-medium text-gray-700">
                                    $<?php echo number_format($row["price"], 2); ?>
                                </td>

                                <!-- Stock -->
                                <td class="px-6 py-4 text-right">

                                    <?php if ($row["stock"] > 0) : ?>

                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                                            <?php echo $row["stock"]; ?> In Stock
                                        </span>

                                    <?php else : ?>

                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                                            Out of Stock
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- Created -->
                                <td class="px-6 py-4 text-right text-gray-500 text-sm">
                                    <?php echo date("d M Y", strtotime($row["created_at"])); ?>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4">

                                    <div class="flex justify-end gap-2">

                                        <!-- Edit -->
                                        <a href="edit.php?id=<?php echo $row['id']; ?>"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-100 hover:bg-blue-200 text-blue-600 transition"
                                            title="Edit">

                                            ✏️

                                        </a>

                                        <!-- Delete -->
                                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                                            onclick="return confirm('Delete this product?')"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-100 hover:bg-red-200 text-red-600 transition"
                                            title="Delete">

                                            🗑️

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>