
<?php
require_once __DIR__ . '/includes/db.php';

$success = isset($_GET['sent']);
$error = '';

$name = '';
$email = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        $error = 'Please fill in all fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } else {

        try {
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $email,
                $subject,
                $message
            ]);

            header("Location: about-contact.php?sent=1#contact");
            exit;

        } catch (PDOException $e) {
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us & Contact | MOCHELO</title>

    <link rel="icon" href="assets/favicon.png">

    <link rel="stylesheet" href="css/home.css?v=2">
    <link rel="stylesheet" href="css/about-contact.css?v=3">

</head>

<body>

    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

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
                <img src="assets/images/matcha.png" alt="Matcha drinks">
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
        <section class="contact-page" id="contact">

            <div class="contact-container">

                <!-- CONTACT INFORMATION -->
                <div class="contact-info">

                    <p class="subtitle">GET IN TOUCH</p>

                    <h2>Contact Us</h2>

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
                <form class="contact-form" action="" method="post">

                    <?php if ($success): ?>

                        <p class="success-message">
                            Your message has been sent successfully!
                        </p>

                    <?php elseif ($error): ?>

                        <p class="error-message">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    <?php endif; ?>


                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your name"
                        value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                        maxlength="100"
                        required
                    >


                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        maxlength="255"
                        required
                    >


                    <label for="subject">Subject</label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        placeholder="Enter the subject"
                        value="<?= htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') ?>"
                        maxlength="200"
                        required
                    >


                    <label for="message">Message</label>

                    <textarea
                        id="message"
                        name="message"
                        placeholder="Write your message"
                        required><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>


                    <button type="submit" style="letter-spacing: 1px;">
                        Send Message
                    </button>

                </form>

            </div>

        </section>

    </main>


    <!-- SHARED FOOTER -->
    <?php include __DIR__ . '/includes/footer.php'; ?>


    <!-- JAVASCRIPT -->
    <script src="js/home.js?v=10" defer></script>
    <script src="js/about-contact.js?v=2" defer></script>

</body>
</html>
