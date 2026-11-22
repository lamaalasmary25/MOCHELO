document.addEventListener("DOMContentLoaded", () => {
    const cartBody = document.getElementById("cart-body");
    const subtotalEl = document.getElementById("subtotal-amount");
    const deliveryFeeEl = document.getElementById("delivery-fee");
    const discountRow = document.getElementById("discount-row");
    const discountAmountEl = document.getElementById("discount-amount");
    const totalEl = document.getElementById("total-amount");

    const promoInput = document.getElementById("promo-code");
    const applyPromoBtn = document.getElementById("apply-promo-btn");
    const promoMsg = document.getElementById("promo-msg");
    const closePromoBtn = document.getElementById("close-promo-btn");

    const proceedBtn = document.getElementById("proceed-checkout-btn");
    const checkoutSection = document.getElementById("checkout-section");
    const checkoutForm = document.getElementById("checkout-form");

    let discountRate = 0;

    // 0. إغلاق شريط كود الخصم الطافي
    if (closePromoBtn) {
        closePromoBtn.addEventListener("click", () => {
            document.getElementById("floating-promo").style.display = "none";
        });
    }

    // 1. دالة تحديث حسابات السلة
    function updateCartTotals() {
        const rows = cartBody.querySelectorAll("tr[data-price]");
        let subtotal = 0;

        rows.forEach((row) => {
            const price = parseFloat(row.getAttribute("data-price"));
            const qty = parseInt(row.querySelector(".item-qty").textContent, 10);
            const rowTotal = price * qty;
            row.querySelector(".item-subtotal").textContent = `${rowTotal} SAR`;
            subtotal += rowTotal;
        });

        const deliveryFee = rows.length > 0 ? 15 : 0;
        const discountAmount = Math.round(subtotal * discountRate * 100) / 100;
        const finalTotal = subtotal + deliveryFee - discountAmount;

        subtotalEl.textContent = subtotal;
        deliveryFeeEl.textContent = deliveryFee;

        if (discountRate > 0 && subtotal > 0) {
            discountRow.classList.remove("hidden");
            discountAmountEl.textContent = discountAmount;
        } else {
            discountRow.classList.add("hidden");
            discountAmountEl.textContent = 0;
        }

        totalEl.textContent = finalTotal;

        if (rows.length === 0) {
            cartBody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:20px;">Your cart is empty.</td></tr>`;
        }
    }

    // 2. أزرار الزيادة والنقصان والحذف
    cartBody.addEventListener("click", (e) => {
        const row = e.target.closest("tr[data-price]");
        if (!row) return;

        const qtySpan = row.querySelector(".item-qty");
        let currentQty = parseInt(qtySpan.textContent, 10);

        if (e.target.classList.contains("plus-btn")) {
            if (currentQty < 20) {
                qtySpan.textContent = currentQty + 1;
                updateCartTotals();
            }
        } else if (e.target.classList.contains("minus-btn")) {
            if (currentQty > 1) {
                qtySpan.textContent = currentQty - 1;
                updateCartTotals();
            }
        } else if (e.target.classList.contains("remove-btn")) {
            row.remove();
            updateCartTotals();
        }
    });

    // 3. تفعيل كود الخصم (اختياري)
    applyPromoBtn.addEventListener("click", () => {
        const code = promoInput.value.trim().toUpperCase();
        if (code === "MOCHELO10") {
            discountRate = 0.10;
            promoMsg.textContent = "Discount code applied! (10% off)";
            promoMsg.className = "promo-msg valid";
        } else if (code === "") {
            discountRate = 0;
            promoMsg.textContent = "Please enter a discount code.";
            promoMsg.className = "promo-msg invalid";
        } else {
            discountRate = 0;
            promoMsg.textContent = "Invalid code. Try MOCHELO10";
            promoMsg.className = "promo-msg invalid";
        }
        updateCartTotals();
    });

    // 4. إظهار قسم Checkout Details عند الضغط على Proceed to Checkout
    proceedBtn.addEventListener("click", () => {
        const rows = cartBody.querySelectorAll("tr[data-price]");
        if (rows.length === 0) {
            alert("Your cart is empty. Please add items first.");
            return;
        }
        checkoutSection.classList.remove("hidden");
        document.getElementById("acc-customer").classList.add("open");
        checkoutSection.scrollIntoView({ behavior: "smooth", block: "start" });
    });

    // 5. فتح وإغلاق المربعات المنسدلة (Accordion)
    const accordionHeaders = document.querySelectorAll(".accordion-header");
    accordionHeaders.forEach((header) => {
        header.addEventListener("click", () => {
            header.parentElement.classList.toggle("open");
        });
    });

    // 6. اختيار عنوان من العناوين المحفوظة (Home أو University)
    const savedAddressBtns = document.querySelectorAll(".saved-address-card");
    const addressInput = document.getElementById("address");
    const addressPreview = document.getElementById("address-preview");

    savedAddressBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            savedAddressBtns.forEach((b) => b.classList.remove("selected"));
            btn.classList.add("selected");
            const chosenAddress = btn.getAttribute("data-address");
            addressInput.value = chosenAddress;
            addressPreview.textContent = `${chosenAddress} - Selected`;
            document.getElementById("address-error").textContent = "";
        });
    });

    // 7. تحديث النص الفرعي لطريقة الدفع
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const paymentPreview = document.getElementById("payment-preview");

    paymentRadios.forEach((radio) => {
        radio.addEventListener("change", () => {
            if (radio.checked) {
                paymentPreview.textContent = radio.value;
                document.getElementById("payment-error").textContent = "";
            }
        });
    });

    // 8. التحقق من صحة النموذج عند تأكيد الطلب (Form Validation)
    checkoutForm.addEventListener("submit", (e) => {
        e.preventDefault();

        const fullName = document.getElementById("full-name").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const email = document.getElementById("email").value.trim();
        const address = addressInput.value.trim();
        const selectedPayment = document.querySelector('input[name="payment_method"]:checked');

        document.getElementById("name-error").textContent = "";
        document.getElementById("phone-error").textContent = "";
        document.getElementById("email-error").textContent = "";
        document.getElementById("address-error").textContent = "";
        document.getElementById("payment-error").textContent = "";
        document.getElementById("order-success").textContent = "";

        let isValid = true;
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phonePattern = /^05\d{8}$/;

        if (fullName === "") {
            document.getElementById("name-error").textContent = "Full name is required.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        }

        if (phone === "") {
            document.getElementById("phone-error").textContent = "Phone number is required.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        } else if (!phonePattern.test(phone)) {
            document.getElementById("phone-error").textContent = "Enter a valid Saudi number (05XXXXXXXX).";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        }

        if (email === "") {
            document.getElementById("email-error").textContent = "Email address is required.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        } else if (!emailPattern.test(email)) {
            document.getElementById("email-error").textContent = "Please enter a valid email address.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        }

        if (address === "") {
            document.getElementById("address-error").textContent = "Delivery address is required.";
            document.getElementById("acc-address").classList.add("open");
            isValid = false;
        }

        if (!selectedPayment) {
            document.getElementById("payment-error").textContent = "Please select a payment method.";
            document.getElementById("acc-payment").classList.add("open");
            isValid = false;
        }

        if (isValid) {
            document.getElementById("customer-preview").textContent = fullName;
            document.getElementById("order-success").textContent =
                `Thank you, ${fullName}! Your MOCHELO order (${totalEl.textContent} SAR via ${selectedPayment.value}) has been placed successfully.`;
        }
    });
});
