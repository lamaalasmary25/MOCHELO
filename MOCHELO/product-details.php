
<?php

// بيانات المنتجات
$products = [

    "ceremonial" => [
        "name" => "Ceremonial Matcha Powder",
        "price" => 85,
        "image" => "ceremonial-matcha.jpg",
        "category" => "Matcha Powder",
        "description" => "Premium Japanese matcha with a smooth taste and vibrant green color.",
        "details" => "A high-quality matcha powder suitable for traditional matcha preparation."
    ],

    "culinary" => [
        "name" => "Culinary Matcha Powder",
        "price" => 55,
        "image" => "culinary-matcha.jpg",
        "category" => "Matcha Powder",
        "description" => "Versatile matcha powder, perfect for baking and everyday recipes.",
        "details" => "Enjoy its rich green tea flavor in desserts, baking and homemade drinks."
    ],

    "whisk" => [
        "name" => "Bamboo Whisk",
        "price" => 45,
        "image" => "bamboo-whisk.jpg",
        "category" => "Matcha Tools",
        "description" => "Traditional bamboo whisk for preparing smooth and frothy matcha.",
        "details" => "Designed to mix matcha powder and water into a smooth, foamy texture."
    ],

    "bowl" => [
        "name" => "Matcha Bowl",
        "price" => 60,
        "image" => "matcha-bowl.jpg",
        "category" => "Matcha Tools",
        "description" => "A beautiful ceramic bowl designed for your daily matcha preparation.",
        "details" => "A practical bowl that makes whisking and preparing matcha easier."
    ],

    "scoop" => [
        "name" => "Bamboo Scoop",
        "price" => 20,
        "image" => "bamboo-scoop.jpg",
        "category" => "Matcha Tools",
        "description" => "A traditional bamboo scoop for measuring the perfect amount of matcha.",
        "details" => "A simple bamboo accessory for measuring matcha powder."
    ],

    "starter-kit" => [
        "name" => "Matcha Starter Kit",
        "price" => 120,
        "image" => "matcha-starter-kit.jpg",
        "category" => "Matcha Set",
        "description" => "A complete starter set with essential tools for making matcha at home.",
        "details" => "A convenient set for anyone starting their matcha preparation journey."
    ]

];

// استقبال رقم المنتج
$productId = $_GET['id'] ?? '';

// البحث عن المنتج
$product = $products[$productId] ?? null;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?>
        | MOCHELO
    </title>

    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/product-details.css">

    <script src="js/product-details.js" defer></script>
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <?php if ($product): ?>

            <section class="product-details">

                <div class="details-image">
                    <img
                        src="assets/images/<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>

                <div class="details-content">

                    <p class="details-subtitle">
                        <?php echo htmlspecialchars($product['category']); ?>
                    </p>

                    <h1>
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h1>

                    <p class="details-description">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>

                    <p class="details-extra">
                        <?php echo htmlspecialchars($product['details']); ?>
                    </p>

                    <p class="details-price">
                        <?php echo htmlspecialchars((string)$product['price']); ?> SAR
                    </p>

                    <!-- زر إضافة المنتج للسلة -->
                    <button
                        type="button"
                        class="details-add-btn"
                        data-id="<?php echo htmlspecialchars($productId); ?>"
                        data-name="<?php echo htmlspecialchars($product['name']); ?>"
                        data-price="<?php echo htmlspecialchars((string)$product['price']); ?>"
                        data-image="assets/images/<?php echo htmlspecialchars($product['image']); ?>"
                        data-category="<?php echo htmlspecialchars($product['category']); ?>">
                        Add to Cart
                    </button>

                    <a href="matcha-store.php" class="back-link">
                        ← Back to Matcha Store
                    </a>

                </div>

            </section>

        <?php else: ?>

            <section class="not-found">
                <h1>Product Not Found</h1>
                <p>Sorry, this product is not available.</p>
                <a href="matcha-store.php">Back to Matcha Store</a>
            </section>

        <?php endif; ?>

    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
