<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- عنوان الصفحة -->
    <title>MOCHELO | Home</title>

    <!-- أيقونة الموقع -->
    <link rel="icon" href="assets/favicon.png">

    <!-- ملف تنسيق الصفحة الرئيسية -->
    <link rel="stylesheet" href="css/home.css?v=2">

    <!-- ملف تنسيق شريط الخصم -->
    <link rel="stylesheet" href="css/promo.css">

    <!-- ملف جافاسكربت الصفحة الرئيسية -->
    <script src="js/home.js" defer></script>

    <!-- ملف جافاسكربت شريط الخصم -->
    <script src="js/promo.js" defer></script>

</head>

<body>

    <!-- استدعاء الهيدر وشريط الخصم من ملف الهيدر المشترك -->
    <?php include 'includes/header.php'; ?>

    <main>

        <!-- القسم الرئيسي: الترحيب بالمستخدم -->
        <section class="hero">

            <div class="hero-content">

                <p class="subtitle">A LITTLE MOMENT OF JOY</p>

                <h1>Welcome to MOCHELO</h1>

                <p>
                    Discover the beautiful world of matcha,
                    delicious desserts, and everything you
                    need to enjoy your matcha moments.
                </p>

                <!-- زر الانتقال إلى صفحة المشروبات -->
                <a href="drinks.php" class="main-btn">
                    Explore Our Drinks
                </a>

            </div>

            <!-- صورة القسم الرئيسي -->
            <div class="hero-image">

                <img id="hero-slideshow" src="assets/images/hero.jpg" alt="MOCHELO Matcha">

            </div>

        </section>


        <!-- قسم التعريف بالمقهى -->
        <section class="intro">

            <p class="section-label">WELCOME TO OUR WORLD</p>

            <h2>A Taste of Happiness</h2>

            <p>
                At MOCHELO, we bring together premium matcha,
                delicious desserts, and carefully selected
                matcha tools to make every moment special.
            </p>

        </section>


        <!-- قسم التصنيفات الرئيسية -->
        <section class="categories">

            <h2>Discover MOCHELO</h2>

            <p class="section-description">
                Everything you need for your perfect matcha moment.
            </p>

            <div class="category-container">

                <!-- تصنيف المشروبات -->
                <div class="category-card">

                    <a href="drinks.php">
                        <img src="assets/images/matcha.jpg" alt="Matcha Drinks">
                    </a>

                    <h3>Drinks</h3>

                    <p>Explore our delicious matcha drinks.</p>

                    <!-- رابط صفحة المشروبات -->
                    <a href="drinks.php" class="text-link">
                        Discover More
                    </a>

                </div>


                <!-- تصنيف الحلويات -->
                <div class="category-card">

                    <a href="desserts.php">
                        <img src="assets/images/desserts.jpg" alt="Delicious Desserts">
                    </a>

                    <h3>Desserts</h3>

                    <p>Sweet treats made for your happy moments.</p>

                    <!-- رابط صفحة الحلويات -->
                    <a href="desserts.php" class="text-link">
                        Discover More
                    </a>

                </div>


                <!-- تصنيف متجر الماتشا -->
                <div class="category-card">

                    <a href="matcha-store.php">
                        <img src="assets/images/matcha-tools.jpg" alt="Matcha Powder and Tools">
                    </a>

                    <h3>Matcha Store</h3>

                    <p>Discover matcha powder and preparation tools.</p>

                    <!-- رابط متجر الماتشا -->
                    <a href="matcha-store.php" class="text-link">
                        Shop Now
                    </a>

                </div>

            </div>

        </section>


        <!-- قسم الفيديو التعريفي بالمقهى -->
        <section class="video-section">

            <p class="section-label">GET TO KNOW US</p>

            <h2>Our Little World</h2>

            <p>
                Discover the MOCHELO matcha experience.
            </p>

            <!-- عرض الفيديو التعريفي -->
            <div class="video-container">

                <video autoplay muted loop playsinline poster="assets/images/video-cover.jpg">

                    <source src="assets/mochelo-intro.mp4" type="video/mp4">

                    Your browser does not support video playback.

                </video>

            </div>

        </section>


        <!-- قسم مميزات المقهى وطريقة الاستمتاع بالخدمة -->
        <section class="why-us">

            <!-- مميزات MOCHELO -->
            <div class="list-box">

                <h3>Why Choose MOCHELO?</h3>

                <ul>
                    <li>Fresh and delicious ingredients</li>
                    <li>A variety of drinks and desserts</li>
                    <li>Carefully prepared for every customer</li>
                    <li>A cozy and enjoyable experience</li>
                </ul>

            </div>

            <!-- خطوات الاستمتاع بتجربة MOCHELO -->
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

    <!-- استدعاء الفوتر من ملف الفوتر المشترك -->
    <?php include 'includes/footer.php'; ?>

</body>

</html>
