<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: ../login.php');
    exit;
}

$errors = array();
$success = false;
$edit_mode = false;
$edit_product = null;

$product_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;

if ($product_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $edit_mode = true;
        $edit_product = $result->fetch_assoc();
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['product_category'] ?? '');
    $description = trim($_POST['product_description'] ?? '');
    $price = floatval($_POST['product_price'] ?? 0);
    $stock = intval($_POST['product_stock'] ?? 0);
    $sku = trim($_POST['product_sku'] ?? '');
    $is_sale = isset($_POST['is_sale']) ? 1 : 0;
    $image_url = trim($_POST['image_url'] ?? 'https://via.placeholder.com/300');

    if (empty($product_name)) $errors[] = 'Product name is required';
    if (empty($category)) $errors[] = 'Category is required';
    if (empty($description)) $errors[] = 'Description is required';
    if ($price <= 0) $errors[] = 'Price must be greater than 0';
    if ($stock < 0) $errors[] = 'Stock cannot be negative';
    if (empty($sku)) $errors[] = 'SKU is required';

    if (empty($errors)) {
        if ($edit_mode) {
            $stmt = $conn->prepare("UPDATE products SET product_name = ?, category = ?, description = ?, price = ?, stock_quantity = ?, sku = ?, image_url = ?, is_sale = ?, updated_at = NOW() WHERE product_id = ?");
            $stmt->bind_param("sssdissii", $product_name, $category, $description, $price, $stock, $sku, $image_url, $is_sale, $product_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO products (product_name, category, description, price, stock_quantity, sku, image_url, is_sale, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssdissi", $product_name, $category, $description, $price, $stock, $sku, $image_url, $is_sale);
        }

        if ($stmt && $stmt->execute()) {
            $success = true;
            if ($edit_mode) {
                header('Location: products.php?success=1');
                exit;
            } else {
                $_POST = array();
            }
        } else {
            $errors[] = 'Database error: ' . ($stmt ? $stmt->error : $conn->error);
        }

        if ($stmt) $stmt->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    header('Content-Type: application/json');
    $del_product_id = intval($_POST['product_id'] ?? 0);

    if ($del_product_id > 0) {
        $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $del_product_id);
        $success = $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => $success, 'message' => $success ? 'Product deleted successfully' : 'Failed to delete product']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    }
    exit;
}

$products_query = "SELECT * FROM products ORDER BY product_id DESC";
$products_result = $conn->query($products_query);

if ($products_result === false) {
    die("Query error: " . $conn->error);
}

$success_message = isset($_GET['success']) ? 'Product updated successfully!' : '';
$toast_message = '';
$toast_type = '';

