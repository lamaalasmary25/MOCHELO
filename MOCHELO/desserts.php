
<?php
require_once __DIR__ . '/includes/db.php';

$stmt = $pdo->prepare("
    SELECT id, name, description, category, price, image
    FROM products
    WHERE category IN ('Cakes', 'Cookies', 'Pastries')
    ORDER BY id
");

$stmt->execute();
$desserts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Desserts</title>

    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/menu.css?v=9">

    <script src="js/menu.js?v=3" defer></script>
</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <section class="hero menu-hero">
            <span class="page-badge">BAKED DAILY</span>

            <h1>Our Desserts Menu</h1>

            <p>
                Handcrafted cakes, cookies, and pastries designed
                to pair with your favorite cup.
            </p>

            <a href="#desserts-menu" class="menu-link">
                Explore Desserts
            </a>
        </section>

        <section id="desserts-menu" class="menu-section">

            <h2>Sweet Treats</h2>

            <div class="search-box">
                <input
                    type="text"
                    id="menu-search"
                    placeholder="Search for a dessert..."
                    aria-label="Search desserts"
                >
            </div>

            <div class="categories">
                <button type="button" class="category active" data-category="all">
                    All
                </button>

                <button type="button" class="category" data-category="cakes">
                    Cakes
                </button>

                <button type="button" class="category" data-category="cookies">
                    Cookies
                </button>

                <button type="button" class="category" data-category="pastries">
                    Pastries
                </button>
            </div>

            <div class="menu-grid">

                <?php foreach ($desserts as $dessert): ?>

                    <?php
                    $category = strtolower($dessert['category']);

                    if ($category === 'cakes') {
                        $filterCategory = 'cakes';
                        $tagClass = 'matcha-tag';
                        $tagLabel = 'Cake';

                    } elseif ($category === 'cookies') {
                        $filterCategory = 'cookies';
                        $tagClass = 'coffee-tag';
                        $tagLabel = 'Cookie';

                    } else {
                        $filterCategory = 'pastries';
                        $tagClass = 'pastry-tag';
                        $tagLabel = 'Pastry';
                    }

                    $image = $dessert['image'] ?? '';
                    ?>

                    <div class="product-card"
                         data-id="<?= (int) $dessert['id'] ?>"
                         data-category="<?= htmlspecialchars($filterCategory, ENT_QUOTES, 'UTF-8') ?>"
                         data-name="<?= htmlspecialchars($dessert['name'], ENT_QUOTES, 'UTF-8') ?>"
                         data-price="<?= htmlspecialchars($dessert['price'], ENT_QUOTES, 'UTF-8') ?>"
                         data-calories=""
                         data-desc="<?= htmlspecialchars($dessert['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                        <div class="product-image">

                            <?php if (!empty($image)): ?>

                                <img
                                    src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($dessert['name'], ENT_QUOTES, 'UTF-8') ?>"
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
                            <?= htmlspecialchars($dessert['name'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($dessert['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <div class="product-bottom">

                            <span>
                                <?= number_format((float) $dessert['price'], 2) ?> SAR
                            </span>

                            <div class="card-actions">

                                <button class="details-btn" type="button">
                                    Details
                                </button>

                                <button class="add-btn" type="button">
                                    +
                                </button>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <p id="no-results" class="no-results hidden">
                No desserts matched your search.
            </p>

        </section>

        <section class="menu-info-section">

            <div class="highlights-grid">

                <div class="info-box">
                    <h3>Most Loved Pairings</h3>

                    <ol>
                        <li>Matcha Tiramisu + Classic Matcha</li>
                        <li>San Sebastian Cheesecake + Iced Americano</li>
                        <li>Matcha Cookie + Iced Spanish Latte</li>
                    </ol>
                </div>

                <div class="info-box">
                    <h3>Allergen &amp; Freshness Notes</h3>

                    <ul>
                        <li>All desserts are baked fresh daily in-house</li>
                        <li>Contains dairy, eggs, and wheat (gluten)</li>
                        <li>Some items contain tree nuts such as pistachio</li>
                    </ul>
                </div>

            </div>

        </section>

    </main>

    <!-- Product Details Modal -->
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

    <div id="toast-msg" class="toast hidden"></div>

    <?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
