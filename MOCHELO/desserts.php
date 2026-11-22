<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Desserts</title>

    <link rel="icon" type="image/png" href="assets/favicon.png">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/menu.css">

    <script src="js/menu.js" defer></script>
    <style>
        .page-badge {
            display: inline-block;
            background-color: var(--dark-green);
            color: var(--cream);
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 14px;
        }
    </style>


</head>

<body>

    <?php include 'includes/header.php'; ?>

    <section class="hero menu-hero">
        <span class="page-badge">BAKED DAILY</span>
        <h2>Our Desserts Menu</h2>
        <p>Handcrafted cakes, cookies, and pastries designed to pair with your favorite cup.</p>
        <a href="#desserts-menu" class="menu-link">Explore Desserts</a>
    </section>

    <section id="desserts-menu" class="menu-section">

        <h2>Sweet Treats</h2>

        <div class="search-box">
            <input type="text" id="menu-search" placeholder="Search for a dessert...">
        </div>

        <div class="categories">
            <button class="category active" data-category="all">All</button>
            <button class="category" data-category="cakes">Cakes</button>
            <button class="category" data-category="cookies">Cookies</button>
            <button class="category" data-category="pastries">Pastries</button>
        </div>

        <div class="menu-grid">

            <!-- Matcha Tiramisu -->
            <div class="product-card"
                data-id="9"
                data-category="cakes"
                data-name="Matcha Tiramisu"
                data-price="28"
                data-calories="320 kcal"
                data-desc="Soft ladyfingers soaked in ceremonial matcha, layered with whipped mascarpone cream.">

                <div class="product-image">
                    <img src="assets/images/desserts.jpg" alt="Matcha Tiramisu">
                </div>

                <span class="item-tag matcha-tag">Cake</span>
                <h3>Matcha Tiramisu</h3>
                <p>Creamy mascarpone layers dusted with rich Japanese matcha powder.</p>

                <div class="product-bottom">
                    <span>28 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Matcha Tiramisu">+</button>
                    </div>
                </div>
            </div>

            <!-- San Sebastian Cheesecake -->
            <div class="product-card"
                data-id="10"
                data-category="cakes"
                data-name="San Sebastian Cheesecake"
                data-price="30"
                data-calories="380 kcal"
                data-desc="Caramelized Basque cheesecake with a soft, creamy center served with dark chocolate sauce.">

                <div class="product-image">
                    <img src="assets/images/san-sebastian.jpg" alt="San Sebastian Cheesecake">
                </div>

                <span class="item-tag coffee-tag">Cake</span>
                <h3>San Sebastian Cheesecake</h3>
                <p>Velvety burnt Basque cheesecake with warm chocolate drizzle.</p>

                <div class="product-bottom">
                    <span>30 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="San Sebastian Cheesecake">+</button>
                    </div>
                </div>
            </div>

            <!-- Matcha White Choc Cookie -->
            <div class="product-card"
                data-id="11"
                data-category="cookies"
                data-name="Matcha White Choc Cookie"
                data-price="16"
                data-calories="260 kcal"
                data-desc="Chewy matcha-infused butter cookie stuffed with melted Belgian white chocolate chunks.">

                <div class="product-image">
                    <img src="assets/images/matcha-cookie.jpg" alt="Matcha White Choc Cookie">
                </div>

                <span class="item-tag matcha-tag">Cookie</span>
                <h3>Matcha White Choc Cookie</h3>
                <p>Soft-baked matcha cookie filled with creamy white chocolate.</p>

                <div class="product-bottom">
                    <span>16 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Matcha White Choc Cookie">+</button>
                    </div>
                </div>
            </div>

            <!-- Classic Chocolate Chip Cookie -->
            <div class="product-card"
                data-id="12"
                data-category="cookies"
                data-name="Classic Chocolate Chip Cookie"
                data-price="15"
                data-calories="275 kcal"
                data-desc="Crisp golden edges with a gooey center packed with dark chocolate chunks and sea salt.">

                <div class="product-image">
                    <img src="assets/images/choco-cookie.jpg" alt="Classic Chocolate Chip Cookie">
                </div>

                <span class="item-tag coffee-tag">Cookie</span>
                <h3>Classic Chocolate Chip Cookie</h3>
                <p>Warm brown-butter cookie with dark chocolate chunks and sea salt.</p>

                <div class="product-bottom">
                    <span>15 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Classic Chocolate Chip Cookie">+</button>
                    </div>
                </div>
            </div>

            <!-- Butter Croissant -->
            <div class="product-card"
                data-id="13"
                data-category="pastries"
                data-name="Butter Croissant"
                data-price="17"
                data-calories="290 kcal"
                data-desc="Flaky, golden French pastry baked fresh every morning with cultured butter.">

                <div class="product-image">
                    <img src="assets/images/croissant.jpg" alt="Butter Croissant">
                </div>

                <span class="item-tag pastry-tag">Pastry</span>
                <h3>Butter Croissant</h3>
                <p>Light, crisp, and flaky croissant baked fresh daily.</p>

                <div class="product-bottom">
                    <span>17 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Butter Croissant">+</button>
                    </div>
                </div>
            </div>

            <!-- Pistachio Danish -->
            <div class="product-card"
                data-id="14"
                data-category="pastries"
                data-name="Pistachio Danish"
                data-price="22"
                data-calories="340 kcal"
                data-desc="Crisp laminated pastry filled with roasted pistachio cream and crushed pistachios.">

                <div class="product-image">
                    <img src="assets/images/pistachio-danish.jpg" alt="Pistachio Danish">
                </div>

                <span class="item-tag pastry-tag">Pastry</span>
                <h3>Pistachio Danish</h3>
                <p>Golden flaky pastry topped with rich roasted pistachio glaze.</p>

                <div class="product-bottom">
                    <span>22 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Pistachio Danish">+</button>
                    </div>
                </div>
            </div>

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

    <!-- Product Details Modal -->
    <div id="item-modal" class="modal hidden">

        <div class="modal-content">

            <button id="close-modal" class="close-modal" type="button">
                &times;
            </button>

            <img id="modal-img" src="" alt="Product Image">

            <h3 id="modal-title"></h3>

            <p id="modal-calories" class="modal-meta"></p>

            <p id="modal-desc"></p>

            <p id="modal-price" class="modal-price"></p>

            <div class="modal-actions">
                <button id="modal-add-btn" class="primary-btn" type="button">
                    Add to Cart
                </button>
            </div>

        </div>

    </div>

    <div id="toast-msg" class="toast hidden"></div>

    <?php include 'includes/footer.php'; ?>

</body>

</html>