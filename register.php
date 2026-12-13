<?php
require_once 'config/database.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $postcode = trim($_POST['postcode'] ?? '');

    if (empty($fullname)) $errors[] = 'Full name is required';
    if (empty($email)) $errors[] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
    if (empty($password)) $errors[] = 'Password is required';
    elseif (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters';
    if ($password !== $confirm_password) $errors[] = 'Passwords do not match';
    if (empty($phone)) $errors[] = 'Phone number is required';
    if (empty($address)) $errors[] = 'Address is required';
    if (empty($postcode)) $errors[] = 'Postcode is required';
    if (empty($_POST['terms'])) $errors[] = 'You must agree to the terms and conditions';

    if (empty($errors)) {
        $check_email = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $result = $check_email->get_result();

        if ($result->num_rows > 0) {
            $errors[] = 'Email is already registered';
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, phone, address, postcode, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            
            if ($stmt === false) {
                $errors[] = 'Database error: ' . $conn->error;
            } else {
                $stmt->bind_param("ssssss", $fullname, $email, $hashed_password, $phone, $address, $postcode);
                
                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $conn->insert_id;
                    $_SESSION['fullname'] = $fullname;
                    $_SESSION['is_admin'] = false;
                    $success = 'Registration successful! Redirecting...';
                } else {
                    $errors[] = 'Registration failed: ' . $stmt->error;
                }
                $stmt->close();
            }
        }
        $check_email->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="auth-container-simple">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p>Join SportGear and start shopping today</p>
            </div>

            <form method="POST" id="register-form" novalidate>
                <div class="form-group">
                    <label for="fullname">Full Name *</label>
                    <input type="text" id="fullname" name="fullname" placeholder="John Smith" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                    <span class="error-message" id="fullname-error"></span>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="john@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    <span class="error-message" id="email-error"></span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" minlength="8" required>
                        <span class="error-message" id="password-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">Confirm Password *</label>
                        <input type="password" id="confirm-password" name="confirm_password" placeholder="••••••••" minlength="8" required>
                        <span class="error-message" id="confirm-password-error"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" placeholder="+44 (0)20 1234 5678" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    <span class="error-message" id="phone-error"></span>
                </div>

                <div class="form-group">
                    <label for="address">Address *</label>
                    <input type="text" id="address" name="address" placeholder="123 Main Street, Flat 4B" required value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                    <span class="error-message" id="address-error"></span>
                </div>

                <div class="form-group">
                    <label for="postcode">Postcode *</label>
                    <input type="text" id="postcode" name="postcode" placeholder="M1 1JG" required value="<?php echo htmlspecialchars($_POST['postcode'] ?? ''); ?>">
                    <span class="error-message" id="postcode-error"></span>
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms" class="checkbox-label">I agree to the Terms & Conditions and Privacy Policy</label>
                    <span class="error-message" id="terms-error"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-full-width auth-btn">Create Account</button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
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
                setTimeout(() => window.location.href = 'index.php', 1500);
            <?php endif; ?>
        });
    </script>
</body>
</html>
