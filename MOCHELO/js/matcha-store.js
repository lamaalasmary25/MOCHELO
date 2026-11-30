
document.addEventListener("DOMContentLoaded", function () {

    const addButtons = document.querySelectorAll(".add-btn");
    const cartCounter = document.getElementById("cart-count");

    // Read cart safely
    function getCart() {
        try {
            const cart = JSON.parse(localStorage.getItem("mocheloCart"));
            return Array.isArray(cart) ? cart : [];
        } catch (error) {
            return [];
        }
    }

    // Update cart counter
    function updateCartCounter() {
        const cart = getCart();

        const totalItems = cart.reduce(function (total, item) {
            return total + Math.max(0, Number(item.quantity) || 0);
        }, 0);

        if (cartCounter) {
            cartCounter.textContent = totalItems;
        }
    }

    // Add product to cart
    function addToCart(product) {

        if (!product.id || !product.name) {
            return;
        }

        const cart = getCart();

        const existingProduct = cart.find(function (item) {
            return String(item.id) === String(product.id);
        });

        if (existingProduct) {

            existingProduct.quantity =
                (Number(existingProduct.quantity) || 0) + 1;

        } else {

            cart.push({
                id: String(product.id),
                name: product.name,
                price: product.price,
                image: product.image,
                category: product.category,
                quantity: 1
            });

        }

        try {

            localStorage.setItem("mocheloCart", JSON.stringify(cart));

            updateCartCounter();

            alert(product.name + " added to cart!");

        } catch (error) {

            alert("Unable to save your cart. Please try again.");

        }
    }

    // Add button events
    addButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const product = {
                id: button.dataset.id,
                name: button.dataset.name || "",
                price: Number(button.dataset.price) || 0,
                image: button.dataset.image || "",
                category: button.dataset.category || ""
            };

            addToCart(product);

        });

    });

    // Initial cart counter
    updateCartCounter();

    // Update counter when cart changes in another tab
    window.addEventListener("storage", function (event) {

        if (event.key === "mocheloCart") {
            updateCartCounter();
        }

    });

});
