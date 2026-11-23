document.addEventListener("DOMContentLoaded", function () {
    const closePromoBtn = document.getElementById("close-promo-btn");
    const floatingPromo = document.getElementById("floating-promo");

    if (closePromoBtn && floatingPromo) {
        closePromoBtn.addEventListener("click", function () {
            floatingPromo.style.display = "none";
        });
    }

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

    const addrCity = document.getElementById("addr-city");
    const addrStreet = document.getElementById("addr-street");
    const addrDistrict = document.getElementById("addr-district");
    const addrPostal = document.getElementById("addr-postal");
    const extraDetails = document.getElementById("extra-address-details");
    const addressInput = document.getElementById("address");
    const addressError = document.getElementById("address-error");
    const addressSavePanel = document.getElementById("address-save-panel");
    const labelChips = document.querySelectorAll(".label-chip");
    const saveAddressBtn = document.getElementById("save-address-btn");
    const savedAddressesWrapper = document.getElementById("saved-addresses-wrapper");
    const savedAddressesList = document.getElementById("saved-addresses-list");
    const headerSelected = document.getElementById("address-header-selected");

    let discountRate = 0;
    let cart = JSON.parse(localStorage.getItem("mocheloCart")) || [];
    let savedAddresses = [];
    let selectedAddressId = null;
    let currentLabel = "Home";

    function saveCart() {
        localStorage.setItem("mocheloCart", JSON.stringify(cart));
    }

    function updateCartTotals() {
        let subtotal = 0;

        cart.forEach(function (product) {
            subtotal += product.price * product.quantity;
        });

        const deliveryFee = cart.length > 0 ? 10 : 0;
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

    cartBody.addEventListener("click", function (event) {
        const row = event.target.closest("tr[data-id]");
        if (!row) return;

        const productId = row.dataset.id;
        const product = cart.find(function (item) {
            return String(item.id) === String(productId);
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
                return String(item.id) !== String(productId);
            });
        }

        saveCart();
        renderCart();
    });

    if (applyPromoBtn) {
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
    }

    if (proceedBtn) {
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
    }

    document.querySelectorAll(".accordion-header").forEach(function (header) {
        header.addEventListener("click", function () {
            header.parentElement.classList.toggle("open");
        });
    });

    const addressInputs = [addrCity, addrStreet, addrDistrict, addrPostal];

    function checkAddressInputs() {
        const allFilled = addressInputs.every(function (input) {
            return input && input.value.trim() !== "";
        });

        if (allFilled) {
            addressSavePanel.classList.remove("hidden");
            if (addressError) addressError.textContent = "";
        } else {
            addressSavePanel.classList.add("hidden");
        }
    }

    addressInputs.forEach(function (input) {
        if (input) {
            input.addEventListener("input", checkAddressInputs);
        }
    });

    labelChips.forEach(function (chip) {
        chip.addEventListener("click", function () {
            labelChips.forEach(function (c) {
                c.classList.remove("selected");
            });
            chip.classList.add("selected");
            currentLabel = chip.dataset.label;
        });
    });

    function syncSelectedAddress() {
        const selected = savedAddresses.find(function (item) {
            return item.id === selectedAddressId;
        });

        if (selected) {
            const fullText = selected.extra
                ? `${selected.label}: ${selected.summary} (${selected.extra})`
                : `${selected.label}: ${selected.summary}`;

            if (headerSelected) headerSelected.textContent = fullText;
            if (addressInput) addressInput.value = fullText;
            if (addressError) addressError.textContent = "";
        } else {
            if (headerSelected) headerSelected.textContent = "Enter or choose a saved address";
            if (addressInput) addressInput.value = "";
        }
    }

    function renderSavedAddresses() {
        if (!savedAddressesList || !savedAddressesWrapper) return;

        savedAddressesList.innerHTML = "";

        if (savedAddresses.length === 0) {
            savedAddressesWrapper.classList.add("hidden");
            syncSelectedAddress();
            return;
        }

        savedAddressesWrapper.classList.remove("hidden");

        savedAddresses.forEach(function (item) {
            const card = document.createElement("div");
            card.className = "saved-addr-item" + (item.id === selectedAddressId ? " active" : "");

            const left = document.createElement("div");
            left.className = "saved-addr-left";

            const checkBox = document.createElement("span");
            checkBox.className = "saved-check-box";
            checkBox.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;

            const textWrap = document.createElement("div");
            textWrap.className = "saved-addr-text";

            const title = document.createElement("h4");
            title.textContent = item.label;

            const details = document.createElement("p");
            details.textContent = item.extra ? `${item.summary} (${item.extra})` : item.summary;

            textWrap.appendChild(title);
            textWrap.appendChild(details);
            left.appendChild(checkBox);
            left.appendChild(textWrap);

            const delBtn = document.createElement("button");
            delBtn.type = "button";
            delBtn.className = "delete-addr-btn";
            delBtn.textContent = "Delete";

            delBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                savedAddresses = savedAddresses.filter(function (addr) {
                    return addr.id !== item.id;
                });
                if (selectedAddressId === item.id) {
                    selectedAddressId = savedAddresses.length > 0 ? savedAddresses[0].id : null;
                }
                renderSavedAddresses();
            });

            card.addEventListener("click", function () {
                selectedAddressId = item.id;
                renderSavedAddresses();
            });

            card.appendChild(left);
            card.appendChild(delBtn);
            savedAddressesList.appendChild(card);
        });

        syncSelectedAddress();
    }

    if (saveAddressBtn) {
        saveAddressBtn.addEventListener("click", function () {
            const city = addrCity.value.trim();
            const street = addrStreet.value.trim();
            const district = addrDistrict.value.trim();
            const postal = addrPostal.value.trim();
            const extra = extraDetails ? extraDetails.value.trim() : "";

            if (!city || !street || !district || !postal) {
                if (addressError) {
                    addressError.textContent = "Please fill in City, Street, District, and Postal Code.";
                }
                return;
            }

            const newAddress = {
                id: Date.now() + Math.random(),
                label: currentLabel,
                summary: `${city} / ${street} / ${district} / ${postal}`,
                extra: extra
            };

            savedAddresses.push(newAddress);
            selectedAddressId = newAddress.id;

            addressInputs.forEach(function (input) {
                if (input) input.value = "";
            });
            if (extraDetails) extraDetails.value = "";
            addressSavePanel.classList.add("hidden");
            if (addressError) addressError.textContent = "";

            renderSavedAddresses();
        });
    }

    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const paymentPreview = document.getElementById("payment-preview");

    paymentRadios.forEach(function (radio) {
        radio.addEventListener("change", function () {
            if (radio.checked) {
                if (paymentPreview) paymentPreview.textContent = radio.value;
                const paymentErr = document.getElementById("payment-error");
                if (paymentErr) paymentErr.textContent = "";
            }
        });
    });

    if (checkoutForm) {
        checkoutForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const fullName = document.getElementById("full-name").value.trim();
            const phone = document.getElementById("phone").value.trim();
            const email = document.getElementById("email").value.trim();
            const address = addressInput ? addressInput.value.trim() : "";

            const selectedPayment = document.querySelector('input[name="payment_method"]:checked');

            const nameError = document.getElementById("name-error");
            const phoneError = document.getElementById("phone-error");
            const emailError = document.getElementById("email-error");
            const paymentError = document.getElementById("payment-error");
            const successMsg = document.getElementById("checkout-message");

            if (nameError) nameError.textContent = "";
            if (phoneError) phoneError.textContent = "";
            if (emailError) emailError.textContent = "";
            if (addressError) addressError.textContent = "";
            if (paymentError) paymentError.textContent = "";
            if (successMsg) successMsg.textContent = "";

            let isValid = true;

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phonePattern = /^05\d{8}$/;

            if (fullName === "") {
                if (nameError) nameError.textContent = "Full name is required.";
                document.getElementById("acc-customer").classList.add("open");
                isValid = false;
            }

            if (phone === "") {
                if (phoneError) phoneError.textContent = "Phone number is required.";
                document.getElementById("acc-customer").classList.add("open");
                isValid = false;
            } else if (!phonePattern.test(phone)) {
                if (phoneError) phoneError.textContent = "Enter a valid Saudi number (05XXXXXXXX).";
                document.getElementById("acc-customer").classList.add("open");
                isValid = false;
            }

            if (email === "") {
                if (emailError) emailError.textContent = "Email address is required.";
                document.getElementById("acc-customer").classList.add("open");
                isValid = false;
            } else if (!emailPattern.test(email)) {
                if (emailError) emailError.textContent = "Please enter a valid email address.";
                document.getElementById("acc-customer").classList.add("open");
                isValid = false;
            }

            if (address === "") {
                if (addressError) addressError.textContent = "Please enter and save a delivery address.";
                document.getElementById("acc-address").classList.add("open");
                isValid = false;
            }

            if (!selectedPayment) {
                if (paymentError) paymentError.textContent = "Please select a payment method.";
                document.getElementById("acc-payment").classList.add("open");
                isValid = false;
            }

            if (cart.length === 0) {
                alert("Your cart is empty.");
                isValid = false;
            }

            if (isValid) {
                const orderTotal = totalEl.textContent;

                if (successMsg) {
                    successMsg.textContent = `Thank you ${fullName}! Your MOCHELO order (${orderTotal} SAR via ${selectedPayment.value}) has been placed successfully.`;
                }

                cart = [];
                discountRate = 0;
                saveCart();
                renderCart();

                if (promoInput) promoInput.value = "";
                if (promoMsg) {
                    promoMsg.textContent = "";
                    promoMsg.className = "promo-msg";
                }

                checkoutForm.reset();
                selectedAddressId = null;
                renderSavedAddresses();

                if (paymentPreview) paymentPreview.textContent = "Apple Pay";
            }
        });
    }

    renderCart();
});
