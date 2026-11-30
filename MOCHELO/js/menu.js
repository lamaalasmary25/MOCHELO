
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
    let toastTimer;

    // Get cart from localStorage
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

        const totalItems = cart.reduce((total, item) => {
            return total + Math.max(0, Number(item.quantity) || 0);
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

        clearTimeout(toastTimer);

        toastTimer = setTimeout(() => {
            toastMsg.classList.add("hidden");
        }, 2200);
    }

    // Add product to cart
    function addToCart(product) {
        if (!product || !product.id) return;

        let cart = getCart();

        const existingProduct = cart.find(item =>
            String(item.id) === String(product.id)
        );

        if (existingProduct) {
            existingProduct.quantity =
                (Number(existingProduct.quantity) || 0) + 1;
        } else {
            cart.push({
                id: String(product.id),
                name: product.name,
                price: Number(product.price) || 0,
                image: product.image || "",
                category: product.category || "",
                quantity: 1
            });
        }

        try {
            localStorage.setItem("mocheloCart", JSON.stringify(cart));
            updateCartCounter();
            showToast(product.name + " added to your cart!");
        } catch (error) {
            showToast("Unable to save your cart.");
        }
    }

    // Get product information from card
    function getProductData(card) {
        const image = card.querySelector(".product-image img");

        return {
            id: card.dataset.id,
            name: card.dataset.name || "",
            price: Number(card.dataset.price) || 0,
            image: image ? image.getAttribute("src") : "",
            category: card.dataset.category || ""
        };
    }

    // Search and category filtering
    function filterProducts() {
        const query = searchInput
            ? searchInput.value.trim().toLowerCase()
            : "";

        let visibleCount = 0;

        productCards.forEach(card => {
            const category = (card.dataset.category || "").toLowerCase();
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

            activeCategory =
                (button.dataset.category || "all").toLowerCase();

            filterProducts();
        });
    });

    // Search
    if (searchInput) {
        searchInput.addEventListener("input", filterProducts);
    }

    // Add product to cart from card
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

            if (modalImg) {
                if (currentModalItem.image) {
                    modalImg.src = currentModalItem.image;
                    modalImg.hidden = false;
                } else {
                    modalImg.removeAttribute("src");
                    modalImg.hidden = true;
                }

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
                    currentModalItem.price.toFixed(2) + " SAR";
            }

            modal.classList.remove("hidden");
        });
    });

    // Add product from modal
    if (modalAddBtn) {
        modalAddBtn.addEventListener("click", () => {
            if (currentModalItem) {
                addToCart(currentModalItem);

                if (modal) {
                    modal.classList.add("hidden");
                }
            }
        });
    }

    // Close modal
    function closeModal() {
        if (modal) {
            modal.classList.add("hidden");
        }
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener("click", closeModal);
    }

    // Close modal by clicking outside
    if (modal) {
        modal.addEventListener("click", event => {
            if (event.target === modal) {
                closeModal();
            }
        });
    }

    // Close modal with Escape key
    document.addEventListener("keydown", event => {
        if (event.key === "Escape") {
            closeModal();
        }
    });

    // Update counter when cart changes in another tab
    window.addEventListener("storage", event => {
        if (event.key === "mocheloCart") {
            updateCartCounter();
        }
    });

    // Initial setup
    updateCartCounter();
    filterProducts();
});

