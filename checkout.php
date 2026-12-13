<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$cart_items = [];
$subtotal = 0;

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

$tax_rate = 0.16;
$tax = $subtotal * $tax_rate;
$shipping = $subtotal > 100 ? 0 : 10;
$total = $subtotal + $tax + $shipping;

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $postcode = trim($_POST['postcode'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $cardname = trim($_POST['cardname'] ?? '');
    $cardnumber = trim(str_replace(' ', '', $_POST['cardnumber'] ?? ''));
    $expiry = trim($_POST['expiry'] ?? '');
    $cvv = trim($_POST['cvv'] ?? '');
    $terms = isset($_POST['terms']);

    if ($fullname === '') $errors[] = 'Full name is required';
    if ($email === '') $errors[] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
    if ($phone === '') $errors[] = 'Phone is required';
    if ($address === '') $errors[] = 'Address is required';
    if ($city === '') $errors[] = 'City is required';
    if ($postcode === '') $errors[] = 'Postcode is required';
    if ($country === '') $errors[] = 'Country is required';
    if ($cardname === '') $errors[] = 'Cardholder name is required';
    if (!preg_match('/^\d{13,19}$/', $cardnumber)) $errors[] = 'Invalid card number';
    if (!preg_match('/^\d{2}\/\d{2}$/', $expiry)) $errors[] = 'Invalid expiry date (MM/YY)';
    if (!preg_match('/^\d{3,4}$/', $cvv)) $errors[] = 'Invalid CVV';
    if (!$terms) $errors[] = 'You must agree to the Terms & Conditions';

    if (empty($errors)) {
        $user_id = $_SESSION['user_id'];
        $order_id = 'ORD-' . date('Ymd') . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        $stmt = $conn->prepare("INSERT INTO orders (user_id, order_id_display, total_amount, shipping_address, city, postcode, country, phone, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");

        if ($stmt) {
            $stmt->bind_param("isdsssss", $user_id, $order_id, $total, $address, $city, $postcode, $country, $phone);
            if ($stmt->execute()) {
                $order_db_id = $conn->insert_id;
                foreach ($cart_items as $item) {
                    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt2->bind_param("iiii", $order_db_id, $item['product_id'], $item['quantity'], $item['price']);
                    $stmt2->execute();
                    $stmt2->close();
                }
                $_SESSION['cart'] = [];
                $_SESSION['cartItems'] = 0;
                $_SESSION['last_order_id'] = $order_id;
                $success = 'Order placed successfully! Redirecting...';
            } else {
                $errors[] = 'Order failed: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="checkout-page-header">
            <h1>Checkout</h1>
            <p>Complete your order securely with SportGear</p>
        </div>

        <div class="checkout-layout">
            <div class="checkout-form-section">
                <form method="POST" id="checkout-form" novalidate>
                    <div class="form-container">
                        <h2>Shipping Information</h2>

                        <div class="form-group">
                            <label for="fullname">Full Name *</label>
                            <input type="text" id="fullname" name="fullname" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                            <span class="error-message" id="fullname-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            <span class="error-message" id="email-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            <span class="error-message" id="phone-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="address">Street Address *</label>
                            <input type="text" id="address" name="address" required value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                            <span class="error-message" id="address-error"></span>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" required value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                                <span class="error-message" id="city-error"></span>
                            </div>
                            <div class="form-group">
                                <label for="postcode">Postcode *</label>
                                <input type="text" id="postcode" name="postcode" required value="<?php echo htmlspecialchars($_POST['postcode'] ?? ''); ?>">
                                <span class="error-message" id="postcode-error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="country">Country *</label>
                            <select id="country" name="country" required>
                                <option value="">Select Country</option>
                                <option value="UK" <?php echo (($_POST['country'] ?? '') === 'UK') ? 'selected' : ''; ?>>United Kingdom</option>
                                <option value="US" <?php echo (($_POST['country'] ?? '') === 'US') ? 'selected' : ''; ?>>United States</option>
                                <option value="CA" <?php echo (($_POST['country'] ?? '') === 'CA') ? 'selected' : ''; ?>>Canada</option>
                                <option value="AU" <?php echo (($_POST['country'] ?? '') === 'AU') ? 'selected' : ''; ?>>Australia</option>
                                <option value="DE" <?php echo (($_POST['country'] ?? '') === 'DE') ? 'selected' : ''; ?>>Germany</option>
                                <option value="FR" <?php echo (($_POST['country'] ?? '') === 'FR') ? 'selected' : ''; ?>>France</option>
                            </select>
                            <span class="error-message" id="country-error"></span>
                        </div>
                    </div>

                    <div class="form-container">
                        <h2>Payment Information</h2>

                        <div class="form-group">
                            <label for="cardname">Cardholder Name *</label>
                            <input type="text" id="cardname" name="cardname" required value="<?php echo htmlspecialchars($_POST['cardname'] ?? ''); ?>">
                            <span class="error-message" id="cardname-error"></span>
                        </div>

                        <div class="form-group">
                            <label for="cardnumber">Card Number *</label>
                            <input type="text" id="cardnumber" name="cardnumber" maxlength="19" required value="<?php echo htmlspecialchars($_POST['cardnumber'] ?? ''); ?>">
                            <span class="error-message" id="cardnumber-error"></span>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="expiry">Expiry Date *</label>
                                <input type="text" id="expiry" name="expiry" maxlength="5" required value="<?php echo htmlspecialchars($_POST['expiry'] ?? ''); ?>">
                                <span class="error-message" id="expiry-error"></span>
                            </div>
                            <div class="form-group">
                                <label for="cvv">CVV *</label>
                                <input type="text" id="cvv" name="cvv" maxlength="4" required value="<?php echo htmlspecialchars($_POST['cvv'] ?? ''); ?>">
                                <span class="error-message" id="cvv-error"></span>
                            </div>
                        </div>

                        <div class="form-group checkbox">
                            <input type="checkbox" id="terms" name="terms" required <?php echo (isset($_POST['terms'])) ? 'checked' : ''; ?>>
                            <label for="terms" class="checkbox-label">I agree to the Terms & Conditions and Privacy Policy</label>
                            <span class="error-message" id="terms-error"></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full-width checkout-btn">Complete Order</button>
                </form>
            </div>

            <div class="checkout-summary">
                <h3>Order Summary</h3>
                <div class="checkout-items" id="checkout-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="checkout-item">
                            <div class="item-info">
                                <span class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                <span class="item-qty">Qty: <?php echo $item['quantity']; ?></span>
                            </div>
                            <span class="item-price">£<?php echo number_format($item['item_total'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-row"><span>Subtotal:</span><span>£<?php echo number_format($subtotal, 2); ?></span></div>
                <div class="summary-row"><span>Shipping:</span><span>£<?php echo number_format($shipping, 2); ?></span></div>
                <div class="summary-row"><span>Tax (16% VAT):</span><span>£<?php echo number_format($tax, 2); ?></span></div>
                <div class="summary-row total"><span>Total:</span><span>£<?php echo number_format($total, 2); ?></span></div>

                <div class="security-badge">
                    <span class="badge-icon">🔒</span>
                    <span class="badge-text">Secure payment by Stripe</span>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    showToast("<?php echo addslashes($error); ?>", 'error');
                <?php endforeach; ?>
            <?php elseif (!empty($success)): ?>
                showToast("<?php echo addslashes($success); ?>", 'success');
                setTimeout(() => window.location.href = "order-confirmation.php?order_id=<?php echo urlencode($_SESSION['last_order_id'] ?? ''); ?>", 1500);
            <?php endif; ?>
        });
    </script>
</body>
</html>
