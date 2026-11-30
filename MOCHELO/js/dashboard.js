
document.addEventListener("DOMContentLoaded", () => {

    // إغلاق الإعلان العائم
    const closePromoBtn = document.getElementById("close-promo-btn");

    if (closePromoBtn) {
        closePromoBtn.addEventListener("click", () => {
            const promo = document.getElementById("floating-promo");
            if (promo) promo.style.display = "none";
        });
    }


    // عناصر نموذج المنتجات
    const productForm = document.getElementById("product-form");
    const nameInput = document.getElementById("item-name");
    const categoryInput = document.getElementById("item-category");
    const priceInput = document.getElementById("item-price");
    const descInput = document.getElementById("item-desc");


    // البحث عن المنتجات
    const searchForm = document.getElementById("search-form");
    const searchInput = document.getElementById("search-input");
    const resetSearchBtn = document.getElementById("reset-search-btn");
    const tableBody = document.getElementById("products-body");

    if (searchForm && searchInput && tableBody) {
        searchForm.addEventListener("submit", (e) => {
            e.preventDefault();

    const keyword = searchInput.value.trim().toLowerCase();

    tableBody.querySelectorAll("tr").forEach((row) => {
    row.style.display = row.textContent.toLowerCase().includes(keyword)
    ? ""
    : "none";
         });
        });
    }


    // عرض جميع المنتجات
    if (resetSearchBtn && searchInput && tableBody) {
        resetSearchBtn.addEventListener("click", () => {
            searchInput.value = "";

            tableBody.querySelectorAll("tr").forEach((row) => {
                row.style.display = "";
            });
        });
    }


    // قسم رسائل التواصل
    const messageSection = document.getElementById("messages");

    if (messageSection) {
    const deleteMessageForms = messageSection.querySelectorAll("form");

    deleteMessageForms.forEach((form) => {
    form.addEventListener("submit", (e) => {
    const confirmed = confirm(
    "Are you sure you want to delete this message?"
    );

    if (!confirmed) {
    e.preventDefault();
    }
            });
         });
    }


    const ordersSection = document.getElementById("orders");

    if (ordersSection) {

    const statusForms = ordersSection.querySelectorAll(".status-form");

    statusForms.forEach((form) => {
    const statusSelect = form.querySelector('select[name="order_status"]');
    const updateBtn = form.querySelector('button[type="submit"]');

    if (statusSelect) {

    form.addEventListener("submit", (e) => {
    const selectedStatus = statusSelect.value;

    if (!selectedStatus) {
    e.preventDefault();
    alert("Please select an order status.");
    return;
    }

    const confirmed = confirm(
    `Are you sure you want to change the order status to ${selectedStatus}?`
    );

    if (!confirmed) {
    e.preventDefault();
    return;
    }

    if (updateBtn) {
    updateBtn.disabled = true;
    updateBtn.textContent = "Updating...";
    }
        });

    }
        });


    const deleteOrderForms = ordersSection.querySelectorAll(
    'form:not(.status-form)'
        );

    deleteOrderForms.forEach((form) => {
    form.addEventListener("submit", (e) => {
    const confirmed = confirm(
    "Are you sure you want to delete this order?"
    );

    if (!confirmed) {
    e.preventDefault();
    }
          });
       });

    }
    const successMessages = document.querySelectorAll(".success-msg");

    successMessages.forEach((message) => {
    setTimeout(() => {
    message.style.transition = "opacity 0.5s ease";
    message.style.opacity = "0";

    setTimeout(() => {
    message.style.display = "none";
    }, 500);
    }, 3000);
          });
       });
    function applyResponsiveTableLabels() {
    document.querySelectorAll(".table-wrapper table").forEach(function (table) {
    const headers = Array.from(table.querySelectorAll("thead th")).map(function (th) {
    return th.textContent.trim();
        });

    table.querySelectorAll("tbody tr").forEach(function (row) {
    row.querySelectorAll("td").forEach(function (cell, index) {
    if (headers[index] && !cell.hasAttribute("colspan")) {
    cell.setAttribute("data-label", headers[index]);
    }
            });
        });
    });
    }

    document.addEventListener("DOMContentLoaded", function () {
    applyResponsiveTableLabels();

    document.querySelectorAll(".table-wrapper tbody").forEach(function (tbody) {
    const observer = new MutationObserver(applyResponsiveTableLabels);
    observer.observe(tbody, { childList: true, subtree: true });
            });
         });