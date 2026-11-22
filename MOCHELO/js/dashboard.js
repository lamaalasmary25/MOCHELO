document.addEventListener("DOMContentLoaded", () => {
    const closePromoBtn = document.getElementById("close-promo-btn");
    if (closePromoBtn) {
        closePromoBtn.addEventListener("click", () => {
            document.getElementById("floating-promo").style.display = "none";
        });
    }
    const productForm = document.getElementById("product-form");
    const formTitle = document.getElementById("form-title");
    const saveBtn = document.getElementById("save-product-btn");
    const cancelEditBtn = document.getElementById("cancel-edit-btn");
    const formStatus = document.getElementById("form-status");

    const nameInput = document.getElementById("item-name");
    const categoryInput = document.getElementById("item-category");
    const priceInput = document.getElementById("item-price");
    const descInput = document.getElementById("item-desc");

    const tableBody = document.getElementById("products-body");
    const searchForm = document.getElementById("search-form");
    const searchInput = document.getElementById("search-input");
    const resetSearchBtn = document.getElementById("reset-search-btn");

    const statTotal = document.getElementById("stat-total");
    const statDrinks = document.getElementById("stat-drinks");
    const statDesserts = document.getElementById("stat-desserts");
    const statStore = document.getElementById("stat-store");

    let editingRow = null;
    let nextId = 4;

    // 1. تحديث أرقام بطاقات الإحصائيات تلقائياً
    function updateStats() {
        const rows = tableBody.querySelectorAll("tr");
        let total = 0, drinks = 0, desserts = 0, store = 0;

        rows.forEach((row) => {
            if (row.cells.length < 6) return;
            total++;
            const cat = row.cells[2].textContent.trim();
            if (cat === "Drinks") drinks++;
            else if (cat === "Desserts") desserts++;
            else if (cat === "Matcha Store") store++;
        });

        statTotal.textContent = total;
        statDrinks.textContent = drinks;
        statDesserts.textContent = desserts;
        statStore.textContent = store;
    }

    // 2. إعادة النموذج لحالة الإضافة
    function resetFormMode() {
        editingRow = null;
        formTitle.textContent = "Add New Product";
        saveBtn.textContent = "Add Product";
        cancelEditBtn.classList.add("hidden");
        productForm.reset();
    }

    // 3. مسح رسائل الخطأ
    function clearErrors() {
        document.getElementById("item-name-error").textContent = "";
        document.getElementById("item-category-error").textContent = "";
        document.getElementById("item-price-error").textContent = "";
        document.getElementById("item-desc-error").textContent = "";
        formStatus.textContent = "";
    }

    // 4. إضافة منتج جديد أو حفظ التعديل
    productForm.addEventListener("submit", (e) => {
        e.preventDefault();
        clearErrors();

        const name = nameInput.value.trim();
        const category = categoryInput.value;
        const price = priceInput.value.trim();
        const desc = descInput.value.trim();

        let isValid = true;
        if (!name) {
            document.getElementById("item-name-error").textContent = "Product name is required.";
            isValid = false;
        }
        if (!category) {
            document.getElementById("item-category-error").textContent = "Please select a category.";
            isValid = false;
        }
        if (!price || parseFloat(price) <= 0) {
            document.getElementById("item-price-error").textContent = "Enter a valid price.";
            isValid = false;
        }
        if (!desc) {
            document.getElementById("item-desc-error").textContent = "Description is required.";
            isValid = false;
        }

        if (!isValid) return;

        if (editingRow) {
            editingRow.cells[1].textContent = name;
            editingRow.cells[2].innerHTML = `<span class="category-badge">${category}</span>`;
            editingRow.cells[3].textContent = price;
            editingRow.cells[4].textContent = desc;

            resetFormMode();
            formStatus.textContent = "Product updated successfully!";
        } else {
            const newRow = document.createElement("tr");
            newRow.innerHTML = `
                <td>${nextId++}</td>
                <td>${name}</td>
                <td><span class="category-badge">${category}</span></td>
                <td>${price}</td>
                <td>${desc}</td>
                <td class="actions-cell">
                    <button type="button" class="edit-btn">Edit</button>
                    <button type="button" class="delete-btn">Delete</button>
                </td>
            `;
            tableBody.appendChild(newRow);
            productForm.reset();
            formStatus.textContent = "Product added successfully!";
        }

        updateStats();
    });

    // 5. إلغاء التعديل
    cancelEditBtn.addEventListener("click", () => {
        clearErrors();
        resetFormMode();
    });

    // 6. أزرار التعديل والحذف في الجدول
    tableBody.addEventListener("click", (e) => {
        const row = e.target.closest("tr");
        if (!row) return;

        if (e.target.classList.contains("edit-btn")) {
            clearErrors();
            editingRow = row;
            nameInput.value = row.cells[1].textContent.trim();
            categoryInput.value = row.cells[2].textContent.trim();
            priceInput.value = row.cells[3].textContent.trim();
            descInput.value = row.cells[4].textContent.trim();

            formTitle.textContent = `Edit Product (ID: ${row.cells[0].textContent.trim()})`;
            saveBtn.textContent = "Save Changes";
            cancelEditBtn.classList.remove("hidden");

            document.getElementById("form-section").scrollIntoView({ behavior: "smooth", block: "center" });
        } else if (e.target.classList.contains("delete-btn")) {
            if (confirm("Are you sure you want to delete this product?")) {
                if (editingRow === row) {
                    resetFormMode();
                }
                row.remove();
                updateStats();
            }
        }
    });

    // 7. البحث في المنتجات
    searchForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const keyword = searchInput.value.trim().toLowerCase();
        tableBody.querySelectorAll("tr").forEach((row) => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? "" : "none";
        });
    });

    // 8. عرض كل المنتجات (Show All)
    resetSearchBtn.addEventListener("click", () => {
        searchInput.value = "";
        tableBody.querySelectorAll("tr").forEach((row) => {
            row.style.display = "";
        });
    });

    updateStats();
});
