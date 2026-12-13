<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: ../login.php');
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';

$query = "SELECT o.order_id, o.order_id_display, u.fullname, u.email, o.total_amount, o.status, o.created_at 
          FROM orders o 
          JOIN users u ON o.user_id = u.user_id 
          WHERE 1=1";

if (!empty($search)) {
    $search_term = '%' . $conn->real_escape_string($search) . '%';
    $query .= " AND (o.order_id_display LIKE '" . $search_term . "' OR u.fullname LIKE '" . $search_term . "' OR u.email LIKE '" . $search_term . "')";
}

if (!empty($status_filter) && in_array($status_filter, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
    $query .= " AND o.status = '" . $conn->real_escape_string($status_filter) . "'";
}

$query .= " ORDER BY o.created_at DESC";
$orders_result = $conn->query($query);
if ($orders_result === false) {
    die("Query error: " . $conn->error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];
    $order_id = intval($_POST['order_id'] ?? 0);

    if ($action === 'update_status' && $order_id > 0) {
        $new_status = $_POST['status'] ?? '';
        if (in_array($new_status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])) {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
            $stmt->bind_param("si", $new_status, $order_id);
            echo json_encode(
                $stmt->execute()
                    ? ['success' => true, 'message' => 'Order status updated successfully']
                    : ['success' => false, 'message' => 'Failed to update status']
            );
            $stmt->close();
        } else echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management - SportGear Admin</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <section class="section">
            <div class="admin-header">
                <h1>Orders Management</h1>
                <p>View and manage all customer orders</p>
            </div>
        </section>
        
        <section class="section">
            <div class="filter-container">
                <form method="GET" id="filter-form" class="filter-form">
                    <div class="filter-group">
                        <label for="search">Search by Order ID or Customer</label>
                        <input type="text" id="search" name="search" placeholder="Search by Order ID or Customer..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="filter-group">
                        <label for="status">Filter by Status</label>
                        <select id="status" name="status">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo ($status_filter === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo ($status_filter === 'processing') ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo ($status_filter === 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo ($status_filter === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo ($status_filter === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>

                    <div class="filter-buttons">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <button type="button" class="btn btn-secondary" onclick="clearFilters()">Clear</button>
                    </div>
                </form>
            </div>
        </section>
        
        <section class="section">
            <h2 class="section-title">All Orders</h2>
            <p class="section-subtitle">Complete order history and management</p>

            <?php if ($orders_result->num_rows > 0): ?>
                <?php while ($order = $orders_result->fetch_assoc()): 
                    $status_class = 'status-' . strtolower($order['status']);
                    $order_display_id = $order['order_id_display'] ?: 'ORD-' . str_pad($order['order_id'], 6, '0', STR_PAD_LEFT);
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

                    <div class="order-footer">
                        <span class="order-total">£<?php echo number_format($order['total_amount'], 2); ?></span>
                        <div class="order-actions">
                            <select class="status-select" onchange="updateOrderStatus(<?php echo $order['order_id']; ?>, this.value); this.value = '<?php echo $order['status']; ?>'">
                                <option value="">Update Status</option>
                                <option value="pending" <?php echo ($order['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo ($order['status'] === 'processing') ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo ($order['status'] === 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo ($order['status'] === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo ($order['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <button class="action-btn btn-mark" onclick="printOrder(<?php echo $order['order_id']; ?>)">Print</button>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty-state">No orders found matching your criteria.</p>
            <?php endif; ?>
        </section>
    </div>

    <?php include '../includes/footer.php'; ?>
    
    <script src="../js/main.js"></script>
    <script>
        function updateOrderStatus(orderId, status) {
            if (!status) return;
            
            const formData = new FormData();
            formData.append('action', 'update_status');
            formData.append('order_id', orderId);
            formData.append('status', status);

            fetch(window.location.pathname, { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    showToast(data.message, data.success ? 'success' : 'error');
                    if (data.success) setTimeout(() => location.reload(), 1000);
                })
                .catch(() => showToast('Error updating status', 'error'));
        }

        function printOrder(orderId) {
            if (!orderId || orderId <= 0) return showToast('Invalid order ID', 'error');
            showToast('Print functionality coming soon!', 'success');
        }

        function clearFilters() {
            window.location.href = 'orders.php';
        }
    </script>
</body>
</html>