if ($success_message) {
    $toast_message = $success_message;
    $toast_type = 'success';
} elseif ($success) {
    $toast_message = $edit_mode ? 'Product updated successfully!' : 'Product added successfully!';
    $toast_type = 'success';
} elseif (!empty($errors)) {
    $toast_message = implode(' | ', $errors);
    $toast_type = 'error';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - SportGear Admin</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="container">
    <section class="section">
        <div class="admin-header">
            <h1><?php echo $edit_mode ? 'Edit Product' : 'Manage Products'; ?></h1>
            <p><?php echo $edit_mode ? 'Update product information' : 'Add, edit, or delete products from your store'; ?></p>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title"><?php echo $edit_mode ? 'Edit Product' : 'Add New Product'; ?></h2>

        <div class="form-container">
            <form method="POST" id="add-product-form" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="product-name">Product Name *</label>
                        <input type="text" id="product-name" name="product_name" placeholder="e.g., Pro Runner Shoes" required value="<?php echo htmlspecialchars($_POST['product_name'] ?? ($edit_product['product_name'] ?? '')); ?>">
                    </div>
                    <div class="form-group">
                        <label for="product-category">Category *</label>
                        <select id="product-category" name="product_category" required>
                            <option value="">Select Category</option>
                            <?php
                            $categories = ['footwear', 'clothing', 'accessories', 'equipment'];
                            foreach ($categories as $cat) {
                                $selected = ((isset($_POST['product_category']) && $_POST['product_category'] === $cat) || ($edit_product && $edit_product['category'] === $cat)) ? 'selected' : '';
                                echo "<option value='$cat' $selected>" . ucfirst($cat) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="product-description">Description *</label>
                    <textarea id="product-description" name="product_description" rows="3" placeholder="Enter product description" required><?php echo htmlspecialchars($_POST['product_description'] ?? ($edit_product['description'] ?? '')); ?></textarea>
                </div>

                <div class="form-row-three">
                    <div class="form-group">
                        <label for="product-price">Price (£) *</label>
                        <input type="number" id="product-price" name="product_price" step="0.01" min="0" placeholder="99.99" required value="<?php echo htmlspecialchars($_POST['product_price'] ?? ($edit_product['price'] ?? '')); ?>">
                    </div>
                    <div class="form-group">
                        <label for="product-stock">Stock Quantity *</label>
                        <input type="number" id="product-stock" name="product_stock" min="0" placeholder="100" required value="<?php echo htmlspecialchars($_POST['product_stock'] ?? ($edit_product['stock_quantity'] ?? '')); ?>">
                    </div>
                    <div class="form-group">
                        <label for="product-sku">SKU *</label>
                        <input type="text" id="product-sku" name="product_sku" placeholder="PROD-001" required value="<?php echo htmlspecialchars($_POST['product_sku'] ?? ($edit_product['sku'] ?? '')); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="image-url">Image URL</label>
                    <input type="url" id="image-url" name="image_url" placeholder="https://..." value="<?php echo htmlspecialchars($_POST['image_url'] ?? ($edit_product['image_url'] ?? '')); ?>">
                </div>

                <div class="form-group checkbox">
                    <input type="checkbox" id="is-sale" name="is_sale" <?php echo (isset($_POST['is_sale']) || ($edit_product && $edit_product['is_sale'])) ? 'checked' : ''; ?>>
                    <label for="is-sale" class="checkbox-label">Mark as Sale Item</label>
                </div>
                <div class="form-row-center">
                    <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Update Product' : 'Add Product'; ?></button>
                    <?php if ($edit_mode): ?>
                        <a href="products.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Products List</h2>
        <p class="section-subtitle">Manage all your store products</p>

        <?php if ($products_result->num_rows > 0): ?>
            <?php while ($product = $products_result->fetch_assoc()): ?>
                <?php
                $stock_class = $product['stock_quantity'] > 15 ? 'stock-high' : 'stock-low';
                $stock_badge = $product['stock_quantity'] > 15 ? 'In Stock' : 'Low Stock';
                ?>
                <div class="product-card">
                    <div class="product-header">
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></div>
                            <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                            <?php if ($product['is_sale']): ?>
                                <span class="product-badge">Sale</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="product-grid">
                        <div class="product-info">
                            <span class="info-label">Price</span>
                            <span class="info-value price">£<?php echo number_format($product['price'], 2); ?></span>
                        </div>
                        <div class="product-info">
                            <span class="info-label">Stock</span>
                            <span class="info-value"><?php echo $product['stock_quantity']; ?> units</span>
                        </div>
                        <div class="product-info">
                            <span class="info-label">SKU</span>
                            <span class="info-value"><?php echo htmlspecialchars($product['sku']); ?></span>
                        </div>
                        <div class="product-info">
                            <span class="info-label">Status</span>
                            <span class="stock-badge <?php echo $stock_class; ?>"><?php echo $stock_badge; ?></span>
                        </div>
                    </div>

                    <div class="product-actions">
                        <a href="products.php?edit=<?php echo $product['product_id']; ?>" class="action-btn btn-edit">Edit</a>
                        <button class="action-btn btn-delete" onclick="deleteProduct(<?php echo $product['product_id']; ?>)">Delete</button>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center muted">No products found. Add your first product above!</p>
        <?php endif; ?>
    </section>
</div>

<?php include '../includes/footer.php'; ?>

<script src="../js/main.js"></script>
<script>
    <?php if ($toast_message): ?>
        showToast('<?php echo addslashes(htmlspecialchars($toast_message)); ?>', '<?php echo $toast_type; ?>');
    <?php endif; ?>

    function deleteProduct(productId) {
        if (!productId || productId <= 0) return showToast('Invalid product ID', 'error');
        if (!confirm('Are you sure you want to delete this product?')) return;

        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('product_id', productId);

        fetch('products.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                showToast(data.message || (data.success ? 'Product deleted successfully' : 'Error deleting product'), data.success ? 'success' : 'error');
                if (data.success) setTimeout(() => location.reload(), 1000);
            })
            .catch(() => showToast('Request failed', 'error'));
    }
</script>
</body>
</html>