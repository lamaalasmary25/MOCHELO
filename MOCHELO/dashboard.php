<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOCHELO | Dashboard</title>
    <link rel="icon" href="assets/favicon.png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css?v=4">
    <script src="js/script.js" defer></script>
</head>
<body>

<div id="floating-promo" class="floating-promo">
        <span>Use code <strong>MOCHELO10</strong> for 10% off your order!</span>
        <button type="button" id="close-promo-btn" aria-label="Close promo banner">&times;</button>
    </div>
    
    <div id="header-placeholder"></div>

    <!-- بانر عنوان لوحة التحكم (نفس ستايل صفحة السلة) -->
    <section class="page-banner">
        <p class="subtitle">ADMIN PANEL</p>
        <h1>MOCHELO Dashboard</h1>
        <p class="banner-desc">Manage menu items, search products, and update store inventory.</p>
    </section>

    <main class="dashboard-container">

        <!-- القسم 1: بطاقات ملخص سريعة بأيقونات SVG زيتونية -->
        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    </svg>
                </span>
                <div>
                    <p class="stat-label">Total Products</p>
                    <h3 id="stat-total">3</h3>
                </div>
            </div>

            <div class="stat-card">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8h1a4 4 0 0 1 0 8h-1"></path>
                        <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path>
                    </svg>
                </span>
                <div>
                    <p class="stat-label">Drinks</p>
                    <h3 id="stat-drinks">1</h3>
                </div>
            </div>

            <div class="stat-card">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"></path>
                        <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"></path>
                        <path d="M2 21h20"></path>
                        <path d="M12 7V3"></path>
                    </svg>
                </span>
                <div>
                    <p class="stat-label">Desserts</p>
                    <h3 id="stat-desserts">1</h3>
                </div>
            </div>

            <div class="stat-card">
                <span class="stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </span>
                <div>
                    <p class="stat-label">Matcha Store</p>
                    <h3 id="stat-store">1</h3>
                </div>
            </div>
        </section>

        <!-- القسم 2: البحث + جدول عرض المنتجات -->
        <section class="card-box table-section">
            <div class="section-header-row">
                <div class="section-title-wrap">
                    <span class="title-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3.01" y2="6"></line>
                            <line x1="3" y1="12" x2="3.01" y2="12"></line>
                            <line x1="3" y1="18" x2="3.01" y2="18"></line>
                        </svg>
                    </span>
                    <h2>All Products</h2>
                </div>

                <!-- شريط البحث البسيط -->
                <form method="GET" action="dashboard.php" class="search-form" id="search-form">
                    <input type="text" name="search" id="search-input" placeholder="Search by name, category, or description...">
                    <button type="submit" class="primary-btn small-btn">Search</button>
                    <button type="button" id="reset-search-btn" class="secondary-btn small-btn">Show All</button>
                </form>
            </div>

            <div class="table-wrapper">
                <table id="products-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price (SAR)</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="products-body">
                        <!-- نفس بيانات منتجات صفحة السلة مبدئياً لين نربطها بـ MySQL -->
                        <tr>
                            <td>1</td>
                            <td>Iced Matcha Latte</td>
                            <td><span class="category-badge">Drinks</span></td>
                            <td>24</td>
                            <td>Ceremonial grade matcha blended with cold milk.</td>
                            <td class="actions-cell">
                                <button type="button" class="edit-btn">Edit</button>
                                <button type="button" class="delete-btn">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Matcha Cheesecake</td>
                            <td><span class="category-badge">Desserts</span></td>
                            <td>28</td>
                            <td>Creamy Japanese cheesecake infused with green tea.</td>
                            <td class="actions-cell">
                                <button type="button" class="edit-btn">Edit</button>
                                <button type="button" class="delete-btn">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Ceremonial Matcha Whisk Set</td>
                            <td><span class="category-badge">Matcha Store</span></td>
                            <td>95</td>
                            <td>Traditional handcrafted bamboo chasen and scoop set.</td>
                            <td class="actions-cell">
                                <button type="button" class="edit-btn">Edit</button>
                                <button type="button" class="delete-btn">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- القسم 3: نموذج إضافة / تعديل منتج -->
        <section class="card-box add-item-section" id="form-section">
            <div class="section-title-wrap form-header-border">
                <span class="title-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                </span>
                <h2 id="form-title">Add New Product</h2>
            </div>

            <form method="POST" action="dashboard.php" class="product-form" id="product-form" novalidate>
                <div class="form-group">
                    <label for="item-name">Product Name *</label>
                    <input type="text" id="item-name" name="name" placeholder="e.g., Strawberry Matcha" required>
                    <small class="error-msg" id="item-name-error"></small>
                </div>

                <div class="form-group">
                    <label for="item-category">Category *</label>
                    <select id="item-category" name="category" required>
                        <option value="">-- Select Category --</option>
                        <option value="Drinks">Drinks</option>
                        <option value="Desserts">Desserts</option>
                        <option value="Matcha Store">Matcha Store</option>
                    </select>
                    <small class="error-msg" id="item-category-error"></small>
                </div>

                <div class="form-group">
                    <label for="item-price">Price (SAR) *</label>
                    <input type="number" id="item-price" name="price" step="0.5" min="1" placeholder="e.g., 26" required>
                    <small class="error-msg" id="item-price-error"></small>
                </div>

                <div class="form-group full-width">
                    <label for="item-desc">Description *</label>
                    <textarea id="item-desc" name="description" rows="3" placeholder="Short description of the product..." required></textarea>
                    <small class="error-msg" id="item-desc-error"></small>
                </div>

                <div class="form-actions full-width">
                    <button type="submit" id="save-product-btn" name="add_product" class="primary-btn">Add Product</button>
                    <button type="button" id="cancel-edit-btn" class="secondary-btn hidden">Cancel Edit</button>
                </div>

                <div id="form-status" class="success-msg full-width"></div>
            </form>
        </section>

    </main>

<div id="footer-placeholder"></div>

    <script src="js/dashboard.js?v=2"></script>
</body>
</html>



