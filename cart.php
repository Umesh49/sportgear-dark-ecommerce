<?php
require_once 'config/database.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_items = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['product_id'];
        $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $item_total = $product['price'] * $item['quantity'];
            $subtotal += $item_total;
            $cart_items[] = array_merge($product, ['quantity' => $item['quantity'], 'item_total' => $item_total]);
        }
        $stmt->close();
    }
}

$tax_rate = 0.16;
$tax = $subtotal * $tax_rate;
$shipping = $subtotal > 100 ? 0 : 10;
$total = $subtotal + $tax + $shipping;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="cart-page-header">
            <h1>Shopping Cart</h1>
            <p>Review your items before checkout</p>
        </div>

        <?php if (!empty($cart_items)): ?>
            <div class="cart-layout">
                <div class="cart-container" id="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item" data-product-id="<?php echo $item['product_id']; ?>">
                            <div class="cart-item-image">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" width="130" height="130" loading="lazy">
                            </div>
                            <div class="cart-item-details">
                                <div class="cart-item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                <div class="cart-item-category"><?php echo htmlspecialchars($item['category']); ?></div>
                                <div class="cart-item-price">£<?php echo number_format($item['price'], 2); ?></div>
                                <div class="quantity-control">
                                    <button onclick="updateQuantity(<?php echo $item['product_id']; ?>, -1)">−</button>
                                    <input type="number" value="<?php echo $item['quantity']; ?>" min="1" class="qty-input" readonly>
                                    <button onclick="updateQuantity(<?php echo $item['product_id']; ?>, 1)">+</button>
                                </div>
                            </div>
                            <div class="cart-item-remove">
                                <button class="btn-remove" onclick="removeItem(<?php echo $item['product_id']; ?>)">Remove</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">£<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span id="shipping">£<?php echo number_format($shipping, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span id="tax">£<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span id="total">£<?php echo number_format($total, 2); ?></span>
                    </div>
                   <button class="btn btn-primary btn-full-width btn-block" onclick="proceedToCheckout()">
                      Proceed to Checkout
                    </button>
                    <a href="products.php" class="btn btn-secondary btn-full-width btn-block-sm">
                      Continue Shopping
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-content">
                    <div class="empty-cart-icon">🛒</div>
                    <h2>Your Cart is Empty</h2>
                    <p>Looks like you haven't added any items yet. Start shopping to fill your cart!</p>
                    <a href="products.php" class="btn btn-primary">Start Shopping</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if (empty($cart_items)): ?>
                showToast('Your cart is currently empty', 'warning');
            <?php endif; ?>
        });
    </script>
</body>
</html>
