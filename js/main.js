const isAdminPage = window.location.pathname.includes('/admin/');
const logoutPath = isAdminPage ? '../api/logout.php' : 'api/logout.php';

function showToast(message, type = 'success', duration = 3000) {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        animation: slideIn 0.3s ease;
        font-weight: 600;
        max-width: 400px;
        word-wrap: break-word;
        background-color: ${type === 'error' ? '#f44336' : type === 'warning' ? '#ffc107' : '#4caf50'};
        color: ${type === 'warning' ? '#000' : '#fff'};
    `;

    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

function validateField(field) {
    let error = '';
    const value = field.value.trim();
    const fieldName = field.name || field.id;

    if (field.hasAttribute('required') && !value) {
        error = `${field.labels?.[0]?.textContent || fieldName} is required`;
    }

    else if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) error = 'Invalid email format';
    }

    else if (field.type === 'tel' && value) {
        const phoneRegex = /^[\d\s\-\+\(\)]{5,}$/;
        if (!phoneRegex.test(value)) error = 'Invalid phone number';
    }

    else if (field.type === 'password' && value && value.length < 8) {
        error = 'Password must be at least 8 characters';
    }

    else if (field.type === 'number' && value && (isNaN(value) || value < 0)) {
        error = 'Invalid number';
    }

    const errorElement = document.getElementById(fieldName + '-error');
    if (errorElement) {
        errorElement.textContent = error;
        errorElement.style.display = error ? 'block' : 'none';
    }

    return !error;
}

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    const fields = form.querySelectorAll('[required]');
    let isValid = true;
    fields.forEach(field => {
        if (!validateField(field)) isValid = false;
    });

    if (!isValid) showToast('Please fix the errors in the form', 'error');
    return isValid;
}

function validatePasswordMatch() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm-password');

    if (!password || !confirmPassword) return true;

    const error = password.value !== confirmPassword.value
        ? 'Passwords do not match'
        : '';

    const errorElement = document.getElementById('confirm-password-error');
    if (errorElement) {
        errorElement.textContent = error;
        errorElement.style.display = error ? 'block' : 'none';
    }

    return !error;
}

function addToCart(productId, productName, price) {
    if (!productId || productId <= 0) return showToast('Invalid product', 'error');
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);

    fetch('api/cart-handler.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(`${productName} added to cart!`, 'success');
                const count = document.getElementById('cart-count');
                if (count) count.textContent = data.cart_count;
            } else showToast(data.message || 'Failed to add to cart', 'error');
        })
        .catch(() => showToast('Error adding to cart', 'error'));
}

function updateQuantity(productId, change) {
    if (!productId || change === 0) return showToast('Invalid request', 'error');
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('product_id', productId);
    formData.append('change', change);

    fetch('api/cart-handler.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => data.success ? location.reload() : showToast(data.message || 'Failed to update quantity', 'error'))
        .catch(() => showToast('Error updating quantity', 'error'));
}

function removeItem(productId) {
    if (!productId || productId <= 0) return showToast('Invalid product', 'error');
    if (!confirm('Are you sure you want to remove this item?')) return;

    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('product_id', productId);

    fetch('api/cart-handler.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast('Item removed from cart', 'success');
                const count = document.getElementById('cart-count');
                if (count) count.textContent = data.cart_count;
                location.reload();
            } else showToast(data.message || 'Failed to remove item', 'error');
        })
        .catch(() => showToast('Error removing item', 'error'));
}

function deleteProduct(productId) {
    if (!productId || productId <= 0) return showToast('Invalid product', 'error');
    if (!confirm('Are you sure you want to delete this product?')) return;

    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('product_id', productId);

    fetch('api/product-handler.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast('Product deleted successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            } else showToast(data.message || 'Failed to delete product', 'error');
        })
        .catch(() => showToast('Error deleting product', 'error'));
}

function proceedToCheckout() {
    window.location.href = 'checkout.php';
}

function filterCategory(category) {
    window.location.href = 'products.php?category=' + encodeURIComponent(category);
}

function toggleUserMenu(event) {
    if (event) event.stopPropagation();
    const dropdown = document.getElementById('user-menu-dropdown');
    if (dropdown) dropdown.classList.toggle('active');
}

document.addEventListener('click', function (event) {
    const userMenu = document.querySelector('.user-menu');
    if (userMenu && !userMenu.contains(event.target)) {
        const dropdown = document.getElementById('user-menu-dropdown');
        if (dropdown) dropdown.classList.remove('active');
    }
});

function logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = logoutPath;
    }
}

document.addEventListener('DOMContentLoaded', () => {

    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (validateForm('login-form')) {
                loginForm.submit();
            }
        });

        loginForm.querySelectorAll('input').forEach(field => {
            field.addEventListener('blur', () => validateField(field));
            field.addEventListener('change', () => validateField(field));
        });
    }

    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (validateForm('register-form') && validatePasswordMatch()) {
                registerForm.submit();
            }
        });

        registerForm.querySelectorAll('input').forEach(field => {
            field.addEventListener('blur', () => validateField(field));
            field.addEventListener('change', () => validateField(field));
        });

        const passwordField = document.getElementById('password');
        const confirmPasswordField = document.getElementById('confirm-password');

        if (confirmPasswordField) {
            confirmPasswordField.addEventListener('input', validatePasswordMatch);
        }
        if (passwordField) {
            passwordField.addEventListener('input', validatePasswordMatch);
        }
    }
});