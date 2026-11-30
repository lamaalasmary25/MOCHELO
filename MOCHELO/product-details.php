
<?php
require_once __DIR__ . '/includes/db.php';

// استقبال رقم المنتج من الرابط
$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$product = null;

// البحث عن المنتج في قاعدة البيانات
if ($productId !== false && $productId !== null && $productId > 0) {

    $stmt = $pdo->prepare("
        SELECT id, name, description, category, price, image
        FROM products
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute(['id' => $productId]);
    $product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $product
            ? htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8')
            : 'Product Not Found' ?> | MOCHELO
    </title>

    <link rel="icon" type="image/png" href="assets/favicon.png">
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
                        src="<?= htmlspecialchars($product['image'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="details-content">

                    <p class="details-subtitle">
                        <?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <h1>
                        <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                    </h1>

                    <p class="details-description">
                        <?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p class="details-price">
                        <?= number_format((float) $product['price'], 2) ?> SAR
                    </p>

                    <!-- زر إضافة المنتج للسلة -->
                    <button
                        type="button"
                        class="details-add-btn"
                        data-id="<?= (int) $product['id'] ?>"
                        data-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-price="<?= htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8') ?>"
                        data-image="<?= htmlspecialchars($product['image'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        data-category="<?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?>"
                    >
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
