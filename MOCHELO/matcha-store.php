
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Matcha Store</title>

    <link rel="icon" href="assets/favicon.png">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/matcha-store.css?v=2">

    <script src="js/matcha-store.js" defer></script>
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <!-- القسم الرئيسي -->
        <section class="store-hero">
            <div class="hero-content">
                <p class="hero-subtitle">DISCOVER THE WORLD OF MATCHA</p>
                <h1>Your Matcha Essentials.</h1>
                <p>Premium matcha powder and everything you need to prepare it.</p>
                <a href="#matcha-products" class="shop-btn">Explore Collection</a>
            </div>
        </section>

        <!-- المنتجات -->
        <section class="products-section" id="matcha-products">

            <div class="section-heading">
                <p>OUR COLLECTION</p>
                <h2>Matcha Store</h2>
                <span>Everything you need for your matcha ritual.</span>
            </div>

            <div class="products-grid">

                <!-- المنتج الأول -->
                <div class="product-card">

                    <a href="product-details.php?id=ceremonial" class="product-link">
                        <div class="product-image">
                            <img src="assets/images/ceremonial-matcha.jpg"
                                 alt="Ceremonial Matcha Powder">
                        </div>
                        <h3>Ceremonial Matcha Powder</h3>
                    </a>

                    <p>Premium Japanese matcha with a smooth taste and vibrant green color.</p>

                    <div class="product-bottom">
                        <span>85 SAR</span>
                        <button class="add-btn"
                            data-id="ceremonial"
                            data-name="Ceremonial Matcha Powder"
                            data-price="85"
                            data-image="assets/images/ceremonial-matcha.jpg"
                            data-category="Matcha Powder">+</button>
                    </div>
                </div>

                <!-- المنتج الثاني -->
                <div class="product-card">

                    <a href="product-details.php?id=culinary" class="product-link">
                        <div class="product-image">
                            <img src="assets/images/culinary-matcha.jpg"
                                 alt="Culinary Matcha Powder">
                        </div>
                        <h3>Culinary Matcha Powder</h3>
                    </a>

                    <p>Versatile matcha powder, perfect for baking and everyday recipes.</p>

                    <div class="product-bottom">
                        <span>55 SAR</span>
                        <button class="add-btn"
                            data-id="culinary"
                            data-name="Culinary Matcha Powder"
                            data-price="55"
                            data-image="assets/images/culinary-matcha.jpg"
                            data-category="Matcha Powder">+</button>
                    </div>
                </div>

                <!-- المنتج الثالث -->
                <div class="product-card">

                    <a href="product-details.php?id=whisk" class="product-link">
                        <div class="product-image">
                            <img src="assets/images/bamboo-whisk.jpg"
                                 alt="Bamboo Matcha Whisk">
                        </div>
                        <h3>Bamboo Whisk</h3>
                    </a>

                    <p>Traditional bamboo whisk for preparing smooth and frothy matcha.</p>

                    <div class="product-bottom">
                        <span>45 SAR</span>
                        <button class="add-btn"
                            data-id="whisk"
                            data-name="Bamboo Whisk"
                            data-price="45"
                            data-image="assets/images/bamboo-whisk.jpg"
                            data-category="Matcha Tools">+</button>
                    </div>
                </div>

                <!-- المنتج الرابع -->
                <div class="product-card">

                    <a href="product-details.php?id=bowl" class="product-link">
                        <div class="product-image">
                            <img src="assets/images/matcha-bowl.jpg"
                                 alt="Ceramic Matcha Bowl">
                        </div>
                        <h3>Matcha Bowl</h3>
                    </a>

                    <p>A beautiful ceramic bowl designed for your daily matcha preparation.</p>

                    <div class="product-bottom">
                        <span>60 SAR</span>
                        <button class="add-btn"
                            data-id="bowl"
                            data-name="Matcha Bowl"
                            data-price="60"
                            data-image="assets/images/matcha-bowl.jpg"
                            data-category="Matcha Tools">+</button>
                    </div>
                </div>

                <!-- المنتج الخامس -->
                <div class="product-card">

                    <a href="product-details.php?id=scoop" class="product-link">
                        <div class="product-image">
                            <img src="assets/images/bamboo-scoop.jpg"
                                 alt="Bamboo Matcha Scoop">
                        </div>
                        <h3>Bamboo Scoop</h3>
                    </a>

                    <p>A traditional bamboo scoop for measuring the perfect amount of matcha.</p>

                    <div class="product-bottom">
                        <span>20 SAR</span>
                        <button class="add-btn"
                            data-id="scoop"
                            data-name="Bamboo Scoop"
                            data-price="20"
                            data-image="assets/images/bamboo-scoop.jpg"
                            data-category="Matcha Tools">+</button>
                    </div>
                </div>

                <!-- المنتج السادس -->
                <div class="product-card">

                    <a href="product-details.php?id=starter-kit" class="product-link">
                        <div class="product-image">
                            <img src="assets/images/matcha-starter-kit.jpg"
                                 alt="Matcha Starter Kit">
                        </div>
                        <h3>Matcha Starter Kit</h3>
                    </a>

                    <p>A complete starter set with essential tools for making matcha at home.</p>

                    <div class="product-bottom">
                        <span>120 SAR</span>
                        <button class="add-btn"
                            data-id="starter-kit"
                            data-name="Matcha Starter Kit"
                            data-price="120"
                            data-image="assets/images/matcha-starter-kit.jpg"
                            data-category="Matcha Set">+</button>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>

