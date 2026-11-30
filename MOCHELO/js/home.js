
document.addEventListener("DOMContentLoaded", () => {

    // إغلاق شريط الخصم
    const closePromoBtn = document.getElementById("close-promo-btn");
    const promo = document.getElementById("floating-promo");

    if (closePromoBtn && promo) {
        closePromoBtn.addEventListener("click", () => {
            promo.style.display = "none";
        });
    }

    // تحديد الصفحة الحالية
    const currentPage = window.location.pathname.split("/").pop();

    document.querySelectorAll(".navbar a").forEach(link => {
        if (link.getAttribute("href") === currentPage) {
            link.classList.add("active");
        }
    });

    // تحريك صور الصفحة الرئيسية
    const heroImage = document.getElementById("hero-slideshow");

    if (heroImage) {
        const images = [
            "assets/images/matcha.png",
            "assets/images/desserts.png",
            "assets/images/matcha-tools.png"
        ];

        let index = 0;

        setInterval(() => {
            index = (index + 1) % images.length;
            heroImage.src = images[index];
        }, 4000);
    }

});
