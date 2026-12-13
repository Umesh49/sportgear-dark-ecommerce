<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['order_id']) ? trim($_GET['order_id']) : '';

if (empty($order_id)) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("SELECT o.*, u.fullname, u.email, u.phone 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.user_id 
                        WHERE o.order_id_display = ? AND o.user_id = ?");
$user_id = $_SESSION['user_id'];
$stmt->bind_param("si", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$order = $result->fetch_assoc();
$stmt->close();

$items_stmt = $conn->prepare("SELECT oi.*, p.product_name, p.category 
                              FROM order_items oi 
                              JOIN products p ON oi.product_id = p.product_id 
                              WHERE oi.order_id = ?");
$items_stmt->bind_param("i", $order['order_id']);
$items_stmt->execute();
$items_result = $items_stmt->get_result();

$order_items = [];
while ($item = $items_result->fetch_assoc()) {
    $order_items[] = $item;
}
$items_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Confirmation - SportGear</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <div class="container fade-in">
    <section class="section order-confirmation-header">
      <div class="confirmation-card">
        <h1>Order Confirmed!</h1>
        <p class="confirmation-message">
          Thank you for your purchase, 
          <span class="highlighted-text"><?php echo htmlspecialchars($order['fullname']); ?></span>!
        </p>
        <p class="confirmation-subtext">Your order has been received and will be processed shortly.</p>
      </div>
    </section>

    <section class="section slide-up">
      <div class="form-container order-details-container">
        <h3>Order Information</h3>
        <div class="order-details-grid">
          <div class="order-detail-item">
            <span class="detail-label">Order ID</span>
            <span class="detail-value"><?php echo htmlspecialchars($order['order_id_display']); ?></span>
          </div>
          <div class="order-detail-item">
            <span class="detail-label">Order Date</span>
            <span class="detail-value"><?php echo date('F d, Y \a\t g:i A', strtotime($order['created_at'])); ?></span>
          </div>
          <div class="order-detail-item">
            <span class="detail-label">Status</span>
            <span class="order-status status-<?php echo strtolower($order['status']); ?>">
              <?php echo ucfirst($order['status']); ?>
            </span>
          </div>
          <div class="order-detail-item">
            <span class="detail-label">Estimated Delivery</span>
            <span class="detail-value">5–7 business days</span>
          </div>
          <div class="order-detail-item">
            <span class="detail-label">Total Amount</span>
            <span class="detail-value detail-total">£<?php echo number_format($order['total_amount'], 2); ?></span>
          </div>
        </div>
      </div>

      <div class="form-container shipping-info">
        <h3>Shipping Address</h3>
        <div class="shipping-info-inline">
          <span class="shipping-field"><?php echo htmlspecialchars($order['fullname']); ?></span>
          <span class="separator">•</span>
          <span class="shipping-field"><?php echo htmlspecialchars($order['shipping_address']); ?></span>
          <span class="separator">•</span>
          <span class="shipping-field">
            <?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['postcode']); ?>
          </span>
          <span class="separator">•</span>
          <span class="shipping-field"><?php echo htmlspecialchars($order['country']); ?></span>
          <span class="separator">•</span>
          <span class="shipping-field"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></span>
        </div>
      </div>
    </section>

    <section class="section">
      <h2 class="section-title">Order Items</h2>
      <div class="table-wrapper">
        <table class="order-items-table">
          <thead>
            <tr>
              <th>Product</th>
              <th class="center">Quantity</th>
              <th class="right">Price</th>
              <th class="right">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($order_items as $item): ?>
              <tr>
                <td>
                  <strong class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></strong><br>
                  <small class="item-category"><?php echo htmlspecialchars($item['category']); ?></small>
                </td>
                <td class="center"><?php echo $item['quantity']; ?></td>
                <td class="right">£<?php echo number_format($item['price'], 2); ?></td>
                <td class="right">£<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="section confirmation-footer">
      <a href="index.php" class="btn btn-primary">Continue Shopping</a>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>
  <script src="js/main.js"></script>
</body>
</html>
