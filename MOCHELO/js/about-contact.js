javascript
// انتظار تحميل الصفحة
document.addEventListener("DOMContentLoaded", function () {

    // التحقق من نموذج التواصل
    const contactForm = document.querySelector(".contact-form");

    if (contactForm) {
        contactForm.addEventListener("submit", function (event) {

            const email = document.getElementById("email").value.trim();

            // التحقق من صيغة البريد الإلكتروني
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email)) {
                event.preventDefault();
                alert("Please enter a valid email address.");
            }

        });
    }

});