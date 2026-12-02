
<?php
require_once __DIR__ . '/includes/db.php';

$message = '';
$error = '';

// التصنيفات الموجودة في قاعدة البيانات
$categories = [
    'Matcha',
    'Fruity Matcha',
    'Coffee',
    'Cakes',
    'Cookies',
    'Pastries',
    'Matcha Powder',
    'Matcha Tools',
    'Matcha Set'
];

// تنفيذ الإضافة والتعديل والحذف
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    try {

        // إضافة منتج
        if ($action === 'add') {

            $name = trim($_POST['name'] ?? '');
            $category = $_POST['category'] ?? '';
            $price = $_POST['price'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $image = trim($_POST['image'] ?? '');

            if (
                $name === '' ||
                $description === '' ||
                !in_array($category, $categories, true) ||
                !is_numeric($price) ||
                (float)$price <= 0
            ) {
                throw new Exception('Please enter valid product information.');
            }

            $stmt = $pdo->prepare("
                INSERT INTO products
                (name, description, category, price, image)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $description,
                $category,
                $price,
                $image
            ]);

            header('Location: dashboard.php?status=added');
            exit;
        }

        // تعديل منتج
        if ($action === 'update') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $name = trim($_POST['name'] ?? '');
            $category = $_POST['category'] ?? '';
            $price = $_POST['price'] ?? '';
            $description = trim($_POST['description'] ?? '');
            $image = trim($_POST['image'] ?? '');

            if (
                !$id ||
                $name === '' ||
                $description === '' ||
                !in_array($category, $categories, true) ||
                !is_numeric($price) ||
                (float)$price <= 0
            ) {
                throw new Exception('Please enter valid product information.');
            }

            $stmt = $pdo->prepare("
                UPDATE products
                SET name = ?,
                    description = ?,
                    category = ?,
                    price = ?,
                    image = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name,
                $description,
                $category,
                $price,
                $image,
                $id
            ]);

            header('Location: dashboard.php?status=updated');
            exit;
        }

        // حذف منتج
        if ($action === 'delete') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if (!$id) {
                throw new Exception('Invalid product ID.');
            }

            $stmt = $pdo->prepare("
                DELETE FROM products WHERE id = ?
            ");

            $stmt->execute([$id]);

            header('Location: dashboard.php?status=deleted');
            exit;
        }

        // حذف رسالة تواصل
        if ($action === 'delete_message') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if (!$id) {
                throw new Exception('Invalid message ID.');
            }

            $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
            $stmt->execute([$id]);

            header('Location: dashboard.php?status=message_deleted#messages');
            exit;
        }

        // تحديث حالة الطلب
        if ($action === 'update_order_status') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $orderStatus = $_POST['order_status'] ?? '';
            $allowedOrderStatuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];

            if (!$id || !in_array($orderStatus, $allowedOrderStatuses, true)) {
                throw new Exception('Invalid order information.');
            }

            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$orderStatus, $id]);

            header('Location: dashboard.php?status=order_updated#orders');
            exit;
        }

        // حذف طلب (وتُحذف عناصره تلقائياً بسبب ON DELETE CASCADE)
        if ($action === 'delete_order') {

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if (!$id) {
                throw new Exception('Invalid order ID.');
            }

            $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
            $stmt->execute([$id]);

            header('Location: dashboard.php?status=order_deleted#orders');
            exit;
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// رسائل نجاح العمليات
if (isset($_GET['status'])) {

    $statuses = [
        'added' => 'Product added successfully!',
        'updated' => 'Product updated successfully!',
        'deleted' => 'Product deleted successfully!',
        'message_deleted' => 'Contact message deleted successfully!',
        'order_updated' => 'Order status updated successfully!',
        'order_deleted' => 'Order deleted successfully!'
    ];

    $message = $statuses[$_GET['status']] ?? '';
}

// إحصائيات المنتجات
$totalProducts = (int)$pdo->query("
    SELECT COUNT(*) FROM products
")->fetchColumn();

$totalDrinks = (int)$pdo->query("
    SELECT COUNT(*) FROM products
    WHERE category IN ('Matcha', 'Fruity Matcha', 'Coffee')
")->fetchColumn();

$totalDesserts = (int)$pdo->query("
    SELECT COUNT(*) FROM products
    WHERE category IN ('Cakes', 'Cookies', 'Pastries')
")->fetchColumn();

$totalStore = (int)$pdo->query("
    SELECT COUNT(*) FROM products
    WHERE category IN ('Matcha Powder', 'Matcha Tools', 'Matcha Set')
")->fetchColumn();

// البحث عن المنتجات
$search = trim($_GET['search'] ?? '');

if ($search !== '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM products
        WHERE name LIKE ?
           OR category LIKE ?
           OR description LIKE ?
        ORDER BY id DESC
    ");

    $keyword = "%$search%";

    $stmt->execute([
        $keyword,
        $keyword,
        $keyword
    ]);

    $products = $stmt->fetchAll();

} else {

    $stmt = $pdo->query("
        SELECT *
        FROM products
        ORDER BY id DESC
    ");

    $products = $stmt->fetchAll();
}

// جلب بيانات المنتج للتعديل
$editProduct = null;

if (isset($_GET['edit'])) {

    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($editId) {

        $stmt = $pdo->prepare("
            SELECT *
            FROM products
            WHERE id = ?
        ");

        $stmt->execute([$editId]);
        $editProduct = $stmt->fetch();
    }
}

// جلب رسائل التواصل
$contactMessages = $pdo->query("
    SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// جلب الطلبات
$orders = $pdo->query("
    SELECT * FROM orders ORDER BY created_at DESC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// جلب عناصر جميع الطلبات
$orderItemsByOrder = [];
$orderItems = $pdo->query("
    SELECT order_id, product_name, unit_price, quantity, item_subtotal
    FROM order_items ORDER BY order_id DESC, id ASC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($orderItems as $orderItem) {
    $orderItemsByOrder[$orderItem['order_id']][] = $orderItem;
}

// حالات الطلب المتاحة
$orderStatuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];

// حماية النصوص عند عرضها
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MOCHELO | Dashboard</title>

    <link rel="icon" href="assets/favicon.png">

    <!-- ملف تنسيق الهيدر والفوتر -->
    <link rel="stylesheet" href="css/home.css">

    <!-- ملف تنسيق لوحة التحكم -->
    <link rel="stylesheet" href="css/dashboard.css?v=6">

</head>

<body>

    <!-- الهيدر وشريط الخصم -->
    <?php include __DIR__ . '/includes/header.php'; ?>


    <!-- Dashboard Banner -->
    <section class="page-banner">

        <p class="subtitle">ADMIN PANEL</p>

        <h1>MOCHELO Dashboard</h1>

        <p class="banner-desc">
            Manage menu items, search products, and update store inventory.
        </p>

    </section>


    <main class="dashboard-container">

        <!-- رسائل النجاح والخطأ -->

        <?php if ($message): ?>

            <div class="success-msg">
                <?= h($message) ?>
            </div>

        <?php endif; ?>


        <?php if ($error): ?>

            <div class="error-msg">
                <?= h($error) ?>
            </div>

        <?php endif; ?>


        <!-- إحصائيات المنتجات -->

        <section class="stats-grid">

            <div class="stat-card">

                <span class="stat-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">

                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.73z"/>

                    </svg>

                </span>

                <div>

                    <p class="stat-label">Total Products</p>

                    <h3 id="stat-total">
                        <?= $totalProducts ?>
                    </h3>

                </div>

            </div>


            <div class="stat-card">

                <span class="stat-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">

                        <path d="M18 8h1a4 4 0 0 1 0 8h-1"/>

                        <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>

                    </svg>

                </span>

                <div>

                    <p class="stat-label">Drinks</p>

                    <h3 id="stat-drinks">
                        <?= $totalDrinks ?>
                    </h3>

                </div>

            </div>


            <div class="stat-card">

                <span class="stat-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">

                        <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/>

                        <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/>

                        <path d="M2 21h20"/>

                    </svg>

                </span>

                <div>

                    <p class="stat-label">Desserts</p>

                    <h3 id="stat-desserts">
                        <?= $totalDesserts ?>
                    </h3>

                </div>

            </div>


            <div class="stat-card">

                <span class="stat-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">

                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>

                        <line x1="3" y1="6" x2="21" y2="6"/>

                        <path d="M16 10a4 4 0 0 1-8 0"/>

                    </svg>

                </span>

                <div>

                    <p class="stat-label">Matcha Store</p>

                    <h3 id="stat-store">
                        <?= $totalStore ?>
                    </h3>

                </div>

            </div>

        </section>


        <!-- جدول المنتجات والبحث -->

        <section class="card-box table-section">

            <div class="section-header-row">

                <div class="section-title-wrap">

                    <span class="title-icon" aria-hidden="true">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">

                            <line x1="8" y1="6" x2="21" y2="6"/>
                            <line x1="8" y1="12" x2="21" y2="12"/>
                            <line x1="8" y1="18" x2="21" y2="18"/>

                            <line x1="3" y1="6" x2="3.01" y2="6"/>
                            <line x1="3" y1="12" x2="3.01" y2="12"/>
                            <line x1="3" y1="18" x2="3.01" y2="18"/>

                        </svg>

                    </span>

                    <h2>All Products</h2>

                </div>


                <!-- نموذج البحث -->

                <form method="GET"
                      action="dashboard.php"
                      class="search-form"
                      id="search-form">

                    <input
                        type="text"
                        name="search"
                        id="search-input"
                        placeholder="Search by name, category, or description..."
                        value="<?= h($search) ?>"
                    >

                    <button type="submit" class="primary-btn small-btn">
                        Search
                    </button>

                    <a href="dashboard.php"
                       class="secondary-btn small-btn">
                        Show All
                    </a>

                </form>

            </div>


            <!-- جدول المنتجات -->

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

                        <?php if (count($products) > 0): ?>

                            <?php foreach ($products as $product): ?>

                                <tr>

                                    <td>
                                        <?= (int)$product['id'] ?>
                                    </td>

                                    <td>
                                        <?= h($product['name']) ?>
                                    </td>

                                    <td>

                                        <span class="category-badge">
                                            <?= h($product['category']) ?>
                                        </span>

                                    </td>

                                    <td>
                                        <?= number_format((float)$product['price'], 2) ?>
                                    </td>

                                    <td>
                                        <?= h($product['description']) ?>
                                    </td>

                                    <td class="actions-cell">

                                        <!-- زر التعديل -->

                                        <a
                                            href="dashboard.php?edit=<?= (int)$product['id'] ?>#form-section"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>


                                        <!-- زر الحذف -->

                                        <form
                                            method="POST"
                                            action="dashboard.php"
                                            style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this product?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="delete"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$product['id'] ?>"
                                            >

                                            <button type="submit" class="delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="6">
                                    No products found.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- CONTACT MESSAGES -->
        <section class="card-box table-section" id="messages">

            <div class="section-header-row">
                <div class="section-title-wrap">
                    <h2>Contact Messages</h2>
                </div>
                <span class="section-count"><?= count($contactMessages) ?> messages</span>
            </div>

            <div class="table-wrapper">
                <table class="admin-data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($contactMessages): ?>
                            <?php foreach ($contactMessages as $contactMessage): ?>
                                <tr>
                                    <td><?= (int)$contactMessage['id'] ?></td>
                                    <td><?= h($contactMessage['name']) ?></td>
                                    <td><a href="mailto:<?= h($contactMessage['email']) ?>"><?= h($contactMessage['email']) ?></a></td>
                                    <td><?= h($contactMessage['subject']) ?></td>
                                    <td class="long-text-cell"><?= nl2br(h($contactMessage['message'])) ?></td>
                                    <td><?= h($contactMessage['created_at']) ?></td>
                                    <td>
                                        <form method="POST" action="dashboard.php#messages">
                                            <input type="hidden" name="action" value="delete_message">
                                            <input type="hidden" name="id" value="<?= (int)$contactMessage['id'] ?>">
                                            <button type="submit" class="delete-btn">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="empty-row">No contact messages yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>


        <!-- CUSTOMER ORDERS -->
        <section class="card-box table-section" id="orders">

            <div class="section-header-row">
                <div class="section-title-wrap">
                    <h2>Customer Orders</h2>
                </div>
                <span class="section-count"><?= count($orders) ?> orders</span>
            </div>

            <div class="table-wrapper">
                <table class="admin-data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Items</th>
                            <th>Payment</th>
                            <th>Total (SAR)</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($orders): ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?= (int)$order['id'] ?></td>
                                    <td>
                                        <strong><?= h($order['customer_name']) ?></strong>
                                        <?php if (!empty($order['notes'])): ?>
                                            <small class="order-note">Note: <?= h($order['notes']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="mailto:<?= h($order['email']) ?>"><?= h($order['email']) ?></a>
                                        <small class="order-note"><?= h($order['phone']) ?></small>
                                    </td>
                                    <td class="long-text-cell"><?= nl2br(h($order['address'])) ?></td>
                                    <td class="order-items-cell">
                                        <?php if (!empty($orderItemsByOrder[$order['id']])): ?>
                                            <?php foreach ($orderItemsByOrder[$order['id']] as $item): ?>
                                                <div>
                                                    <?= h($item['product_name']) ?> × <?= (int)$item['quantity'] ?>
                                                    <small><?= number_format((float)$item['item_subtotal'], 2) ?> SAR</small>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span>—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= h($order['payment_method']) ?>
                                        <?php if (!empty($order['promo_code'])): ?>
                                            <small class="order-note">Promo: <?= h($order['promo_code']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= number_format((float)$order['total'], 2) ?></strong>
                                        <small class="order-note">Subtotal: <?= number_format((float)$order['subtotal'], 2) ?></small>
                                        <small class="order-note">Delivery: <?= number_format((float)$order['delivery_fee'], 2) ?></small>
                                        <?php if ((float)$order['discount_amount'] > 0): ?>
                                            <small class="order-note">Discount: -<?= number_format((float)$order['discount_amount'], 2) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="order-status status-<?= strtolower(h($order['status'])) ?>"><?= h($order['status']) ?></span>
                                    </td>
                                    <td><?= h($order['created_at']) ?></td>
                                    <td class="order-actions-cell">
                                        <form method="POST" action="dashboard.php#orders" class="status-form">
                                            <input type="hidden" name="action" value="update_order_status">
                                            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
                                            <select name="order_status" aria-label="Order status">
                                                <?php foreach ($orderStatuses as $orderStatus): ?>
                                                    <option value="<?= h($orderStatus) ?>" <?= $order['status'] === $orderStatus ? 'selected' : '' ?>><?= h($orderStatus) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="edit-btn">Update</button>
                                        </form>
                                        <form method="POST" action="dashboard.php#orders">
                                            <input type="hidden" name="action" value="delete_order">
                                            <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
                                            <button type="submit" class="delete-btn">Delete Order</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10" class="empty-row">No orders yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>


        <!-- نموذج إضافة وتعديل المنتجات -->

        <section class="card-box add-item-section" id="form-section">

            <div class="section-title-wrap form-header-border">

                <span class="title-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">

                        <circle cx="12" cy="12" r="10"/>

                        <line x1="12" y1="8" x2="12" y2="16"/>

                        <line x1="8" y1="12" x2="16" y2="12"/>

                    </svg>

                </span>

                <h2 id="form-title">

                    <?= $editProduct ? 'Edit Product' : 'Add New Product' ?>

                </h2>

            </div>


            <form
                method="POST"
                action="dashboard.php"
                class="product-form"
                id="product-form"
            >

                <!-- تحديد العملية -->

                <input
                    type="hidden"
                    name="action"
                    value="<?= $editProduct ? 'update' : 'add' ?>"
                >


                <!-- رقم المنتج عند التعديل -->

                <?php if ($editProduct): ?>

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$editProduct['id'] ?>"
                    >

                <?php endif; ?>


                <!-- اسم المنتج -->

                <div class="form-group">

                    <label for="item-name">
                        Product Name *
                    </label>

                    <input
                        type="text"
                        id="item-name"
                        name="name"
                        placeholder="e.g., Strawberry Matcha"
                        value="<?= h($editProduct['name'] ?? '') ?>"
                        required
                    >

                </div>


                <!-- التصنيف -->

                <div class="form-group">

                    <label for="item-category">
                        Category *
                    </label>

                    <select
                        id="item-category"
                        name="category"
                        required
                    >

                        <option value="">
                            -- Select Category --
                        </option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= h($category) ?>"
                                <?= (
                                    isset($editProduct['category']) &&
                                    $editProduct['category'] === $category
                                ) ? 'selected' : '' ?>
                            >

                                <?= h($category) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- السعر -->

                <div class="form-group">

                    <label for="item-price">
                        Price (SAR) *
                    </label>

                    <input
                        type="number"
                        id="item-price"
                        name="price"
                        step="0.01"
                        min="0.01"
                        placeholder="e.g., 26"
                        value="<?= h($editProduct['price'] ?? '') ?>"
                        required
                    >

                </div>


                <!-- مسار الصورة -->

                <div class="form-group">

                    <label for="item-image">
                        Image Path
                    </label>

                    <input
                        type="text"
                        id="item-image"
                        name="image"
                        placeholder="assets/images/product.jpg"
                        value="<?= h($editProduct['image'] ?? '') ?>"
                    >

                </div>


                <!-- وصف المنتج -->

                <div class="form-group full-width">

                    <label for="item-desc">
                        Description *
                    </label>

                    <textarea
                        id="item-desc"
                        name="description"
                        rows="3"
                        placeholder="Short description of the product..."
                        required
                    ><?= h($editProduct['description'] ?? '') ?></textarea>

                </div>


                <!-- أزرار النموذج -->

                <div class="form-actions full-width">

                    <button
                        type="submit"
                        id="save-product-btn"
                        class="primary-btn"
                    >

                        <?= $editProduct ? 'Save Changes' : 'Add Product' ?>

                    </button>


                    <?php if ($editProduct): ?>

                        <a
                            href="dashboard.php"
                            id="cancel-edit-btn"
                            class="secondary-btn"
                        >
                            Cancel Edit
                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>

    </main>


    <!-- الفوتر -->

    <?php include __DIR__ . '/includes/footer.php'; ?>


    <!-- JavaScript الخاص بلوحة التحكم فقط -->

    <script src="js/dashboard.js?v=3"></script>

</body>
</html>
