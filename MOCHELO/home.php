<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Home</title>

    <link rel="icon" href="assets/favicon.png">

    <link rel="stylesheet" href="css/home.css?v=2">

    <script src="js/home.js?v=10" defer></script>

    <style>
    h1 {
        font-size: 40px;
        line-height: 1.2;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        h1 {
            font-size: 32px;
        }
    }

    @media (max-width: 480px) {
        h1 {
            font-size: 28px;
        }
    }
</style>
</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <section class="hero">
            <div class="hero-content">

                <p class="subtitle">A LITTLE MOMENT OF JOY</p>

                <h1>Welcome to MOCHELO</h1>

                <p>
                    Discover the beautiful world of matcha,
                    delicious desserts, and everything you
                    need to enjoy your matcha moments.
                </p>

                <a href="drinks.php" class="main-btn">
                    Explore Our Drinks
                </a>

            </div>

            <div class="hero-image">
                <img
                    id="hero-slideshow"
                    src="assets/images/matcha.png"
                    alt="MOCHELO Matcha">
            </div>
        </section>

        <section class="intro">

            <p class="section-label">WELCOME TO OUR WORLD</p>

            <h2>A Taste of Happiness</h2>

            <p>
                At MOCHELO, we bring together premium matcha,
                delicious desserts, and carefully selected
                matcha tools to make every moment special.
            </p>

        </section>

        <section class="categories">

            <h2>Discover MOCHELO</h2>

            <p class="section-description">
                Everything you need for your perfect matcha moment.
            </p>

            <div class="category-container">

                <div class="category-card">

                    <a href="drinks.php">
                        <img src="assets/images/matcha.png" alt="Matcha Drinks">
                    </a>

                    <h3>Drinks</h3>

                    <p>Explore our delicious matcha drinks.</p>

                    <a href="drinks.php" class="text-link">
                        Discover More
                    </a>

                </div>

                <div class="category-card">

                    <a href="desserts.php">
                        <img src="assets/images/desserts.png" alt="Delicious Desserts">
                    </a>

                    <h3>Desserts</h3>

                    <p>Sweet treats made for your happy moments.</p>

                    <a href="desserts.php" class="text-link">
                        Discover More
                    </a>

                </div>

                <div class="category-card">

                    <a href="matcha-store.php">
                        <img src="assets/images/matcha-tools.png" alt="Matcha Powder and Tools">
                    </a>

                    <h3>Matcha Store</h3>

                    <p>Discover matcha powder and preparation tools.</p>

                    <a href="matcha-store.php" class="text-link">
                        Shop Now
                    </a>

                </div>

            </div>

        </section>

        <section class="video-section">

            <p class="section-label">GET TO KNOW US</p>

            <h2>Our Little World</h2>

            <p>
                Discover the MOCHELO matcha experience.
            </p>

            <div class="video-container">

                <video autoplay muted loop playsinline
                    poster="assets/images/video-cover.png">

                    <source src="assets/mochelo-intro.mp4" type="video/mp4">

                    Your browser does not support video playback.

                </video>

            </div>

        </section>

        <section class="why-us">

            <div class="list-box">

                <h3>Why Choose MOCHELO?</h3>

                <ul>
                    <li>Fresh and delicious ingredients</li>
                    <li>A variety of drinks and desserts</li>
                    <li>Carefully prepared for every customer</li>
                    <li>A cozy and enjoyable experience</li>
                </ul>

            </div>

            <div class="list-box">

                <h3>How to Enjoy MOCHELO</h3>

                <ol>
                    <li>Explore our menu</li>
                    <li>Choose your favorite drink or dessert</li>
                    <li>Place your order</li>
                    <li>Enjoy your MOCHELO moment!</li>
                </ol>

            </div>

        </section>

    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

</body>

</html>
