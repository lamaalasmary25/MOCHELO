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
    const modalDetailsLink = document.getElementById("modal-details-link");

    let activeCategory = "all";
    let cartCount = 0;
    let currentModalItem = "";

    function showToast(message) {
        toastMsg.textContent = message;
        toastMsg.classList.remove("hidden");
        setTimeout(() => {
            toastMsg.classList.add("hidden");
        }, 2200);
    }

    function addToCart(itemName) {
        cartCount++;
        if (cartCounter) {
            cartCounter.textContent = cartCount;
        }
        showToast(itemName + " added to your cart!");
    }

    function filterProducts() {
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        productCards.forEach((card) => {
            const category = card.dataset.category;
            const name = card.dataset.name.toLowerCase();
            const desc = card.dataset.desc.toLowerCase();

            const matchesCategory = activeCategory === "all" || category === activeCategory;
            const matchesSearch = name.includes(query) || desc.includes(query);

            if (matchesCategory && matchesSearch) {
                card.style.display = "";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        noResultsMsg.classList.toggle("hidden", visibleCount > 0);
    }

    // Category filter click
    categoryButtons.forEach((button) => {
        button.addEventListener("click", () => {
            categoryButtons.forEach((btn) => btn.classList.remove("active"));
            button.classList.add("active");
            activeCategory = button.dataset.category;
            filterProducts();
        });
    });

    // Live search input
    if (searchInput) {
        searchInput.addEventListener("input", filterProducts);
    }

    // Add to cart buttons
    document.querySelectorAll(".add-btn").forEach((button) => {
        button.addEventListener("click", () => {
            addToCart(button.dataset.name);
        });
    });

    // Open item details modal
    document.querySelectorAll(".details-btn").forEach((button) => {
        button.addEventListener("click", () => {
            const card = button.closest(".product-card");
            const img = card.querySelector("img");

            currentModalItem = card.dataset.name;
            modalImg.src = img.src;
            modalImg.alt = currentModalItem;
            modalTitle.textContent = currentModalItem;
            modalCalories.textContent = card.dataset.calories;
            modalDesc.textContent = card.dataset.desc;
            modalPrice.textContent = card.dataset.price + " SAR";
            modalDetailsLink.href = "product-details.html?id=" + card.dataset.id;

            modal.classList.remove("hidden");
        });
    });

    // Modal add to cart
    modalAddBtn.addEventListener("click", () => {
        if (currentModalItem) {
            addToCart(currentModalItem);
            modal.classList.add("hidden");
        }
    });

    // Close modal
    closeModalBtn.addEventListener("click", () => {
        modal.classList.add("hidden");
    });

    modal.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.classList.add("hidden");
        }
    });
});
