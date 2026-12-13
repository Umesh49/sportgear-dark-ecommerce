const demoState = {
  cartItems: 3,
  cartTotal: 249.35,
  subtotal: 214.96,
  shipping: 0,
  tax: 34.39
};

function updateQuantity(itemId, change) {
  console.log(`Item ${itemId} quantity changed by ${change}`);
  updateCartTotals();
}

function removeItem(itemId) {
  console.log(`Item ${itemId} removed from cart`);
  demoState.cartItems = Math.max(0, demoState.cartItems - 1);
  updateCartCount();
  updateCartTotals();
}

function updateCartTotals() {
  const subtotal = 214.96;
  const tax = subtotal * 0.16;
  const shipping = subtotal > 100 ? 0 : 10;
  const total = subtotal + tax + shipping;

  const subtotalEl = document.getElementById('subtotal');
  const taxEl = document.getElementById('tax');
  const shippingEl = document.getElementById('shipping');
  const totalEl = document.getElementById('total');

  if (subtotalEl) subtotalEl.textContent = '£' + subtotal.toFixed(2);
  if (taxEl) taxEl.textContent = '£' + tax.toFixed(2);
  if (shippingEl) shippingEl.textContent = '£' + shipping.toFixed(2);
  if (totalEl) totalEl.textContent = '£' + total.toFixed(2);
}

function proceedToCheckout() {
  if (demoState.cartItems === 0) {
    showNotification("Your cart is empty", "error");
    return;
  }
  window.location.href = 'checkout.html';
}

function goToCart() {
  window.location.href = 'cart.html';
}

function handleCheckout(event) {
  if (event) event.preventDefault();

  const fullname = document.getElementById('fullname');
  const email = document.getElementById('email');
  const phone = document.getElementById('phone');
  const cardnumber = document.getElementById('cardnumber');

  if (!fullname || !email || !phone || !cardnumber) {
    showNotification("Please fill in all required fields", "error");
    return;
  }

  if (fullname.value && email.value && phone.value && cardnumber.value) {
    const orderId = 'ORD-' + Date.now();
    showNotification(`Order confirmed! Thank you ${fullname.value}. Order ID: ${orderId}`);
    console.log("checkout submitted");
    setTimeout(() => {
      window.location.href = 'index.html';
    }, 2000);
  } else {
    showNotification("Please fill in all required fields", "error");
  }
}

function filterProducts(category) {
  const cards = document.querySelectorAll('.product-card');
  const buttons = document.querySelectorAll('.filter-btn');

  buttons.forEach(btn => btn.classList.remove('active'));
  if (event && event.target) {
    event.target.classList.add('active');
  }

  cards.forEach(card => {
    if (category === 'all' || card.dataset.category === category) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });

  console.log(`Filtering products by: ${category}`);
}

function addToCart(productName, price) {
  demoState.cartItems++;
  updateCartCount();
  showNotification(`${productName} added to cart! (£${price})`);
  console.log(`Added: ${productName} - £${price}`);
}

function handleLogin(event) {
  event.preventDefault();
  const email = document.getElementById('email');
  const password = document.getElementById('password');

  if (email && password && email.value && password.value) {
    showNotification(`Welcome back, ${email.value}!`);
    console.log("login submitted");
    setTimeout(() => {
      window.location.href = 'index.html';
    }, 1500);
  } else {
    showNotification("Please enter email and password", "error");
  }
}

function handleRegister(event) {
  event.preventDefault();
  const fullname = document.getElementById('fullname');
  const email = document.getElementById('email');
  const password = document.getElementById('password');
  const confirmPassword = document.getElementById('confirm-password');

  if (password && confirmPassword && password.value !== confirmPassword.value) {
    showNotification("Passwords do not match", "error");
    return;
  }

  if (fullname && email && password && fullname.value && email.value && password.value) {
    showNotification(`Welcome ${fullname.value}! Account created successfully`);
    console.log("registration submitted");
    setTimeout(() => {
      window.location.href = 'index.html';
    }, 1500);
  } else {
    showNotification("Please fill in all fields", "error");
  }
}

function loadAdminStats() {
  const stats = {
    totalProducts: 24,
    totalOrders: 12,
    lowStock: 3,
    totalRevenue: 4850
  };

  const totalProductsEl = document.getElementById('total-products');
  const totalOrdersEl = document.getElementById('total-orders');
  const lowStockEl = document.getElementById('low-stock');
  const totalRevenueEl = document.getElementById('total-revenue');

  if (totalProductsEl) totalProductsEl.textContent = stats.totalProducts;
  if (totalOrdersEl) totalOrdersEl.textContent = stats.totalOrders;
  if (lowStockEl) lowStockEl.textContent = stats.lowStock;
  if (totalRevenueEl) totalRevenueEl.textContent = '£' + stats.totalRevenue.toFixed(2);

  console.log("Admin stats loaded ");
}

