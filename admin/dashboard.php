<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: ../login.php');
    exit;
}

$stats_query = "SELECT 
    (SELECT COUNT(*) FROM products) as total_products,
    (SELECT COUNT(*) FROM orders) as total_orders,
    (SELECT COUNT(*) FROM products WHERE stock_quantity < 10) as low_stock,
    (SELECT SUM(total_amount) FROM orders) as total_revenue,
    (SELECT COUNT(*) FROM orders WHERE status = 'pending') as pending_orders,
    (SELECT COUNT(*) FROM users WHERE is_admin = 0) as total_customers";

$stats_result = $conn->query($stats_query);
if ($stats_result === false) {
    die('Query error: ' . $conn->error);
}
$stats = $stats_result->fetch_assoc();

$recent_orders_query = "SELECT o.order_id, o.order_id_display, u.fullname, u.email, o.total_amount, o.status, o.created_at 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.user_id 
                        ORDER BY o.created_at DESC LIMIT 5";
$recent_orders = $conn->query($recent_orders_query);

$low_stock_query = "SELECT product_id, product_name, stock_quantity, price 
                    FROM products 
                    WHERE stock_quantity < 10 
                    ORDER BY stock_quantity ASC LIMIT 5";
$low_stock = $conn->query($low_stock_query);

$messages_query = "SELECT message_id, name, email, subject, read_status, created_at 
                   FROM contact_messages 
                   ORDER BY created_at DESC LIMIT 5";
$messages = $conn->query($messages_query);

$toast_message = '';
$toast_type = '';
if (isset($_GET['success'])) {
    $toast_message = 'Operation completed successfully!';
    $toast_type = 'success';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SportGear</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <section class="section">
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
                <p>Welcome <?php echo htmlspecialchars($_SESSION['fullname']); ?>! Here's your store overview.</p>
            </div>

            <div class="admin-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Products</div>
                    <div class="stat-value"><?php echo $stats['total_products']; ?></div>
                    <div class="stat-desc">Active listings</div>
                </div>

                <div class="stat-card stat-green">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value"><?php echo $stats['total_orders']; ?></div>
                    <div class="stat-desc">All time</div>
                </div>

                <div class="stat-card stat-warning">
                    <div class="stat-label">Pending Orders</div>
                    <div class="stat-value"><?php echo $stats['pending_orders']; ?></div>
                    <div class="stat-desc">Need processing</div>
                </div>

                <div class="stat-card stat-danger">
                    <div class="stat-label">Low Stock Items</div>
                    <div class="stat-value"><?php echo $stats['low_stock']; ?></div>
                    <div class="stat-desc">Below 10 units</div>
                </div>

                <div class="stat-card stat-info">
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-value">£<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></div>
                    <div class="stat-desc">All time</div>
                </div>

                <div class="stat-card stat-purple">
                    <div class="stat-label">Total Customers</div>
                    <div class="stat-value"><?php echo $stats['total_customers']; ?></div>
                    <div class="stat-desc">Registered users</div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Recent Orders</h2>
            <p class="section-subtitle">Latest customer purchases</p>

            <?php
            if ($recent_orders && $recent_orders->num_rows > 0) {
                while ($order = $recent_orders->fetch_assoc()) {
                    $status_class = 'status-' . strtolower($order['status']);
                    $order_display_id = !empty($order['order_id_display']) 
                        ? $order['order_id_display'] 
                        : 'ORD-' . str_pad($order['order_id'], 6, '0', STR_PAD_LEFT);
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <span class="order-id"><?php echo htmlspecialchars($order_display_id); ?></span>
                            <span class="order-status <?php echo $status_class; ?>"><?php echo ucfirst($order['status']); ?></span>
                        </div>
                        <div class="order-details">
                            <div class="detail-item">
                                <span class="detail-label">Customer</span>
                                <span class="detail-value"><?php echo htmlspecialchars($order['fullname']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Email</span>
                                <span class="detail-value"><?php echo htmlspecialchars($order['email']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Date</span>
                                <span class="detail-value"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Total</span>
                                <span class="detail-value">£<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                        </div>
                        <div class="order-total">£<?php echo number_format($order['total_amount'], 2); ?></div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty-state">No orders yet</p>';
            }
            ?>
        </section>

        <section class="section">
            <h2 class="section-title">Low Stock Products</h2>
            <p class="section-subtitle">Products that need restocking</p>

            <?php
            if ($low_stock && $low_stock->num_rows > 0) {
                ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Stock</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($product = $low_stock->fetch_assoc()): 
                            $stock_class = ($product['stock_quantity'] <= 5) ? 'stock-critical' : 'stock-warning';
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                <td class="<?php echo $stock_class; ?>">
                                    <?php echo $product['stock_quantity']; ?> units
                                </td>
                                <td>£<?php echo number_format($product['price'], 2); ?></td>
                                <td><a href="products.php" class="btn btn-primary btn-small">Update Stock</a></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php
            } else {
                echo '<p class="empty-state">All products have sufficient stock</p>';
            }
            ?>
        </section>

        <section class="section">
            <h2 class="section-title">Recent Contact Messages</h2>
            <p class="section-subtitle">Customer inquiries and feedback</p>

            <?php
            if ($messages && $messages->num_rows > 0) {
                while ($message = $messages->fetch_assoc()) {
                    $read_class = $message['read_status'] ? 'badge-read' : 'badge-unread';
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <span class="order-id"><?php echo htmlspecialchars($message['name']); ?></span>
                            <span class="badge <?php echo $read_class; ?>"><?php echo $message['read_status'] ? 'Read' : 'Unread'; ?></span>
                        </div>
                        <div class="order-details">
                            <div class="detail-item">
                                <span class="detail-label">Subject</span>
                                <span class="detail-value"><?php echo htmlspecialchars($message['subject']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Email</span>
                                <span class="detail-value"><?php echo htmlspecialchars($message['email']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Date</span>
                                <span class="detail-value"><?php echo date('M d, Y H:i', strtotime($message['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty-state">No messages</p>';
            }
            ?>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../js/main.js"></script>
    <script>
        <?php if ($toast_message): ?>
            showToast('<?php echo addslashes(htmlspecialchars($toast_message)); ?>', '<?php echo $toast_type; ?>');
        <?php endif; ?>
    </script>
</body>
</html>