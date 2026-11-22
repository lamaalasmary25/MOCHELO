
document.addEventListener("DOMContentLoaded", function () {

    // عناصر السلة
    const cartBody = document.getElementById("cart-body");
    const subtotalEl = document.getElementById("subtotal-amount");
    const deliveryFeeEl = document.getElementById("delivery-fee");
    const discountRow = document.getElementById("discount-row");
    const discountAmountEl = document.getElementById("discount-amount");
    const totalEl = document.getElementById("total-amount");

    const promoInput = document.getElementById("promo-code");
    const applyPromoBtn = document.getElementById("apply-promo-btn");
    const promoMsg = document.getElementById("promo-msg");

    const proceedBtn = document.getElementById("proceed-checkout-btn");
    const checkoutSection = document.getElementById("checkout-section");
    const checkoutForm = document.getElementById("checkout-form");

    let discountRate = 0;

    // قراءة المنتجات المحفوظة
    let cart = JSON.parse(localStorage.getItem("mocheloCart")) || [];

    // حفظ السلة
    function saveCart() {
        localStorage.setItem("mocheloCart", JSON.stringify(cart));
    }

    // عرض المنتجات داخل الجدول
    function renderCart() {

        cartBody.innerHTML = "";

        if (cart.length === 0) {
            cartBody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-cart">
                        Your cart is empty.
                    </td>
                </tr>
            `;

            updateCartTotals();
            return;
        }

        cart.forEach(function (product) {

            const row = document.createElement("tr");
            row.dataset.id = product.id;

            row.innerHTML = `
               <td class="cart-product">
    <span>${product.name}</span>
</td>

                <td>${product.category}</td>

                <td class="item-price">${product.price}</td>

                <td>
                    <div class="qty-control">
                        <button type="button" class="qty-btn minus-btn">−</button>
                        <span class="item-qty">${product.quantity}</span>
                        <button type="button" class="qty-btn plus-btn">+</button>
                    </div>
                </td>

                <td class="item-subtotal">
                    ${product.price * product.quantity} SAR
                </td>

                <td>
                    <button type="button" class="remove-btn">Remove</button>
                </td>
            `;

            cartBody.appendChild(row);
        });

        updateCartTotals();
    }

    // حساب المجموع
    function updateCartTotals() {

        let subtotal = 0;

        cart.forEach(function (product) {
            subtotal += product.price * product.quantity;
        });

        const deliveryFee = cart.length > 0 ? 15 : 0;
        const discountAmount = Math.round(subtotal * discountRate * 100) / 100;
        const finalTotal = subtotal + deliveryFee - discountAmount;

        subtotalEl.textContent = subtotal.toFixed(2);
        deliveryFeeEl.textContent = deliveryFee.toFixed(2);

        if (discountRate > 0 && subtotal > 0) {
            discountRow.classList.remove("hidden");
            discountAmountEl.textContent = discountAmount.toFixed(2);
        } else {
            discountRow.classList.add("hidden");
            discountAmountEl.textContent = "0";
        }

        totalEl.textContent = finalTotal.toFixed(2);
    }

    // الزيادة والنقصان والحذف
    cartBody.addEventListener("click", function (event) {

        const row = event.target.closest("tr[data-id]");

        if (!row) return;

        const productId = row.dataset.id;
        const product = cart.find(function (item) {
            return item.id === productId;
        });

        if (!product) return;

        if (event.target.classList.contains("plus-btn")) {

            if (product.quantity < 20) {
                product.quantity += 1;
            }

        } else if (event.target.classList.contains("minus-btn")) {

            if (product.quantity > 1) {
                product.quantity -= 1;
            }

        } else if (event.target.classList.contains("remove-btn")) {

            cart = cart.filter(function (item) {
                return item.id !== productId;
            });

        }

        saveCart();
        renderCart();
    });

    // تطبيق كود الخصم
    applyPromoBtn.addEventListener("click", function () {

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

    // إظهار قسم إتمام الطلب
    proceedBtn.addEventListener("click", function () {

        if (cart.length === 0) {
            alert("Your cart is empty. Please add items first.");
            return;
        }

        checkoutSection.classList.remove("hidden");
        document.getElementById("acc-customer").classList.add("open");

        checkoutSection.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    });

    // فتح وإغلاق الأقسام
    document.querySelectorAll(".accordion-header").forEach(function (header) {

        header.addEventListener("click", function () {
            header.parentElement.classList.toggle("open");
        });

    });

    // اختيار عنوان محفوظ
    const savedAddressBtns = document.querySelectorAll(".saved-address-card");
    const addressInput = document.getElementById("address");
    const addressPreview = document.getElementById("address-preview");

    savedAddressBtns.forEach(function (btn) {

        btn.addEventListener("click", function () {

            savedAddressBtns.forEach(function (button) {
                button.classList.remove("selected");
            });

            btn.classList.add("selected");

            const chosenAddress = btn.dataset.address;

            addressInput.value = chosenAddress;
            addressPreview.textContent = chosenAddress + " - Selected";

            document.getElementById("address-error").textContent = "";
        });

    });

    // تحديث طريقة الدفع
    const paymentRadios = document.querySelectorAll(
        'input[name="payment_method"]'
    );

    const paymentPreview = document.getElementById("payment-preview");

    paymentRadios.forEach(function (radio) {

        radio.addEventListener("change", function () {

            if (radio.checked) {
                paymentPreview.textContent = radio.value;
                document.getElementById("payment-error").textContent = "";
            }

        });

    });

    // التحقق من بيانات الطلب
    checkoutForm.addEventListener("submit", function (event) {

        event.preventDefault();

        const fullName = document.getElementById("full-name").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const email = document.getElementById("email").value.trim();
        const address = addressInput.value.trim();

        const selectedPayment = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        const nameError = document.getElementById("name-error");
        const phoneError = document.getElementById("phone-error");
        const emailError = document.getElementById("email-error");
        const addressError = document.getElementById("address-error");
        const paymentError = document.getElementById("payment-error");
        const successMsg = document.getElementById("order-success");

        nameError.textContent = "";
        phoneError.textContent = "";
        emailError.textContent = "";
        addressError.textContent = "";
        paymentError.textContent = "";
        successMsg.textContent = "";

        let isValid = true;

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const phonePattern = /^05\d{8}$/;

        if (fullName === "") {
            nameError.textContent = "Full name is required.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        }

        if (phone === "") {
            phoneError.textContent = "Phone number is required.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        } else if (!phonePattern.test(phone)) {
            phoneError.textContent = "Enter a valid Saudi number (05XXXXXXXX).";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        }

        if (email === "") {
            emailError.textContent = "Email address is required.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        } else if (!emailPattern.test(email)) {
            emailError.textContent = "Please enter a valid email address.";
            document.getElementById("acc-customer").classList.add("open");
            isValid = false;
        }

        if (address === "") {
            addressError.textContent = "Delivery address is required.";
            document.getElementById("acc-address").classList.add("open");
            isValid = false;
        }

        if (!selectedPayment) {
            paymentError.textContent = "Please select a payment method.";
            document.getElementById("acc-payment").classList.add("open");
            isValid = false;
        }

        if (cart.length === 0) {
            alert("Your cart is empty.");
            isValid = false;
        }

        if (isValid) {

            document.getElementById("customer-preview").textContent = fullName;

            successMsg.textContent =
                `Thank you, ${fullName}! Your MOCHELO order (${totalEl.textContent} SAR via ${selectedPayment.value}) has been placed successfully.`;

            // تفريغ السلة بعد إتمام الطلب التجريبي
            cart = [];
            saveCart();
            renderCart();

            checkoutForm.reset();
        }

    });

    // عرض السلة عند فتح الصفحة
    renderCart();

});
