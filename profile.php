<?php
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
if (!$stmt) {
    die("SQL prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_profile') {
        $fullname = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $postcode = trim($_POST['postcode'] ?? '');

        if ($fullname === '') $errors[] = 'Full name is required';
        if ($email === '') $errors[] = 'Email is required';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
        if ($phone === '') $errors[] = 'Phone is required';
        if ($address === '') $errors[] = 'Address is required';
        if ($postcode === '') $errors[] = 'Postcode is required';

        if (empty($errors)) {
            $stmt = $conn->prepare("UPDATE users SET fullname = ?, email = ?, phone = ?, address = ?, postcode = ? WHERE user_id = ?");
            $stmt->bind_param("sssssi", $fullname, $email, $phone, $address, $postcode, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['fullname'] = $fullname;
                $user['fullname'] = $fullname;
                $user['email'] = $email;
                $user['phone'] = $phone;
                $user['address'] = $address;
                $user['postcode'] = $postcode;
                $success = 'Profile updated successfully!';
            } else {
                $errors[] = 'Failed to update profile';
            }
            $stmt->close();
        }
    } elseif ($_POST['action'] === 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($current_password === '') $errors[] = 'Current password is required';
        if ($new_password === '') $errors[] = 'New password is required';
        if (strlen($new_password) < 8) $errors[] = 'Password must be at least 8 characters';
        if ($new_password !== $confirm_password) $errors[] = 'Passwords do not match';

        if (empty($errors)) {
            if (password_verify($current_password, $user['password'])) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $stmt->bind_param("si", $hashed_password, $user_id);
                
                if ($stmt->execute()) {
                    $success = 'Password changed successfully!';
                } else {
                    $errors[] = 'Failed to change password';
                }
                $stmt->close();
            } else {
                $errors[] = 'Current password is incorrect';
            }
        }
    }
}

$orders_query = "SELECT o.order_id, o.order_id_display, o.total_amount, o.status, o.created_at 
                 FROM orders o 
                 WHERE o.user_id = ? 
                 ORDER BY o.created_at DESC";
$stmt = $conn->prepare($orders_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders_result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="profile-page-header">
            <h1>My Profile</h1>
            <p>Manage your account information and view your orders</p>
        </div>

        <div class="profile-layout">
            <div class="profile-main">
                <div class="profile-section">
                    <h2>Account Information</h2>
                    <form method="POST" id="profile-form" novalidate>
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullname">Full Name</label>
                                <input type="text" id="fullname" name="fullname" required value="<?php echo htmlspecialchars($user['fullname']); ?>">
                                <span class="error-message" id="fullname-error"></span>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>">
                                <span class="error-message" id="email-error"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($user['phone']); ?>">
                                <span class="error-message" id="phone-error"></span>
                            </div>
                            <div class="form-group">
                                <label for="postcode">Postcode</label>
                                <input type="text" id="postcode" name="postcode" required value="<?php echo htmlspecialchars($user['postcode']); ?>">
                                <span class="error-message" id="postcode-error"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" required value="<?php echo htmlspecialchars($user['address']); ?>">
                            <span class="error-message" id="address-error"></span>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>

                <div class="profile-section">
                    <h2>Change Password</h2>
                    <form method="POST" id="password-form" novalidate>
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="form-group">
                            <label for="current-password">Current Password</label>
                            <input type="password" id="current-password" name="current_password" required>
                            <span class="error-message" id="current_password-error"></span>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="new-password">New Password</label>
                                <input type="password" id="new-password" name="new_password" minlength="8" required>
                                <span class="error-message" id="new_password-error"></span>
                            </div>
                            <div class="form-group">
                                <label for="confirm-password">Confirm Password</label>
                                <input type="password" id="confirm-password" name="confirm_password" minlength="8" required>
                                <span class="error-message" id="confirm_password-error"></span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>

            <div class="profile-sidebar">
                <div class="profile-card">
                    <div class="profile-avatar">👤</div>
                    <div class="profile-info">
                        <h3><?php echo htmlspecialchars($user['fullname']); ?></h3>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                        <p class="member-since">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value"><?php echo $orders_result->num_rows; ?></div>
                </div>
            </div>
        </div>

        <div class="profile-section" id="order-history-section">
            <h2>Order History</h2>
            <?php if ($orders_result->num_rows > 0): ?>
                <div class="orders-table">
                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                        <div class="order-row">
                            <div class="order-id-col">
                                <span class="order-label">Order ID</span>
                                <span class="order-value"><?php echo htmlspecialchars($order['order_id_display']); ?></span>
                            </div>
                            <div class="order-date-col">
                                <span class="order-label">Date</span>
                                <span class="order-value"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="order-status-col">
                                <span class="order-label">Status</span>
                                <span class="order-status status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                            </div>
                            <div class="order-amount-col">
                                <span class="order-label">Total</span>
                                <span class="order-value amount">£<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                            <div class="order-action-col">
                                <a href="order-confirmation.php?order_id=<?php echo urlencode($order['order_id_display']); ?>" class="btn btn-secondary btn-small">View</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>You haven't placed any orders yet.</p>
                    <a href="products.php" class="btn btn-primary">Start Shopping</a>
                </div>
            <?php endif; ?>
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
            <?php endif; ?>
        });
    </script>
</body>
</html>
