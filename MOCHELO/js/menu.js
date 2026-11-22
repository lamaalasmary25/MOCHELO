
document.addEventListener("DOMContentLoaded", () => {

    const categoryButtons = document.querySelectorAll(".category");
    const productCards = document.querySelectorAll(".product-card");
    const searchInput = document.getElementById("menu-search");
    const noResultsMsg = document.getElementById("no-results");
    const cartCounter = document.getElementById("cart-count");
    const toastMsg = document.getElementById("toast-msg");

    const modal = document.getElementById("item-modal");
    const closeModalBtn = document.getElementById("close-modal");
    const modalImg = document.getElementById("modal-img");
    const modalTitle = document.getElementById("modal-title");
    const modalCalories = document.getElementById("modal-calories");
    const modalDesc = document.getElementById("modal-desc");
    const modalPrice = document.getElementById("modal-price");
    const modalAddBtn = document.getElementById("modal-add-btn");

    let activeCategory = "all";
    let currentModalItem = null;

    // Get cart from localStorage
    function getCart() {
        try {
            return JSON.parse(localStorage.getItem("mocheloCart")) || [];
        } catch (error) {
            return [];
        }
    }

    // Update cart counter
    function updateCartCounter() {
        const cart = getCart();

        const totalItems = cart.reduce((total, item) => {
            return total + Number(item.quantity || 0);
        }, 0);

        if (cartCounter) {
            cartCounter.textContent = totalItems;
        }
    }

    // Toast notification
    function showToast(message) {
        if (!toastMsg) return;

        toastMsg.textContent = message;
        toastMsg.classList.remove("hidden");

        setTimeout(() => {
            toastMsg.classList.add("hidden");
        }, 2200);
    }

    // Add product to cart
    function addToCart(product) {
        let cart = getCart();

        const existingProduct = cart.find(item =>
            String(item.id) === String(product.id)
        );

        if (existingProduct) {
            existingProduct.quantity =
                Number(existingProduct.quantity || 0) + 1;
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

        localStorage.setItem("mocheloCart", JSON.stringify(cart));

        updateCartCounter();
        showToast(product.name + " added to your cart!");
    }

    // Get product information from card
    function getProductData(card) {
        const image = card.querySelector(".product-image img");

        return {
            id: card.dataset.id,
            name: card.dataset.name,
            price: Number(card.dataset.price),
            image: image ? image.getAttribute("src") : "",
            category: card.dataset.category
        };
    }

    // Search and category filtering
    function filterProducts() {
        const query = searchInput
            ? searchInput.value.trim().toLowerCase()
            : "";

        let visibleCount = 0;

        productCards.forEach(card => {
            const category = card.dataset.category;
            const name = (card.dataset.name || "").toLowerCase();
            const desc = (card.dataset.desc || "").toLowerCase();

            const matchesCategory =
                activeCategory === "all" ||
                category === activeCategory;

            const matchesSearch =
                name.includes(query) || desc.includes(query);

            if (matchesCategory && matchesSearch) {
                card.style.display = "";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        if (noResultsMsg) {
            noResultsMsg.classList.toggle("hidden", visibleCount > 0);
        }
    }

    // Category buttons
    categoryButtons.forEach(button => {
        button.addEventListener("click", () => {

            categoryButtons.forEach(btn => {
                btn.classList.remove("active");
            });

            button.classList.add("active");

            activeCategory = button.dataset.category;

            filterProducts();
        });
    });

    // Search
    if (searchInput) {
        searchInput.addEventListener("input", filterProducts);
    }

    // Add to cart buttons
    document.querySelectorAll(".add-btn").forEach(button => {
        button.addEventListener("click", () => {

            const card = button.closest(".product-card");

            if (card) {
                addToCart(getProductData(card));
            }
        });
    });

    // Open product details modal
    document.querySelectorAll(".details-btn").forEach(button => {
        button.addEventListener("click", () => {

            const card = button.closest(".product-card");

            if (!card || !modal) return;

            currentModalItem = getProductData(card);

            const image = card.querySelector(".product-image img");

            if (modalImg) {
                modalImg.src = image ? image.src : "";
                modalImg.alt = currentModalItem.name;
            }

            if (modalTitle) {
                modalTitle.textContent = currentModalItem.name;
            }

            if (modalCalories) {
                modalCalories.textContent =
                    card.dataset.calories || "";
            }

            if (modalDesc) {
                modalDesc.textContent = card.dataset.desc || "";
            }

            if (modalPrice) {
                modalPrice.textContent =
                    currentModalItem.price + " SAR";
            }

            modal.classList.remove("hidden");
        });
    });

    // Add from modal
    if (modalAddBtn) {
        modalAddBtn.addEventListener("click", () => {

            if (currentModalItem) {
                addToCart(currentModalItem);
                modal.classList.add("hidden");
            }
        });
    }

    // Close modal button
    if (closeModalBtn && modal) {
        closeModalBtn.addEventListener("click", () => {
            modal.classList.add("hidden");
        });
    }

    // Close modal by clicking outside
    if (modal) {
        modal.addEventListener("click", event => {

            if (event.target === modal) {
                modal.classList.add("hidden");
            }
        });
    }

    // Initial cart counter
    updateCartCounter();

});
