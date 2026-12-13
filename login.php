<?php
require_once 'config/database.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '') $errors[] = 'Email is required';
    if ($password === '') $errors[] = 'Password is required';

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT user_id, fullname, password, is_admin FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $dbPassword = $user['password'];
            $userId = (int)$user['user_id'];

            $isVerified = password_verify($password, $dbPassword);
            $isPlainMatch = !$isVerified && ($password === $dbPassword);

            if ($isVerified || $isPlainMatch) {
                if ($isPlainMatch) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $update = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                    $update->bind_param('si', $newHash, $userId);
                    $update->execute();
                    $update->close();
                }

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['is_admin'] = (bool)$user['is_admin'];

                $success = 'Login successful! Redirecting...';
            } else {
                $errors[] = 'Invalid email or password';
            }
        } else {
            $errors[] = 'Invalid email or password';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="auth-container-simple">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p>Sign in to your SportGear account</p>
            </div>

            <form method="POST" id="login-form" novalidate>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="john@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember" class="checkbox-label">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary btn-full-width auth-btn">Sign In</button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Create one here</a></p>
                <p><a href="#" class="forgot-link">Forgot your password?</a></p>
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
