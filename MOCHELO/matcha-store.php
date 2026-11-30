
<?php
require_once __DIR__ . '/includes/db.php';

$stmt = $pdo->prepare("
    SELECT id, name, description, category, price, image
    FROM products
    WHERE category IN ('Matcha Powder', 'Matcha Tools', 'Matcha Set')
    ORDER BY id
");

$stmt->execute();
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Matcha Store</title>

    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/matcha-store.css?v=3">

    <script src="js/matcha-store.js?v=2" defer></script>

    
</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <!-- Hero Section -->
        <section class="store-hero">

            <div class="hero-content">

                <p class="hero-subtitle">
                    DISCOVER THE WORLD OF MATCHA
                </p>

                <h1>Your Matcha Essentials</h1>

                <p>
                    Premium matcha powder and everything you need
                    to prepare it.
                </p>

                <a href="#matcha-products" class="shop-btn">
                    Explore Collection
                </a>

            </div>

        </section>

        <!-- Products Section -->
        <section class="products-section" id="matcha-products">

            <div class="section-heading">

                <p>OUR COLLECTION</p>

                <h2>Matcha Store</h2>

                <span>
                    Everything you need for your matcha ritual.
                </span>

            </div>

            <div class="products-grid">

                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $product): ?>

                        <?php $image = $product['image'] ?? ''; ?>

                        <div class="product-card">

                            <a
                                href="product-details.php?id=<?= (int) $product['id'] ?>"
                                class="product-link"
                            >

                                <div class="product-image">

                                    <?php if (!empty($image)): ?>

                                        <img
                                            src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                            loading="lazy"
                                        >

                                    <?php else: ?>

                                        <div class="no-image">
                                            Image not available
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <h3>
                                    <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                            </a>

                            <p>
                                <?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <div class="product-bottom">

                                <span>
                                    <?= number_format((float) $product['price'], 2) ?> SAR
                                </span>

                                <button
                                    class="add-btn"
                                    type="button"
                                    data-id="<?= (int) $product['id'] ?>"
                                    data-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-price="<?= htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-image="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                    data-category="<?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?>"
                                    aria-label="Add <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> to cart"
                                >
                                    +
                                </button>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="no-products">
                        No products available at the moment.
                    </p>

                <?php endif; ?>

            </div>

        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
