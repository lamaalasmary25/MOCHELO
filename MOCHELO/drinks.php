
<?php
require_once __DIR__ . '/includes/db.php';

// جلب منتجات المشروبات من قاعدة البيانات
$stmt = $pdo->prepare("
    SELECT id, name, description, category, price, image
    FROM products
    WHERE category IN ('Matcha', 'Fruity Matcha', 'Coffee')
    ORDER BY id
");

$stmt->execute();
$drinks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Drinks</title>

    <link rel="icon" type="image/png" href="assets/favicon.png">

    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/menu.css?v=9">

    <script src="js/menu.js?v=2" defer></script>


</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <!-- DRINKS HERO -->
        <section class="hero menu-hero">

            <span class="page-badge">FRESHLY CRAFTED</span>

            <h1>Our Drinks Menu</h1>

            <p>
                Ceremonial Japanese matcha and specialty coffee,
                whisked and brewed to order.
            </p>

            <a href="#drinks-menu" class="menu-link">
                Explore Drinks
            </a>

        </section>

        <!-- DRINKS MENU -->
        <section id="drinks-menu" class="menu-section">

            <h2>Matcha &amp; Coffee</h2>

            <!-- SEARCH -->
            <div class="search-box">
                <input
                    type="text"
                    id="menu-search"
                    placeholder="Search for a drink..."
                    aria-label="Search drinks"
                >
            </div>

            <!-- CATEGORY FILTERS -->
            <div class="categories">

                <button class="category active" data-category="all" type="button">
                    All
                </button>

                <button class="category" data-category="matcha" type="button">
                    Matcha
                </button>

                <button class="category" data-category="fruity" type="button">
                    Fruity Matcha
                </button>

                <button class="category" data-category="coffee" type="button">
                    Coffee
                </button>

            </div>

            <!-- PRODUCTS -->
            <div class="menu-grid">

                <?php foreach ($drinks as $drink): ?>

                    <?php
                    $category = strtolower($drink['category']);

                    if ($category === 'fruity matcha') {
                        $filterCategory = 'fruity';
                        $tagClass = 'fruity-tag';
                        $tagLabel = 'Fruity';
                    } elseif ($category === 'coffee') {
                        $filterCategory = 'coffee';
                        $tagClass = 'coffee-tag';
                        $tagLabel = 'Coffee';
                    } else {
                        $filterCategory = 'matcha';
                        $tagClass = 'matcha-tag';
                        $tagLabel = 'Matcha';
                    }
                    ?>

                    <div
                        class="product-card"
                        data-id="<?= (int) $drink['id'] ?>"
                        data-category="<?= htmlspecialchars($filterCategory, ENT_QUOTES, 'UTF-8') ?>"
                        data-name="<?= htmlspecialchars($drink['name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-price="<?= htmlspecialchars((string) $drink['price'], ENT_QUOTES, 'UTF-8') ?>"
                        data-calories=""
                        data-desc="<?= htmlspecialchars($drink['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >

                        <div class="product-image">

                            <?php if (!empty($drink['image'])): ?>

                                <img
                                    src="<?= htmlspecialchars($drink['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($drink['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="no-image">
                                    Image not available
                                </div>

                            <?php endif; ?>

                        </div>

                        <span class="item-tag <?= $tagClass ?>">
                            <?= htmlspecialchars($tagLabel, ENT_QUOTES, 'UTF-8') ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($drink['name'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($drink['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <div class="product-bottom">

                            <span>
                                <?= number_format((float) $drink['price'], 2) ?> SAR
                            </span>

                            <div class="card-actions">

                                <button class="details-btn" type="button">
                                    Details
                                </button>

                                <button
                                    class="add-btn"
                                    type="button"
                                    data-name="<?= htmlspecialchars($drink['name'], ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    +
                                </button>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <p id="no-results" class="no-results hidden">
                No drinks matched your search.
            </p>

        </section>

        <!-- MENU INFORMATION -->
        <section class="menu-info-section">

            <div class="highlights-grid">

                <div class="info-box">

                    <h3>Top 3 Best Sellers</h3>

                    <ol>
                        <li>Cloudy Matcha</li>
                        <li>Strawberry Matcha</li>
                        <li>Iced Spanish Latte</li>
                    </ol>

                </div>

                <div class="info-box">

                    <h3>Milk &amp; Customization Options</h3>

                    <ul>
                        <li>Oat milk, almond milk, or lactose-free milk available</li>
                        <li>Adjustable sweetness levels (0%, 50%, 100%)</li>
                        <li>Extra shot of ceremonial matcha or espresso</li>
                    </ul>

                </div>

            </div>

        </section>

    </main>

    <!-- PRODUCT DETAILS MODAL -->
    <div id="item-modal" class="modal hidden">

        <div class="modal-content">

            <button
                id="close-modal"
                class="close-modal"
                type="button"
                aria-label="Close details"
            >
                &times;
            </button>

            <img id="modal-img" src="" alt="Product Image">

            <h3 id="modal-title"></h3>

            <p id="modal-calories" class="modal-meta"></p>

            <p id="modal-desc"></p>

            <p id="modal-price" class="modal-price"></p>

            <div class="modal-actions">

                <button
                    id="modal-add-btn"
                    class="primary-btn"
                    type="button"
                >
                    Add to Cart
                </button>

            </div>

        </div>

    </div>

    <!-- NOTIFICATION -->
    <div id="toast-msg" class="toast hidden"></div>

    <?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
