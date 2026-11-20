/* ============================
   MOCHELO - MATCHA MENU
============================ */

// Cart counter
let cartCount = 0;

const cartCounter = document.getElementById("cart-count");
const addButtons = document.querySelectorAll(".add-btn");

// Add drinks to cart
addButtons.forEach(button => {
    button.addEventListener("click", function () {

        cartCount++;

        // Update cart counter
        cartCounter.textContent = cartCount;

        // Get drink name
        const itemName = this.dataset.name;

        // Confirmation message
        alert(itemName + " added to your cart!");
    });
});


// ============================
// MENU CATEGORY FILTER
// ============================

const categoryButtons = document.querySelectorAll(".category");
const productCards = document.querySelectorAll(".product-card");

categoryButtons.forEach(button => {
    button.addEventListener("click", function () {

        // Remove active class from all buttons
        categoryButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        // Add active class to clicked button
        this.classList.add("active");

        // Get selected category
        const selectedCategory = this.dataset.category;

        // Filter drinks
        productCards.forEach(card => {

            const productCategory = card.dataset.category;

            if (
                selectedCategory === "all" ||
                productCategory === selectedCategory
            ) {
                card.style.display = "";
            } else {
                card.style.display = "none";
            }

        });
    });
});