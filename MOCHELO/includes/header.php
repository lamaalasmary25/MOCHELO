
<style>
/* شريط كود الخصم */
.floating-promo {
    position: sticky;
    top: 0;
    z-index: 1000;
    background-color: #F4ECDC;
    color: #404820;
    padding: 8px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;
    font-size: 0.88rem;
    border-bottom: 2px solid #A8A85C;
}

/* زر إغلاق شريط الخصم */
#close-promo-btn {
    background: none;
    border: none;
    color: #806B50;
    font-size: 1.25rem;
    line-height: 1;
    cursor: pointer;
    transition: color 0.2s ease;
}

#close-promo-btn:hover {
    color: #404820;
}
</style>

<!-- Promo Banner -->
<div id="floating-promo" class="floating-promo">
    <span>
        Use code <strong>MOCHELO10</strong> for 10% off your order!
    </span>

    <button type="button" id="close-promo-btn" aria-label="Close promo banner">
        ×
    </button>
</div>

<!-- Header -->
<header class="site-header">
    <div class="header-container">

        <a href="home.php" class="logo">
            <img src="assets/logo.png" alt="MOCHELO Logo">
        </a>

        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="drinks.php">Drinks</a>
            <a href="desserts.php">Desserts</a>
            <a href="matcha-store.php">Matcha Store</a>
            <a href="about-contact.php">About Us</a>
            <a href="cart.php">Cart</a>
        </nav>

    </div>
</header>

<script>
// انتظار تحميل الصفحة
document.addEventListener("DOMContentLoaded", () => {

    // تحديد زر الإغلاق وشريط الخصم
    const closePromoBtn = document.getElementById("close-promo-btn");
    const floatingPromo = document.getElementById("floating-promo");

    // التحقق إذا كان المستخدم أغلق الشريط خلال الجلسة
    if (sessionStorage.getItem("promoClosed") === "true") {
        if (floatingPromo) {
            floatingPromo.style.display = "none";
        }
        return;
    }

    // إغلاق الشريط عند الضغط على X
    if (closePromoBtn && floatingPromo) {
        closePromoBtn.addEventListener("click", () => {

            // إخفاء الشريط
            floatingPromo.style.display = "none";

            // حفظ حالة الإغلاق خلال الجلسة الحالية
            sessionStorage.setItem("promoClosed", "true");
        });
    }

});
</script>
