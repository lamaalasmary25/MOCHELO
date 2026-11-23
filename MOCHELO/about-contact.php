<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us & Contact | MOCHELO</title>

    <!-- ملفات CSS الخارجية -->
    <link rel="stylesheet" href="css/home.css?v=2">
    <link rel="stylesheet" href="css/about-contact.css?v=2">
</head>

<body>

    <!-- استدعاء الهيدر وشريط الخصم -->
    <?php include 'includes/header.php'; ?>

    <!-- ABOUT SECTION -->
    <section class="about-page">

        <div class="about-content">

            <p class="subtitle">OUR STORY</p>

            <h1>About MOCHELO</h1>

            <p>
                Welcome to MOCHELO, where every moment
                is made special with matcha and sweet treats.
            </p>

            <p>
                We created MOCHELO to bring together
                the unique taste of matcha and the joy
                of delicious desserts.
                Our goal is to offer a relaxing experience
                and products that make every visit memorable.
            </p>

        </div>

        <div class="about-image">
            <img src="assets/images/matcha.jpg" alt="Matcha drinks">
        </div>

    </section>

    <!-- OUR MISSION -->
    <section class="mission-section">

        <h2>Our Mission</h2>

        <p>
            Our mission is to provide high-quality matcha,
            delicious desserts, and a welcoming experience
            for everyone who visits MOCHELO.
        </p>

    </section>

    <!-- WHY CHOOSE US -->
    <section class="about-why-us">

        <h2>Why Choose MOCHELO?</h2>

        <div class="about-cards">

            <div class="about-card">
                <h3>Quality</h3>
                <p>
                    We care about the quality of our matcha
                    and ingredients.
                </p>
            </div>

            <div class="about-card">
                <h3>Variety</h3>
                <p>
                    We offer different matcha drinks,
                    desserts, and products.
                </p>
            </div>

            <div class="about-card">
                <h3>Experience</h3>
                <p>
                    We aim to make every visit enjoyable
                    and special.
                </p>
            </div>

        </div>

    </section>

    <!-- CONTACT SECTION -->
    <section class="contact-page">

        <div class="contact-container">

            <!-- CONTACT INFORMATION -->
            <div class="contact-info">

                <p class="subtitle">GET IN TOUCH</p>

                <h1>Contact Us</h1>

                <p>
                    Have a question or suggestion?
                    We would love to hear from you!
                    Feel free to contact us anytime.
                </p>

                <div class="contact-details">

                    <div>
                        <h3>Email</h3>
                        <p>hello@mochelo.com</p>
                    </div>

                    <div>
                        <h3>Instagram</h3>
                        <a href="https://www.instagram.com/"
                            target="_blank"
                            rel="noopener noreferrer">
                            Follow us on Instagram
                        </a>
                    </div>

                </div>

            </div>

            <!-- CONTACT FORM -->
            <form class="contact-form" action="#" method="post">

                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your name"
                    required>

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required>

                <label for="subject">Subject</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    placeholder="Enter the subject"
                    required>

                <label for="message">Message</label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Write your message"
                    required></textarea>

                <!-- تنسيق مباشر Inline CSS -->
                <button type="submit" style="letter-spacing: 1px;">
                    Send Message
                </button>

            </form>

        </div>

    </section>

    <!-- استدعاء الفوتر -->
    <?php include 'includes/footer.php'; ?>

    <!-- ملفات JavaScript الخارجية -->
    <script src="js/home.js"></script>
    <script src="js/about-contact.js"></script>

</body>
</html>
