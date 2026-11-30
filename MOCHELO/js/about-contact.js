
// انتظار تحميل الصفحة
document.addEventListener("DOMContentLoaded", function () {

    // التحقق من نموذج التواصل
    const contactForm = document.querySelector(".contact-form");

    if (contactForm) {

        contactForm.addEventListener("submit", function (event) {

            const emailInput = document.getElementById("email");
            const email = emailInput.value.trim();

            // التحقق من صيغة البريد الإلكتروني
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email)) {
                event.preventDefault();
                alert("Please enter a valid email address.");
                emailInput.focus();
                return;
            }

        });

    }

    // البقاء عند نموذج التواصل بعد نجاح الإرسال
    const successMessage = document.querySelector(".success-message");

    if (successMessage) {
        successMessage.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });
    }

});
