<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Form</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <form action="save.php" method="post" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-md w-full max-w-md">

        <h1 class="text-2xl font-bold mb-5 text-center">
            Product Form
        </h1>

        <!-- Product Name -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Product Name
            </label>

            <input
                type="text"
                name="name"
                placeholder="Enter product name"
                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Product Price -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Price
            </label>

            <input
                type="number"
                name="price"
                placeholder="Enter price"
                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Product Stock -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Stock
            </label>

            <input
                type="number"
                name="stock"
                placeholder="Enter stock quantity"
                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
            Save Product
        </button>

    </form>

</body>

</html>