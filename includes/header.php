<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
$cart_count = isset($_SESSION['cartItems']) ? $_SESSION['cartItems'] : 0;
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin_page = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;

$base_path = $is_admin_page ? '../' : '';
?>

<header>
    <div class="header-container">
        <a href="<?php echo $base_path; ?>index.php" class="logo">⚡ SportGear</a>

        <nav>
            <?php if ($is_admin): ?>
                <a href="<?php echo $base_path; ?>admin/dashboard.php" <?php echo ($current_page == 'dashboard.php') ? 'class="active"' : ''; ?>>Dashboard</a>
                <a href="<?php echo $base_path; ?>admin/orders.php" <?php echo ($current_page == 'orders.php') ? 'class="active"' : ''; ?>>Orders</a>
                <a href="<?php echo $base_path; ?>admin/products.php" <?php echo ($current_page == 'products.php') ? 'class="active"' : ''; ?>>Products</a>
            <?php else: ?>
                <a href="<?php echo $base_path; ?>index.php" <?php echo ($current_page == 'index.php') ? 'class="active"' : ''; ?>>Home</a>
                <a href="<?php echo $base_path; ?>products.php" <?php echo ($current_page == 'products.php') ? 'class="active"' : ''; ?>>Shop</a>
                <a href="<?php echo $base_path; ?>about.php" <?php echo ($current_page == 'about.php') ? 'class="active"' : ''; ?>>About</a>
                <a href="<?php echo $base_path; ?>contact.php" <?php echo ($current_page == 'contact.php') ? 'class="active"' : ''; ?>>Contact</a>
            <?php endif; ?>
        </nav>

        <div class="nav-right">
            <?php if (!$is_admin): ?>
                <div class="cart-wrapper" onclick="window.location.href='<?php echo $base_path; ?>cart.php'">
                    <span class="cart-icon">🛒</span>
                    <span class="cart-count" id="cart-count"><?php echo $cart_count; ?></span>
                </div>
            <?php endif; ?>

            <?php if ($is_logged_in): ?>
                <div class="user-menu">
                    <button class="user-icon-btn" onclick="toggleUserMenu(event)">👤</button>
                    <div class="user-menu-dropdown" id="user-menu-dropdown">
                        <?php if ($is_admin): ?>
                            <a href="<?php echo $base_path; ?>admin/dashboard.php" class="menu-item">Dashboard</a>
                            <a href="<?php echo $base_path; ?>admin/orders.php" class="menu-item">Orders</a>
                            <a href="<?php echo $base_path; ?>admin/products.php" class="menu-item">Products</a>
                            <hr class="menu-divider">
                        <?php else: ?>
                            <a href="<?php echo $base_path; ?>profile.php" class="menu-item">My Profile</a>
                            <a href="<?php echo $base_path; ?>profile.php#order-history-section" class="menu-item">My Orders</a>
                            <hr class="menu-divider">
                        <?php endif; ?>

                        <button onclick="logout()" class="menu-item menu-logout">Logout</button>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?php echo $base_path; ?>login.php" <?php echo ($current_page == 'login.php') ? 'class="active"' : ''; ?>>Login</a>
                <a href="<?php echo $base_path; ?>register.php" <?php echo ($current_page == 'register.php') ? 'class="active"' : ''; ?>>Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
function toggleUserMenu(event) {
    if (event) event.stopPropagation();
    const dropdown = document.getElementById('user-menu-dropdown');
    if (dropdown) dropdown.classList.toggle('active');
}

document.addEventListener('click', function(event) {
    const userMenu = document.querySelector('.user-menu');
    if (userMenu && !userMenu.contains(event.target)) {
        const dropdown = document.getElementById('user-menu-dropdown');
        if (dropdown) dropdown.classList.remove('active');
    }
});
</script>