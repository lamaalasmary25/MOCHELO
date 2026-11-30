
<?php

require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/json; charset=utf-8');

// =========================
// JSON RESPONSE
// =========================

function respond($success, $message, $extra = [], $status = 200)
{
    http_response_code($status);

    echo json_encode(
        array_merge([
            'success' => $success,
            'message' => $message
        ], $extra),
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

// =========================
// REQUEST VALIDATION
// =========================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', [], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    respond(false, 'Invalid request data.', [], 400);
}

// Customer information
$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$email = trim($data['email'] ?? '');
$address = trim($data['address'] ?? '');
$notes = trim($data['notes'] ?? '');

$payment = trim($data['payment_method'] ?? '');
$promo = strtoupper(trim($data['promo_code'] ?? ''));

$items = $data['items'] ?? [];

// =========================
// CUSTOMER VALIDATION
// =========================

if ($name === '' || $address === '') {
    respond(false, 'Please enter your name and address.', [], 422);
}

if (!preg_match('/^05\d{8}$/', $phone)) {
    respond(false, 'Please enter a valid Saudi phone number.', [], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Please enter a valid email address.', [], 422);
}

// =========================
// PAYMENT VALIDATION
// =========================

$allowedPayments = [
    'Cash on Delivery',
    'Mada / Credit Card',
    'Apple Pay'
];

if (!in_array($payment, $allowedPayments, true)) {
    respond(false, 'Invalid payment method.', [], 422);
}

// =========================
// CART VALIDATION
// =========================

if (!is_array($items) || count($items) === 0) {
    respond(false, 'Your cart is empty.', [], 422);
}

if (count($items) > 100) {
    respond(false, 'Too many products in the order.', [], 422);
}

// Validate product IDs and quantities.
$quantities = [];

foreach ($items as $item) {

    if (!is_array($item)) {
        respond(false, 'Invalid product information.', [], 422);
    }

    $id = filter_var(
        $item['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $quantity = filter_var(
        $item['quantity'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $id === false ||
        $id <= 0 ||
        $quantity === false ||
        $quantity < 1 ||
        $quantity > 20
    ) {
        respond(false, 'Invalid product or quantity.', [], 422);
    }

    $quantities[$id] = ($quantities[$id] ?? 0) + $quantity;

    if ($quantities[$id] > 20) {
        respond(
            false,
            'Maximum quantity per product is 20.',
            [],
            422
        );
    }
}

// =========================
// SAVE ORDER
// =========================

try {

    $pdo->beginTransaction();

    // Get real product prices from the database.
    $ids = array_keys($quantities);

    $placeholders = implode(
        ',',
        array_fill(0, count($ids), '?')
    );

    $stmt = $pdo->prepare("
        SELECT id, name, price
        FROM products
        WHERE id IN ($placeholders)
    ");

    $stmt->execute($ids);

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Check that all requested products exist.
    if (count($products) !== count($ids)) {

        $pdo->rollBack();

        respond(
            false,
            'One or more products are no longer available.',
            [],
            422
        );
    }

    // =========================
    // CALCULATE TOTALS
    // =========================

    $subtotal = 0;
    $orderProducts = [];

    foreach ($products as $product) {

        $id = (int) $product['id'];

        $quantity = $quantities[$id];

        $price = (float) $product['price'];

        if (!is_finite($price) || $price < 0) {
            throw new RuntimeException('Invalid product price.');
        }

        $itemSubtotal = round($price * $quantity, 2);

        $subtotal += $itemSubtotal;

        $orderProducts[] = [
            'id' => $id,
            'name' => $product['name'],
            'price' => $price,
            'quantity' => $quantity,
            'subtotal' => $itemSubtotal
        ];
    }

    $subtotal = round($subtotal, 2);

    // Delivery fee
    $deliveryFee = 10.00;

    // Discount
    $discountAmount = 0;

    if ($promo === 'MOCHELO10') {

        $discountAmount = round(
            $subtotal * 0.10,
            2
        );

    } else {

        $promo = '';
    }

    // Final total
    $total = round(
        $subtotal + $deliveryFee - $discountAmount,
        2
    );

    // =========================
    // INSERT ORDER
    // =========================

    $orderStmt = $pdo->prepare("
        INSERT INTO orders (
            customer_name,
            phone,
            email,
            address,
            notes,
            payment_method,
            promo_code,
            subtotal,
            delivery_fee,
            discount_amount,
            total
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $orderStmt->execute([
        $name,
        $phone,
        $email,
        $address,
        $notes,
        $payment,
        $promo !== '' ? $promo : null,
        $subtotal,
        $deliveryFee,
        $discountAmount,
        $total
    ]);

    $orderId = (int) $pdo->lastInsertId();

    // =========================
    // INSERT ORDER ITEMS
    // =========================

    $itemStmt = $pdo->prepare("
        INSERT INTO order_items (
            order_id,
            product_id,
            product_name,
            unit_price,
            quantity,
            item_subtotal
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($orderProducts as $product) {

        $itemStmt->execute([
            $orderId,
            $product['id'],
            $product['name'],
            $product['price'],
            $product['quantity'],
            $product['subtotal']
        ]);
    }

    // =========================
    // COMMIT TRANSACTION
    // =========================

    $pdo->commit();

    respond(
        true,
        'Your order has been placed successfully.',
        [
            'order_id' => $orderId,
            'total' => number_format($total, 2, '.', '')
        ]
    );

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    respond(
        false,
        'Unable to place your order. Please try again.',
        [],
        500
    );
}
