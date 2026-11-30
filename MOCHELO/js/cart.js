
document.addEventListener("DOMContentLoaded", function () {

    // =========================
    // CART ELEMENTS
    // =========================

    const cartBody = document.getElementById("cart-body");
    const subtotalEl = document.getElementById("subtotal-amount");
    const deliveryFeeEl = document.getElementById("delivery-fee");
    const discountRow = document.getElementById("discount-row");
    const discountAmountEl = document.getElementById("discount-amount");
    const totalEl = document.getElementById("total-amount");
    const cartCounter = document.getElementById("cart-count");

    // Promo elements
    const promoInput = document.getElementById("promo-code");
    const applyPromoBtn = document.getElementById("apply-promo-btn");
    const promoMsg = document.getElementById("promo-msg");

    // Checkout elements
    const proceedBtn = document.getElementById("proceed-checkout-btn");
    const checkoutSection = document.getElementById("checkout-section");
    const checkoutForm = document.getElementById("checkout-form");
    const successMsg = document.getElementById("checkout-message");

    // Customer elements
    const nameInput = document.getElementById("full-name");
    const phoneInput = document.getElementById("phone");
    const emailInput = document.getElementById("email");
    const notesInput = document.getElementById("order-notes");

    // Address elements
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

    // Error elements
    const nameError = document.getElementById("name-error");
    const phoneError = document.getElementById("phone-error");
    const emailError = document.getElementById("email-error");
    const paymentError = document.getElementById("payment-error");

    // Payment elements
    const paymentRadios = document.querySelectorAll(
        'input[name="payment_method"]'
    );
    const paymentPreview = document.getElementById("payment-preview");

    // =========================
    // STATE
    // =========================

    let cart = getCart();
    let discountRate = 0;
    let appliedPromo = "";
    let selectedAddressId = null;
    let currentLabel = "Home";
    let savedAddresses = getSavedAddresses();

    // =========================
    // LOCAL STORAGE
    // =========================

    function readStorage(key, fallback) {
        try {
            const value = JSON.parse(localStorage.getItem(key));
            return value === null ? fallback : value;
        } catch (error) {
            return fallback;
        }
    }

    function getCart() {
        const data = readStorage("mocheloCart", []);

        if (!Array.isArray(data)) {
            return [];
        }

        return data
            .filter(item =>
                item &&
                item.id !== undefined &&
                Number.isFinite(Number(item.price)) &&
                Number(item.quantity) > 0
            )
            .map(item => ({
                id: String(item.id),
                name: String(item.name || ""),
                price: Math.max(0, Number(item.price) || 0),
                image: String(item.image || ""),
                category: String(item.category || ""),
                quantity: Math.min(
                    20,
                    Math.max(1, Math.floor(Number(item.quantity) || 1))
                )
            }));
    }

    function getSavedAddresses() {
        const data = readStorage("mocheloAddresses", []);

        if (!Array.isArray(data)) {
            return [];
        }

        return data.filter(item =>
            item &&
            item.id !== undefined &&
            item.summary
        );
    }

    function saveCart() {
        try {
            localStorage.setItem("mocheloCart", JSON.stringify(cart));
            return true;
        } catch (error) {
            console.error("Unable to save cart:", error);
            return false;
        }
    }

    function saveAddresses() {
        try {
            localStorage.setItem(
                "mocheloAddresses",
                JSON.stringify(savedAddresses)
            );
            return true;
        } catch (error) {
            console.error("Unable to save addresses:", error);
            return false;
        }
    }

    // =========================
    // CART COUNTER
    // =========================

    function updateCartCounter() {
        const count = cart.reduce(
            (total, item) => total + item.quantity,
            0
        );

        if (cartCounter) {
            cartCounter.textContent = count;
        }
    }

    // =========================
    // CART TOTALS
    // =========================

    function updateCartTotals() {
        const subtotal = cart.reduce(
            (total, product) =>
                total + product.price * product.quantity,
            0
        );

        const deliveryFee = cart.length > 0 ? 10 : 0;

        const discountAmount = Math.round(
            subtotal * discountRate * 100
        ) / 100;

        const finalTotal = Math.max(
            0,
            subtotal + deliveryFee - discountAmount
        );

        if (subtotalEl) {
            subtotalEl.textContent = subtotal.toFixed(2);
        }

        if (deliveryFeeEl) {
            deliveryFeeEl.textContent = deliveryFee.toFixed(2);
        }

        if (totalEl) {
            totalEl.textContent = finalTotal.toFixed(2);
        }

        if (discountRow) {
            discountRow.classList.toggle(
                "hidden",
                discountRate === 0 || subtotal === 0
            );
        }

        if (discountAmountEl) {
            discountAmountEl.textContent = discountAmount.toFixed(2);
        }
    }

    // =========================
    // RENDER CART
    // =========================

    function renderCart() {
        if (!cartBody) return;

        cartBody.innerHTML = "";

        if (cart.length === 0) {
            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 6;
            cell.className = "empty-cart";
            cell.textContent = "Your cart is empty.";

            row.appendChild(cell);
            cartBody.appendChild(row);

            discountRate = 0;
            appliedPromo = "";

            if (promoInput) {
                promoInput.value = "";
            }

            if (promoMsg) {
                promoMsg.textContent = "";
                promoMsg.className = "promo-msg";
            }

        } else {

            cart.forEach(product => {
                const row = document.createElement("tr");
                row.dataset.id = product.id;

                // Product name
                const nameCell = document.createElement("td");
                nameCell.className = "cart-product";

                const name = document.createElement("span");
                name.textContent = product.name;

                nameCell.appendChild(name);

                // Category
                const categoryCell = document.createElement("td");
                categoryCell.textContent = product.category;

                // Price
                const priceCell = document.createElement("td");
                priceCell.className = "item-price";
                priceCell.textContent = product.price.toFixed(2);

                // Quantity
                const quantityCell = document.createElement("td");
                const quantityControl = document.createElement("div");

                quantityControl.className = "qty-control";

                const minusButton = document.createElement("button");
                minusButton.type = "button";
                minusButton.className = "qty-btn minus-btn";
                minusButton.textContent = "−";
                minusButton.setAttribute(
                    "aria-label",
                    "Decrease quantity"
                );

                const quantity = document.createElement("span");
                quantity.className = "item-qty";
                quantity.textContent = product.quantity;

                const plusButton = document.createElement("button");
                plusButton.type = "button";
                plusButton.className = "qty-btn plus-btn";
                plusButton.textContent = "+";
                plusButton.setAttribute(
                    "aria-label",
                    "Increase quantity"
                );

                quantityControl.append(
                    minusButton,
                    quantity,
                    plusButton
                );

                quantityCell.appendChild(quantityControl);

                // Subtotal
                const subtotalCell = document.createElement("td");
                subtotalCell.className = "item-subtotal";
                subtotalCell.textContent =
                    (product.price * product.quantity).toFixed(2) +
                    " SAR";

                // Remove button
                const actionCell = document.createElement("td");
                const removeButton = document.createElement("button");

                removeButton.type = "button";
                removeButton.className = "remove-btn";
                removeButton.textContent = "Remove";

                actionCell.appendChild(removeButton);

                row.append(
                    nameCell,
                    categoryCell,
                    priceCell,
                    quantityCell,
                    subtotalCell,
                    actionCell
                );

                cartBody.appendChild(row);
            });
        }

        updateCartTotals();
        updateCartCounter();
    }

    // =========================
    // QUANTITY AND REMOVE
    // =========================

    if (cartBody) {
        cartBody.addEventListener("click", function (event) {
            const button = event.target.closest("button");
            const row = event.target.closest("tr[data-id]");

            if (!button || !row) return;

            const product = cart.find(item =>
                String(item.id) === String(row.dataset.id)
            );

            if (!product) return;

            if (button.classList.contains("plus-btn")) {

                if (product.quantity < 20) {
                    product.quantity++;
                } else {
                    alert("Maximum quantity is 20.");
                }

            } else if (button.classList.contains("minus-btn")) {

                if (product.quantity > 1) {
                    product.quantity--;
                }

            } else if (button.classList.contains("remove-btn")) {

                cart = cart.filter(item =>
                    String(item.id) !== String(row.dataset.id)
                );

            } else {
                return;
            }

            saveCart();
            renderCart();
        });
    }

    // =========================
    // PROMO CODE
    // =========================

    if (applyPromoBtn) {
        applyPromoBtn.addEventListener("click", function () {

            if (cart.length === 0) {
                discountRate = 0;
                appliedPromo = "";

                if (promoMsg) {
                    promoMsg.textContent =
                        "Add products to your cart first.";
                    promoMsg.className = "promo-msg invalid";
                }

                updateCartTotals();
                return;
            }

            const code = promoInput
                ? promoInput.value.trim().toUpperCase()
                : "";

            if (code === "MOCHELO10") {

                discountRate = 0.10;
                appliedPromo = "MOCHELO10";

                if (promoMsg) {
                    promoMsg.textContent =
                        "Discount code applied! (10% off)";
                    promoMsg.className = "promo-msg valid";
                }

            } else {

                discountRate = 0;
                appliedPromo = "";

                if (promoMsg) {
                    promoMsg.textContent = code
                        ? "Invalid code. Try MOCHELO10"
                        : "Please enter a discount code.";

                    promoMsg.className = "promo-msg invalid";
                }
            }

            updateCartTotals();
        });
    }

    // =========================
    // OPEN CHECKOUT
    // =========================

    if (proceedBtn) {
        proceedBtn.addEventListener("click", function () {

            if (cart.length === 0) {
                alert("Your cart is empty. Please add items first.");
                return;
            }

            if (!checkoutSection) return;

            checkoutSection.classList.remove("hidden");

            const customerAccordion =
                document.getElementById("acc-customer");

            if (customerAccordion) {
                customerAccordion.classList.add("open");
            }

            checkoutSection.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });
    }

    // =========================
    // ACCORDION
    // =========================

    document.querySelectorAll(".accordion-header").forEach(header => {

        header.addEventListener("click", function () {

            const accordion = header.closest(".accordion-item");

            if (accordion) {
                accordion.classList.toggle("open");
            }
        });
    });

    function openAccordion(id) {
        const accordion = document.getElementById(id);

        if (accordion) {
            accordion.classList.add("open");
            accordion.scrollIntoView({
                behavior: "smooth",
                block: "nearest"
            });
        }
    }

    // =========================
    // ADDRESS HELPERS
    // =========================

    const addressInputs = [
        addrCity,
        addrStreet,
        addrDistrict,
        addrPostal
    ];

    function checkAddressInputs() {

        const allFilled = addressInputs.every(input =>
            input && input.value.trim() !== ""
        );

        if (addressSavePanel) {
            addressSavePanel.classList.toggle(
                "hidden",
                !allFilled
            );
        }

        if (allFilled && addressError) {
            addressError.textContent = "";
        }
    }

    // Typing a new address clears the previously selected saved address.
    function clearSelectedAddress() {

        if (selectedAddressId === null) return;

        selectedAddressId = null;

        if (addressInput) {
            addressInput.value = "";
        }

        if (headerSelected) {
            headerSelected.textContent =
                "Enter or choose an address";
        }

        if (savedAddressesList) {
            savedAddressesList
                .querySelectorAll(".saved-addr-item")
                .forEach(card => card.classList.remove("active"));

            savedAddressesList
                .querySelectorAll(".saved-check-box")
                .forEach(box => box.textContent = "");
        }
    }

    addressInputs.forEach(input => {

        if (input) {
            input.addEventListener("input", function () {
                clearSelectedAddress();
                checkAddressInputs();
            });
        }
    });

    if (extraDetails) {
        extraDetails.addEventListener("input", clearSelectedAddress);
    }

    // =========================
    // ADDRESS LABELS
    // =========================

    labelChips.forEach(chip => {

        chip.addEventListener("click", function () {

            labelChips.forEach(item =>
                item.classList.remove("selected")
            );

            chip.classList.add("selected");
            currentLabel = chip.dataset.label || "Home";
        });
    });

    // =========================
    // SELECTED ADDRESS
    // =========================

    function syncSelectedAddress() {

        const selected = savedAddresses.find(item =>
            String(item.id) === String(selectedAddressId)
        );

        if (selected) {

            const fullText = selected.extra
                ? `${selected.label}: ${selected.summary} (${selected.extra})`
                : `${selected.label}: ${selected.summary}`;

            if (headerSelected) {
                headerSelected.textContent = fullText;
            }

            if (addressInput) {
                addressInput.value = fullText;
            }

            if (addressError) {
                addressError.textContent = "";
            }

        } else {

            if (headerSelected) {
                headerSelected.textContent =
                    "Enter or choose an address";
            }

            if (addressInput) {
                addressInput.value = "";
            }
        }
    }

    // =========================
    // RENDER SAVED ADDRESSES
    // =========================

    function renderSavedAddresses() {

        if (!savedAddressesList || !savedAddressesWrapper) {
            return;
        }

        savedAddressesList.innerHTML = "";

        if (savedAddresses.length === 0) {

            savedAddressesWrapper.classList.add("hidden");
            syncSelectedAddress();
            return;
        }

        savedAddressesWrapper.classList.remove("hidden");

        savedAddresses.forEach(item => {

            const card = document.createElement("div");

            card.className =
                "saved-addr-item" +
                (
                    String(item.id) === String(selectedAddressId)
                        ? " active"
                        : ""
                );

            const left = document.createElement("div");
            left.className = "saved-addr-left";

            const checkBox = document.createElement("span");
            checkBox.className = "saved-check-box";

            checkBox.textContent =
                String(item.id) === String(selectedAddressId)
                    ? "✓"
                    : "";

            const textWrap = document.createElement("div");
            textWrap.className = "saved-addr-text";

            const title = document.createElement("h4");
            title.textContent = item.label || "Address";

            const details = document.createElement("p");

            details.textContent = item.extra
                ? `${item.summary} (${item.extra})`
                : item.summary;

            textWrap.append(title, details);
            left.append(checkBox, textWrap);

            const deleteButton = document.createElement("button");

            deleteButton.type = "button";
            deleteButton.className = "delete-addr-btn";
            deleteButton.textContent = "Delete";

            deleteButton.addEventListener("click", function (event) {

                event.stopPropagation();

                savedAddresses = savedAddresses.filter(address =>
                    String(address.id) !== String(item.id)
                );

                if (
                    String(selectedAddressId) === String(item.id)
                ) {
                    selectedAddressId = savedAddresses.length
                        ? savedAddresses[0].id
                        : null;
                }

                saveAddresses();
                renderSavedAddresses();
            });

            card.addEventListener("click", function () {

                selectedAddressId = item.id;

                saveAddresses();
                renderSavedAddresses();
            });

            card.append(left, deleteButton);
            savedAddressesList.appendChild(card);
        });

        syncSelectedAddress();
    }

    // =========================
    // SAVE NEW ADDRESS
    // =========================

    if (saveAddressBtn) {

        saveAddressBtn.addEventListener("click", function () {

            const city = addrCity ? addrCity.value.trim() : "";
            const street = addrStreet ? addrStreet.value.trim() : "";
            const district = addrDistrict ? addrDistrict.value.trim() : "";
            const postal = addrPostal ? addrPostal.value.trim() : "";

            const extra = extraDetails
                ? extraDetails.value.trim()
                : "";

            if (!city || !street || !district || !postal) {

                if (addressError) {
                    addressError.textContent =
                        "Please fill in City, Street, District, and Postal Code.";
                }

                return;
            }

            const newAddress = {
                id: Date.now().toString(),
                label: currentLabel,
                summary: `${city} / ${street} / ${district} / ${postal}`,
                extra: extra
            };

            savedAddresses.push(newAddress);
            selectedAddressId = newAddress.id;

            if (!saveAddresses()) {
                savedAddresses.pop();
                selectedAddressId = null;

                if (addressError) {
                    addressError.textContent =
                        "Unable to save this address. Please try again.";
                }

                return;
            }

            addressInputs.forEach(input => {
                if (input) input.value = "";
            });

            if (extraDetails) {
                extraDetails.value = "";
            }

            if (addressSavePanel) {
                addressSavePanel.classList.add("hidden");
            }

            if (addressError) {
                addressError.textContent = "";
            }

            renderSavedAddresses();
        });
    }

    // =========================
    // PAYMENT METHOD
    // =========================

    function updatePaymentPreview() {

        const selectedPayment = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        if (selectedPayment && paymentPreview) {
            paymentPreview.textContent = selectedPayment.value;
        }
    }

    paymentRadios.forEach(radio => {

        radio.addEventListener("change", function () {

            updatePaymentPreview();

            if (paymentError) {
                paymentError.textContent = "";
            }
        });
    });

    // =========================
    // BUILD ADDRESS FOR ORDER
    // =========================

    function getAddressForOrder() {

        // Use saved address only if one is selected.
        if (selectedAddressId !== null) {

            const selected = savedAddresses.find(item =>
                String(item.id) === String(selectedAddressId)
            );

            if (selected) {
                return selected.extra
                    ? `${selected.label}: ${selected.summary} (${selected.extra})`
                    : `${selected.label}: ${selected.summary}`;
            }
        }

        const city = addrCity ? addrCity.value.trim() : "";
        const street = addrStreet ? addrStreet.value.trim() : "";
        const district = addrDistrict ? addrDistrict.value.trim() : "";
        const postal = addrPostal ? addrPostal.value.trim() : "";
        const extra = extraDetails ? extraDetails.value.trim() : "";

        if (!city || !street || !district || !postal) {
            return "";
        }

        let address =
            `${city} / ${street} / ${district} / ${postal}`;

        if (extra) {
            address += ` (${extra})`;
        }

        return address;
    }

    // =========================
    // CLEAR VALIDATION MESSAGES
    // =========================

    function clearErrors() {

        [
            nameError,
            phoneError,
            emailError,
            addressError,
            paymentError
        ].forEach(element => {

            if (element) {
                element.textContent = "";
            }
        });

        if (successMsg) {
            successMsg.textContent = "";
        }
    }

    // =========================
    // SUBMIT ORDER
    // =========================

    if (checkoutForm) {

        checkoutForm.addEventListener("submit", async function (event) {

            event.preventDefault();

            clearErrors();

            const fullName = nameInput
                ? nameInput.value.trim()
                : "";

            const phone = phoneInput
                ? phoneInput.value.trim()
                : "";

            const email = emailInput
                ? emailInput.value.trim()
                : "";

            const address = getAddressForOrder();

            const notes = notesInput
                ? notesInput.value.trim()
                : "";

            const selectedPayment = document.querySelector(
                'input[name="payment_method"]:checked'
            );

            let valid = true;

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phonePattern = /^05\d{8}$/;

            // Check cart
            if (cart.length === 0) {
                alert("Your cart is empty.");
                return;
            }

            // Customer validation
            if (!fullName) {

                if (nameError) {
                    nameError.textContent = "Full name is required.";
                }

                openAccordion("acc-customer");
                valid = false;
            }

            if (!phonePattern.test(phone)) {

                if (phoneError) {
                    phoneError.textContent =
                        "Enter a valid Saudi number (05XXXXXXXX).";
                }

                openAccordion("acc-customer");
                valid = false;
            }

            if (!emailPattern.test(email)) {

                if (emailError) {
                    emailError.textContent =
                        "Please enter a valid email address.";
                }

                openAccordion("acc-customer");
                valid = false;
            }

            // Address validation
            if (!address) {

                if (addressError) {
                    addressError.textContent =
                        "Please enter or choose a delivery address.";
                }

                openAccordion("acc-address");
                valid = false;
            }

            // Payment validation
            if (!selectedPayment) {

                if (paymentError) {
                    paymentError.textContent =
                        "Please select a payment method.";
                }

                openAccordion("acc-payment");
                valid = false;
            }

            if (!valid) return;

            // Prevent duplicate submissions
            const submitButton = checkoutForm.querySelector(
                'button[type="submit"]'
            );

            const originalButtonText = submitButton
                ? submitButton.textContent
                : "Confirm Order";

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = "Placing Order...";
            }

            try {

                const response = await fetch("place-order.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({

                        name: fullName,
                        phone: phone,
                        email: email,
                        address: address,
                        notes: notes,

                        payment_method: selectedPayment.value,
                        promo_code: appliedPromo,

                        items: cart.map(item => ({
                            id: item.id,
                            quantity: item.quantity
                        }))
                    })
                });

                // Safely read server response
                const responseText = await response.text();

                let result;

                try {
                    result = JSON.parse(responseText);
                } catch (error) {
                    throw new Error(
                        "The server returned an invalid response. Please check place-order.php."
                    );
                }

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || "Unable to place your order."
                    );
                }

                // =========================
                // ORDER SUCCESS
                // =========================

                cart = [];
                discountRate = 0;
                appliedPromo = "";

                saveCart();
                renderCart();

                if (promoInput) {
                    promoInput.value = "";
                }

                if (promoMsg) {
                    promoMsg.textContent = "";
                    promoMsg.className = "promo-msg";
                }

                if (successMsg) {

                    const orderTotal = Number(result.total);

                    const safeTotal = Number.isFinite(orderTotal)
                        ? orderTotal.toFixed(2)
                        : "0.00";

                    successMsg.textContent =
                        `Thank you ${fullName}! Your order #${result.order_id} has been placed successfully. Total: ${safeTotal} SAR.`;
                }

                checkoutForm.reset();

                // Restore payment preview to the default checked method.
                updatePaymentPreview();

                // Reset address selection.
                selectedAddressId = null;
                syncSelectedAddress();

                if (addressSavePanel) {
                    addressSavePanel.classList.add("hidden");
                }

                if (checkoutSection) {
                    checkoutSection.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                }

            } catch (error) {

                console.error("Order error:", error);

                alert(
                    error.message ||
                    "Something went wrong. Please try again."
                );

            } finally {

                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = originalButtonText;
                }
            }
        });
    }

    // =========================
    // STORAGE SYNC BETWEEN TABS
    // =========================

    window.addEventListener("storage", function (event) {

        if (event.key === "mocheloCart") {
            cart = getCart();
            renderCart();
        }

        if (event.key === "mocheloAddresses") {
            savedAddresses = getSavedAddresses();

            if (
                selectedAddressId !== null &&
                !savedAddresses.some(item =>
                    String(item.id) === String(selectedAddressId)
                )
            ) {
                selectedAddressId = null;
            }

            renderSavedAddresses();
        }
    });

    // =========================
    // INITIAL PAGE SETUP
    // =========================

    renderCart();
    renderSavedAddresses();
    updatePaymentPreview();
    checkAddressInputs();

});
