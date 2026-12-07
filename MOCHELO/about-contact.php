
<?php
// استدعاء ملف الاتصال بقاعدة البيانات
require_once __DIR__ . '/includes/db.php';

// التحقق من وجود علامة نجاح الإرسال في رابط الصفحة
$success = isset($_GET['sent']);

// متغير لتخزين رسالة الخطأ
$error = '';

// متغيرات لتخزين بيانات نموذج التواصل
$name = '';
$email = '';
$subject = '';
$message = '';

// التحقق من أن المستخدم أرسل النموذج باستخدام POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // استقبال البيانات وإزالة المسافات الزائدة
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // التأكد من أن جميع الحقول تمت تعبئتها
    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        $error = 'Please fill in all fields.';

    // التحقق من صحة صيغة البريد الإلكتروني
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } else {

        try {
            // تجهيز أمر SQL لإضافة رسالة المستخدم إلى قاعدة البيانات
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)
            ");

            // تنفيذ أمر الإضافة وإرسال بيانات المستخدم
            $stmt->execute([
                $name,
                $email,
                $subject,
                $message
            ]);

            // إعادة توجيه المستخدم إلى الصفحة بعد نجاح الإرسال
            header("Location: about-contact.php?sent=1#contact");
            exit;

        } catch (PDOException $e) {
            // عرض رسالة خطأ إذا حدثت مشكلة أثناء الحفظ
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- تحديد ترميز الصفحة ودعم الشاشات المختلفة -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- عنوان الصفحة الذي يظهر في المتصفح -->
    <title>About Us & Contact | MOCHELO</title>

    <!-- إضافة أيقونة الموقع -->
    <link rel="icon" href="assets/favicon.png">

    <!-- ربط ملفات التنسيق -->
    <link rel="stylesheet" href="css/home.css?v=2">
    <link rel="stylesheet" href="css/about-contact.css?v=3">
</head>

<body>

    <!-- استدعاء الهيدر المشترك في صفحات الموقع -->
    <?php include __DIR__ . '/includes/header.php'; ?>

    <main>

        <!-- قسم التعريف بالموقع -->
        <section class="about-page">

            <div class="about-content">

                <!-- عنوان فرعي لقصة الموقع -->
                <p class="subtitle">OUR STORY</p>

                <!-- العنوان الرئيسي لقسم About -->
                <h1>About MOCHELO</h1>

                <!-- نبذة تعريفية عن الموقع -->
                <p>
                    Welcome to MOCHELO, where every moment
                    is made special with matcha and sweet treats.
                </p>

                <!-- توضيح فكرة إنشاء الموقع والهدف منه -->
                <p>
                    We created MOCHELO to bring together
                    the unique taste of matcha and the joy
                    of delicious desserts.
                    Our goal is to offer a relaxing experience
                    and products that make every visit memorable.
                </p>

            </div>

            <!-- صورة تعبر عن منتجات الموقع -->
            <div class="about-image">
                <img src="assets/images/matcha.png" alt="Matcha drinks">
            </div>

        </section>


        <!-- قسم رسالة الموقع وأهدافه -->
        <section class="mission-section">

            <h2>Our Mission</h2>

            <p>
                Our mission is to provide high-quality matcha,
                delicious desserts, and a welcoming experience
                for everyone who visits MOCHELO.
            </p>

        </section>


        <!-- قسم مميزات الموقع وأسباب اختياره -->
        <section class="about-why-us">

            <h2>Why Choose MOCHELO?</h2>

            <div class="about-cards">

                <!-- الميزة الأولى: جودة المنتجات -->
                <div class="about-card">
                    <h3>Quality</h3>
                    <p>
                        We care about the quality of our matcha
                        and ingredients.
                    </p>
                </div>

                <!-- الميزة الثانية: تنوع المنتجات -->
                <div class="about-card">
                    <h3>Variety</h3>
                    <p>
                        We offer different matcha drinks,
                        desserts, and products.
                    </p>
                </div>

                <!-- الميزة الثالثة: تجربة العملاء -->
                <div class="about-card">
                    <h3>Experience</h3>
                    <p>
                        We aim to make every visit enjoyable
                        and special.
                    </p>
                </div>

            </div>

        </section>


        <!-- قسم معلومات التواصل ونموذج إرسال الرسائل -->
        <section class="contact-page" id="contact">

            <div class="contact-container">

                <!-- عرض معلومات التواصل الخاصة بالموقع -->
                <div class="contact-info">

                    <p class="subtitle">GET IN TOUCH</p>
                    <h2>Contact Us</h2>

                    <p>
                        Have a question or suggestion?
                        We would love to hear from you!
                        Feel free to contact us anytime.
                    </p>

                    <div class="contact-details">

                        <!-- البريد الإلكتروني للموقع -->
                        <div>
                            <h3>Email</h3>
                            <p>hello@mochelo.com</p>
                        </div>

                        <!-- رابط حساب إنستغرام -->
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


                <!-- نموذج استقبال رسائل المستخدمين -->
                <form class="contact-form" action="" method="post">

                    <!-- عرض رسالة النجاح بعد إرسال النموذج -->
                    <?php if ($success): ?>

                        <p class="success-message">
                            Your message has been sent successfully!
                        </p>

                    <!-- عرض رسالة الخطأ إذا لم يتم إرسال البيانات -->
                    <?php elseif ($error): ?>

                        <p class="error-message">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    <?php endif; ?>


                    <!-- حقل إدخال اسم المستخدم -->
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


                    <!-- حقل إدخال البريد الإلكتروني -->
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


                    <!-- حقل إدخال عنوان الرسالة -->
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


                    <!-- حقل كتابة نص الرسالة -->
                    <label for="message">Message</label>

                    <textarea
                        id="message"
                        name="message"
                        placeholder="Write your message"
                        required
                    ><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>


                    <!-- زر إرسال الرسالة -->
                    <button type="submit" style="letter-spacing: 1px;">
                        Send Message
                    </button>

                </form>

            </div>

        </section>

    </main>


    <!-- استدعاء الفوتر المشترك في صفحات الموقع -->
    <?php include __DIR__ . '/includes/footer.php'; ?>


    <!-- ربط ملف JavaScript الخاص بالصفحة الرئيسية -->
    <script src="js/home.js?v=10" defer></script>

    <!-- ربط ملف JavaScript الخاص بصفحة About وContact -->
    <script src="js/about-contact.js?v=2" defer></script>

</body>
</html>

