
<?php

$apiUrl = "http://admin-api:5000/products";

$message = "";
$error = "";

// Submit new or existing product
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $quantity = filter_var($_POST["quantity"] ?? null, FILTER_VALIDATE_INT);
    $price = $_POST["price"] ?? "";

    if ($name === "" || $quantity === false || $quantity < 0 ||
        !is_numeric($price) || !is_finite((float)$price) || (float)$price < 0) {

        $error = "Please enter a valid product name, quantity and price.";

    } else {

        $data = json_encode([
            "name" => $name,
            "quantity" => $quantity,
            "price" => $price
        ]);

        $curl = curl_init($apiUrl);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($response !== false && $status === 200) {
            $message = "Product saved successfully!";
        } else {
            $error = "Unable to save product. Please try again.";
        }
    }
}

// Retrieve products
$curl = curl_init($apiUrl);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_TIMEOUT, 10);

$response = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

curl_close($curl);

$data = ($response !== false && $status === 200)
    ? json_decode($response, true)
    : [];

$products = $data["products"] ?? [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Commerce Admin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .panel {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }

        input {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            box-sizing: border-box;
        }

        button {
            background: #1769aa;
            color: white;
            padding: 12px 20px;
            border: 0;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .success { color: green; }
        .error { color: red; }
    </style>
</head>

<body>

<div class="container">

    <h1>E-Commerce Admin Panel</h1>

    <div class="panel">

        <h2>Add Product / Update Quantity</h2>

        <?php if ($message): ?>
            <p class="success">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Product Name</label>
            <input type="text" name="name" maxlength="150" required>

            <label>Quantity</label>
            <input type="number" name="quantity" min="0" step="1" required>

            <label>Price (£)</label>
            <input type="number" name="price" min="0" max="99999999.99"
                   step="0.01" required>

            <button type="submit">Save Product</button>

        </form>

    </div>

    <div class="panel">

        <h2>Current Products</h2>

        <?php if (empty($products)): ?>

            <p>Unable to load products.</p>

        <?php else: ?>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>

                <?php foreach ($products as $product): ?>

                    <tr>
                        <td><?php echo (int)$product["id"]; ?></td>
                        <td><?php echo htmlspecialchars($product["name"]); ?></td>
                        <td><?php echo (int)$product["quantity"]; ?></td>
                        <td>£<?php echo number_format((float)$product["price"], 2); ?></td>
                    </tr>

                <?php endforeach; ?>

            </table>

        <?php endif; ?>

    </div>

</div>

</body>
</html>

