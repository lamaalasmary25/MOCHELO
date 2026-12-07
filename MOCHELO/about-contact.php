

// انتظار تحميل جميع عناصر الصفحة قبل تنفيذ JavaScript
document.addEventListener("DOMContentLoaded", function () {

    // البحث عن نموذج التواصل في الصفحة
    const contactForm = document.querySelector(".contact-form");

    // التأكد من وجود نموذج التواصل قبل التعامل معه
    if (contactForm) {

        // تنفيذ هذا الكود عند ضغط المستخدم على زر إرسال الرسالة
        contactForm.addEventListener("submit", function (event) {

            // الحصول على حقل البريد الإلكتروني
            const emailInput = document.getElementById("email");

            // أخذ البريد الإلكتروني وإزالة المسافات الزائدة
            const email = emailInput.value.trim();

            // تحديد النمط الصحيح لصيغة البريد الإلكتروني
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            // التحقق من أن البريد الإلكتروني مكتوب بصيغة صحيحة
            if (!emailPattern.test(email)) {

                // إيقاف إرسال النموذج إذا كان البريد غير صحيح
                event.preventDefault();

                // إظهار رسالة تنبيه للمستخدم
                alert("Please enter a valid email address.");

                // إعادة المؤشر إلى حقل البريد الإلكتروني
                emailInput.focus();

                return;
            }
        });
    }

    // البحث عن رسالة نجاح إرسال النموذج
    const successMessage = document.querySelector(".success-message");

    // التأكد من ظهور رسالة النجاح بعد إرسال البيانات
    if (successMessage) {

        // تحريك الصفحة تلقائياً إلى مكان رسالة النجاح
        successMessage.scrollIntoView({
            behavior: "smooth", // جعل التمرير سلساً
            block: "center"     // وضع الرسالة في منتصف الشاشة
        });
    }
});
