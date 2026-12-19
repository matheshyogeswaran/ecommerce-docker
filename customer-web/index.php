
<?php

// Identify the current web server
$hostname = gethostname();

// Connect to the Customer Flask API
$apiUrl = "http://customer-api:5000/products";

$curl = curl_init($apiUrl);

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_TIMEOUT, 10);

$response = curl_exec($curl);
$error = curl_error($curl);
$statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

curl_close($curl);

$products = [];
$source = "";

if ($response !== false && $statusCode === 200) {
    $data = json_decode($response, true);
    $products = $data["products"] ?? [];
    $source = $data["source"] ?? "";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My E-Commerce Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        .server {
            background: #222;
            color: white;
            padding: 12px 20px;
        }

        header {
            background: #ffffff;
            padding: 25px;
            text-align: center;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .product {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }

        .price {
            color: #087b45;
            font-weight: bold;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

    <div class="server">
        Web Server: <?php echo htmlspecialchars($hostname); ?>
    </div>

    <header>
        <h1>My E-Commerce Store</h1>
        <p>Available Products</p>
    </header>

    <div class="container">

        <p>Data Source:
            <?php echo htmlspecialchars($source ?: "Unavailable"); ?>
        </p>

        <?php if (empty($products)): ?>

            <p class="error">
                Unable to load products. Please try again later.
            </p>

        <?php else: ?>

            <div class="products">

                <?php foreach ($products as $product): ?>

                    <div class="product">

                        <h3>
                            <?php echo htmlspecialchars($product["name"]); ?>
                        </h3>

                        <p>
                            Quantity:
                            <?php echo (int)$product["quantity"]; ?>
                        </p>

                        <p class="price">
                            £<?php echo number_format((float)$product["price"], 2); ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</body>
</html>

