<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Drinks</title>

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
        <span class="page-badge">FRESHLY CRAFTED</span>
        <h2>Our Drinks Menu</h2>
        <p>Ceremonial Japanese matcha and specialty coffee, whisked and brewed to order.</p>
        <a href="#drinks-menu" class="menu-link">Explore Drinks</a>
    </section>

    <section id="drinks-menu" class="menu-section">

        <h2>Matcha &amp; Coffee</h2>

        <div class="search-box">
            <input type="text" id="menu-search" placeholder="Search for a drink...">
        </div>

        <div class="categories">
            <button class="category active" data-category="all">All</button>
            <button class="category" data-category="matcha">Matcha</button>
            <button class="category" data-category="fruity">Fruity Matcha</button>
            <button class="category" data-category="coffee">Coffee</button>
        </div>

        <div class="menu-grid">

            <!-- Classic Matcha -->
            <div class="product-card"
                data-id="1"
                data-category="matcha"
                data-name="Classic Matcha"
                data-price="22"
                data-calories="110 kcal"
                data-desc="Authentic ceremonial-grade Japanese matcha whisked with creamy milk and light sweetness.">

                <div class="product-image">
                    <img src="assets/images/Classic-Matcha.jpeg" alt="Classic Matcha">
                </div>

                <span class="item-tag matcha-tag">Matcha</span>
                <h3>Classic Matcha</h3>
                <p>Ceremonial-grade matcha whisked smooth with your choice of milk.</p>

                <div class="product-bottom">
                    <span>22 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Classic Matcha">+</button>
                    </div>
                </div>
            </div>

            <!-- Cloudy Matcha -->
            <div class="product-card"
                data-id="2"
                data-category="matcha"
                data-name="Cloudy Matcha"
                data-price="25"
                data-calories="145 kcal"
                data-desc="Silky matcha topped with a light vanilla cold foam cloud for a soft, balanced finish.">

                <div class="product-image">
                    <img src="assets/images/Cloudy-Matcha.jpeg" alt="Cloudy Matcha">
                </div>

                <span class="item-tag matcha-tag">Matcha</span>
                <h3>Cloudy Matcha</h3>
                <p>Velvety iced matcha finished with a soft vanilla cold foam layer.</p>

                <div class="product-bottom">
                    <span>25 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Cloudy Matcha">+</button>
                    </div>
                </div>
            </div>

            <!-- Coconut Cloudy Matcha -->
            <div class="product-card"
                data-id="3"
                data-category="matcha"
                data-name="Coconut Cloudy Matcha"
                data-price="26"
                data-calories="130 kcal"
                data-desc="Refreshing chilled coconut water layered with frothy ceremonial matcha cream.">

                <div class="product-image">
                    <img src="assets/images/Coconut-Cloudy-Matcha.jpeg" alt="Coconut Cloudy Matcha">
                </div>

                <span class="item-tag matcha-tag">Matcha</span>
                <h3>Coconut Cloudy Matcha</h3>
                <p>Chilled coconut water topped with creamy whipped matcha foam.</p>

                <div class="product-bottom">
                    <span>26 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Coconut Cloudy Matcha">+</button>
                    </div>
                </div>
            </div>

            <!-- Strawberry Matcha -->
            <div class="product-card"
                data-id="4"
                data-category="fruity"
                data-name="Strawberry Matcha"
                data-price="26"
                data-calories="160 kcal"
                data-desc="House-made strawberry puree layered with cold milk and fresh whisked matcha.">

                <div class="product-image">
                    <img src="assets/images/Strawberry-Matcha.jpeg" alt="Strawberry Matcha">
                </div>

                <span class="item-tag fruity-tag">Fruity</span>
                <h3>Strawberry Matcha</h3>
                <p>Sweet strawberry compote layered with creamy milk and matcha.</p>

                <div class="product-bottom">
                    <span>26 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Strawberry Matcha">+</button>
                    </div>
                </div>
            </div>

            <!-- Blueberry Matcha -->
            <div class="product-card"
                data-id="5"
                data-category="fruity"
                data-name="Blueberry Matcha"
                data-price="26"
                data-calories="155 kcal"
                data-desc="Tangy wild blueberry reduction paired with iced milk and earthy matcha.">

                <div class="product-image">
                    <img src="assets/images/Blueberry-Matcha.jpeg" alt="Blueberry Matcha">
                </div>

                <span class="item-tag fruity-tag">Fruity</span>
                <h3>Blueberry Matcha</h3>
                <p>Fresh blueberry glaze swirled with cold milk and ceremonial matcha.</p>

                <div class="product-bottom">
                    <span>26 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Blueberry Matcha">+</button>
                    </div>
                </div>
            </div>

            <!-- Mango Matcha -->
            <div class="product-card"
                data-id="6"
                data-category="fruity"
                data-name="Mango Matcha"
                data-price="27"
                data-calories="165 kcal"
                data-desc="Tropical ripe mango puree topped with chilled milk and rich matcha.">

                <div class="product-image">
                    <img src="assets/images/Mango-Matchaa.jpeg" alt="Mango Matcha">
                </div>

                <span class="item-tag fruity-tag">Fruity</span>
                <h3>Mango Matcha</h3>
                <p>Golden mango nectar layered beneath smooth Japanese matcha.</p>

                <div class="product-bottom">
                    <span>27 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Mango Matcha">+</button>
                    </div>
                </div>
            </div>

            <!-- Iced Spanish Latte -->
            <div class="product-card"
                data-id="7"
                data-category="coffee"
                data-name="Iced Spanish Latte"
                data-price="21"
                data-calories="190 kcal"
                data-desc="Double shot of specialty espresso blended with chilled milk and sweetened condensed milk.">

                <div class="product-image">
                    <img src="assets/images/spanish-latte.jpg" alt="Iced Spanish Latte">
                </div>

                <span class="item-tag coffee-tag">Coffee</span>
                <h3>Iced Spanish Latte</h3>
                <p>Rich double espresso over ice with creamy condensed milk.</p>

                <div class="product-bottom">
                    <span>21 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Iced Spanish Latte">+</button>
                    </div>
                </div>
            </div>

            <!-- Iced Americano -->
            <div class="product-card"
                data-id="8"
                data-category="coffee"
                data-name="Iced Americano"
                data-price="16"
                data-calories="15 kcal"
                data-desc="Crisp double espresso poured over cold filtered water and crystal ice.">

                <div class="product-image">
                    <img src="assets/images/iced-americano.jpg" alt="Iced Americano">
                </div>

                <span class="item-tag coffee-tag">Coffee</span>
                <h3>Iced Americano</h3>
                <p>Smooth specialty espresso diluted with chilled water over ice.</p>

                <div class="product-bottom">
                    <span>16 SAR</span>
                    <div class="card-actions">
                        <button class="details-btn" type="button">Details</button>
                        <button class="add-btn" type="button" data-name="Iced Americano">+</button>
                    </div>
                </div>
            </div>

        </div>

        <p id="no-results" class="no-results hidden">
            No drinks matched your search.
        </p>

    </section>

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