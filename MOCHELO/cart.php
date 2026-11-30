
<?php
// Cart page
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Cart</title>

    <link rel="icon" href="assets/favicon.png">
<link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/cart.css?v=12">

    <script src="js/cart.js?v=8" defer></script>

   
</head>

<body>

    <?php require_once __DIR__ . '/includes/header.php'; ?>

    <main class="cart-page">

        <!-- CART BANNER -->
        <section class="cart-banner">
            <p class="subtitle">YOUR ORDER</p>
            <h1>Shopping Cart & Checkout</h1>
            <p>Review your selected matcha moments before checking out.</p>
        </section>

        <!-- CART CONTENT -->
        <section class="cart-container">

            <div class="cart-section">

                <h2>Your Cart Items</h2>

                <div class="cart-table-wrapper">

                    <table class="cart-table">

                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price (SAR)</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="cart-body">
                            <!-- Products are loaded using JavaScript -->
                        </tbody>

                    </table>

                </div>

                <!-- CONTINUE SHOPPING -->
                <div class="continue-shopping">

                    <a href="drinks.php" class="continue-btn">
                        Shop Drinks
                    </a>

                    <a href="desserts.php" class="continue-btn">
                        Shop Desserts
                    </a>

                    <a href="matcha-store.php" class="continue-btn">
                        Shop Matcha Store
                    </a>

                </div>

            </div>

            <!-- ORDER SUMMARY -->
            <aside class="cart-summary">

                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>
                        <span id="subtotal-amount">0.00</span> SAR
                    </span>
                </div>

                <div class="summary-row">
                    <span>Delivery Fee</span>
                    <span>
                        <span id="delivery-fee">0.00</span> SAR
                    </span>
                </div>

                <div class="summary-row hidden" id="discount-row">
                    <span>Discount (10%)</span>
                    <span>
                        - <span id="discount-amount">0.00</span> SAR
                    </span>
                </div>

                <!-- PROMO CODE -->
                <div class="promo-section">

                    <label for="promo-code">Discount Code</label>

                    <div class="promo-input-group">

                        <input
                            type="text"
                            id="promo-code"
                            name="promo_code"
                            placeholder="Enter promo code"
                            autocomplete="off">

                        <button type="button" id="apply-promo-btn">
                            Apply
                        </button>

                    </div>

                    <p id="promo-msg" class="promo-msg" aria-live="polite"></p>

                </div>

                <!-- ORDER NOTES -->
                <div class="promo-section">

                    <label for="order-notes">Order Notes (Optional)</label>

                    <input
                        type="text"
                        id="order-notes"
                        name="notes"
                        form="checkout-form"
                        placeholder="Any instructions?">

                </div>

                <div class="summary-total">
                    <span>Total</span>
                    <span>
                        <span id="total-amount">0.00</span> SAR
                    </span>
                </div>

                <button
                    type="button"
                    id="proceed-checkout-btn"
                    class="primary-btn">

                    Proceed to Checkout

                </button>

            </aside>

        </section>

        <!-- CHECKOUT -->
        <section id="checkout-section" class="checkout-section hidden">

            <h2>Checkout</h2>

            <form id="checkout-form" novalidate>

                <!-- CUSTOMER INFORMATION -->
                <div class="accordion-item open" id="acc-customer">

                    <button
                        type="button"
                        class="accordion-header"
                        aria-expanded="true"
                        aria-controls="customer-content">

                        <span class="acc-header-left">

                            <span class="acc-icon" aria-hidden="true">

                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>

                                </svg>

                            </span>

                            <span class="acc-header-main">
                                <span class="acc-title">Customer Information</span>
                                <small class="acc-selected-preview">
                                    Full name, phone and email
                                </small>
                            </span>

                        </span>

                        <span aria-hidden="true">+</span>

                    </button>

                    <div class="accordion-content" id="customer-content">

                        <div class="form-group">

                            <label for="full-name">Full Name</label>

                            <input
                                type="text"
                                id="full-name"
                                name="name"
                                placeholder="Enter your full name"
                                autocomplete="name"
                                required>

                            <small id="name-error" class="error-message"></small>

                        </div>

                        <div class="form-group">

                            <label for="phone">Phone Number</label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="05XXXXXXXX"
                                autocomplete="tel"
                                maxlength="10"
                                required>

                            <small id="phone-error" class="error-message"></small>

                        </div>

                        <div class="form-group">

                            <label for="email">Email Address</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="example@email.com"
                                autocomplete="email"
                                required>

                            <small id="email-error" class="error-message"></small>

                        </div>

                    </div>

                </div>

                <!-- DELIVERY ADDRESS -->
                <div class="accordion-item" id="acc-address">

                    <button
                        type="button"
                        class="accordion-header"
                        aria-expanded="false"
                        aria-controls="address-content">

                        <span class="acc-header-left">

                            <span class="acc-icon" aria-hidden="true">

                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>

                                </svg>

                            </span>

                            <span class="acc-header-main">
                                <span class="acc-title">Delivery Address</span>

                                <small
                                    id="address-header-selected"
                                    class="acc-selected-preview">

                                    Enter or choose a saved address

                                </small>
                            </span>

                        </span>

                        <span aria-hidden="true">+</span>

                    </button>

                    <div class="accordion-content" id="address-content">

                        <input
                            type="hidden"
                            id="address"
                            name="address"
                            value="">

                        <div class="form-group">

                            <label for="addr-city">Address Details *</label>

                            <div class="slash-address-box">

                                <input
                                    type="text"
                                    id="addr-city"
                                    placeholder="City"
                                    autocomplete="address-level2">

                                <span class="slash-sep">/</span>

                                <input
                                    type="text"
                                    id="addr-street"
                                    placeholder="Street">

                                <span class="slash-sep">/</span>

                                <input
                                    type="text"
                                    id="addr-district"
                                    placeholder="District">

                                <span class="slash-sep">/</span>

                                <input
                                    type="text"
                                    id="addr-postal"
                                    placeholder="Postal Code"
                                    autocomplete="postal-code">

                            </div>

                            <small id="address-error" class="error-message"></small>

                        </div>

                        <div class="form-group">

                            <label for="extra-address-details">
                                Additional Details (Optional)
                            </label>

                            <textarea
                                id="extra-address-details"
                                rows="2"
                                placeholder="Building / Floor / Other"></textarea>

                        </div>

                        <!-- SAVE ADDRESS -->
                        <div
                            id="address-save-panel"
                            class="address-save-panel hidden">

                            <p class="label-panel-title">
                                Select Address Label
                            </p>

                            <div class="address-label-chips">

                                <button
                                    type="button"
                                    class="label-chip selected"
                                    data-label="Home">

                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">

                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        <polyline points="9 22 9 12 15 12 15 22"></polyline>

                                    </svg>

                                    <span>Home</span>

                                </button>

                                <button
                                    type="button"
                                    class="label-chip"
                                    data-label="University">

                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">

                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>

                                    </svg>

                                    <span>University</span>

                                </button>

                            </div>

                            <button
                                type="button"
                                id="save-address-btn"
                                class="save-addr-btn">

                                Save Address

                            </button>

                        </div>

                        <!-- SAVED ADDRESSES -->
                        <div
                            id="saved-addresses-wrapper"
                            class="saved-addresses-wrapper hidden">

                            <p class="label-panel-title">
                                Saved Addresses
                            </p>

                            <div
                                id="saved-addresses-list"
                                class="saved-addresses-list">
                            </div>

                        </div>

                        <p
                            id="address-preview"
                            class="preview-text hidden">
                        </p>

                    </div>

                </div>

                <!-- PAYMENT METHOD -->
                <div class="accordion-item" id="acc-payment">

                    <button
                        type="button"
                        class="accordion-header"
                        aria-expanded="false"
                        aria-controls="payment-content">

                        <span class="acc-header-left">

                            <span class="acc-icon" aria-hidden="true">

                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                    <circle cx="12" cy="12" r="2.5"></circle>
                                    <path d="M6 12h.01M18 12h.01"></path>

                                </svg>

                            </span>

                            <span class="acc-header-main">
                                <span class="acc-title">Payment Method</span>

                                <small class="acc-selected-preview">
                                    Choose your payment method
                                </small>
                            </span>

                        </span>

                        <span aria-hidden="true">+</span>

                    </button>

                    <div class="accordion-content" id="payment-content">

                        <div class="payment-options">

                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="Cash on Delivery">

                                <span>Cash on Delivery</span>

                            </label>

                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="Mada / Credit Card">

                                <span>Mada / Credit Card</span>

                            </label>

                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="Apple Pay"
                                    checked>

                                <span>Apple Pay</span>

                            </label>

                        </div>

                        <small
                            id="payment-error"
                            class="error-message">
                        </small>

                        <p class="preview-text">
                            Selected Payment:
                            <span id="payment-preview">Apple Pay</span>
                        </p>

                    </div>

                </div>

                <!-- CONFIRM ORDER -->
                <div class="checkout-submit">

                    <button type="submit" class="primary-btn">
                        Confirm Order
                    </button>

                    <p
                        id="checkout-message"
                        class="success-msg"
                        aria-live="polite">
                    </p>

                </div>

            </form>

        </section>

    </main>

    <?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>

</html>