function displayProductsTable() {
  console.log("Displaying products table ");
}

function handleAddProduct(event) {
  if (event) event.preventDefault();

  const form = event.target || document.getElementById('add-product-form');
  const name = document.getElementById('product-name');
  const category = document.getElementById('product-category');
  const price = document.getElementById('product-price');

  if (name && name.value && category && category.value && price && price.value) {
    showNotification(`Product "${name.value}" added successfully! (only)`);
    if (form) form.reset();
    console.log("product added");
  } else {
    showNotification("Please fill in all required fields", "error");
  }
}

function editProduct(productId) {
  showNotification(`Edit mode for product ${productId} `);
  console.log(`Edit product: ${productId}`);
}

function deleteProduct(productId) {
  if (confirm("Are you sure you want to delete this product?")) {
    showNotification(`Product ${productId} deleted `);
    console.log(`Deleted product: ${productId}`);
  }
}

function displayOrdersTable() {
  console.log("Displaying orders table ");
}

function viewOrder(orderId) {
  showNotification(`Viewing order ${orderId} `);
  console.log(`View order: ${orderId}`);
}

function updateOrderStatus(orderId, newStatus) {
  showNotification(`Order ${orderId} status updated to ${newStatus} `);
  console.log(`Order ${orderId} status: ${newStatus}`);
}

function clearFilters() {
  const search = document.getElementById('order-search');
  const filter = document.getElementById('status-filter');
  if (search) search.value = '';
  if (filter) filter.value = '';
  showNotification("Filters cleared");
  console.log("Filters cleared ");
}

function handleContactForm(event) {
  event.preventDefault();

  const form = event.target;
  const name = document.getElementById('name');
  const email = document.getElementById('email');
  const message = document.getElementById('message');

  if (name && email && message && name.value && email.value && message.value) {
    showNotification(`Thank you ${name.value}! We received your message and will get back to you soon.`);
    form.reset();
    console.log("contact form submitted");
  } else {
    showNotification("Please fill in all required fields", "error");
  }
}

function updateCartCount() {
  const countElements = document.querySelectorAll('#cart-count');
  countElements.forEach(el => {
    el.textContent = demoState.cartItems;
  });
}

function showNotification(message, type = "success") {
  const notification = document.createElement("div");
  const bgColor = type === "error" ? "#f44336" : "#4caf50";

  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    background-color: ${bgColor};
    color: white;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 10000;
    animation: slideIn 0.3s ease;
    font-weight: 600;
  `;

  notification.textContent = message;
  document.body.appendChild(notification);

  setTimeout(() => {
    notification.style.animation = "slideOut 0.3s ease";
    setTimeout(() => notification.remove(), 300);
  }, 3000);
}

function handleLogout() {
  if (confirm('Are you sure you want to logout?')) {
    window.location.href = 'index.html';
  }
}

document.addEventListener("DOMContentLoaded", () => {
  console.log("SportGear Initialized");

  updateCartCount();

  if (!document.getElementById("animation-styles")) {
    const style = document.createElement("style");
    style.id = "animation-styles";
    style.textContent = `
      @keyframes slideIn {
        from {
          transform: translateX(400px);
          opacity: 0;
        }
        to {
          transform: translateX(0);
          opacity: 1;
        }
      }
      @keyframes slideOut {
        from {
          transform: translateX(0);
          opacity: 1;
        }
        to {
          transform: translateX(400px);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);
  }

  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', handleContactForm);
  }

  const addProductForm = document.getElementById('add-product-form');
  if (addProductForm) {
    addProductForm.addEventListener('submit', handleAddProduct);
  }
});

if (typeof module !== 'undefined' && module.exports) {
  module.exports = {
    demoState,
    updateQuantity,
    removeItem,
    updateCartTotals,
    proceedToCheckout,
    goToCart,
    handleCheckout,
    filterProducts,
    addToCart,
    handleLogin,
    handleRegister,
    loadAdminStats,
    displayProductsTable,
    handleAddProduct,
    editProduct,
    deleteProduct,
    displayOrdersTable,
    viewOrder,
    updateOrderStatus,
    clearFilters,
    handleContactForm,
    updateCartCount,
    showNotification,
    handleLogout
  };
}