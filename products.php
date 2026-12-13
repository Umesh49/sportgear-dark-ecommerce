<?php
require_once 'config/database.php';

$category = isset($_GET['category']) ? trim($_GET['category']) : 'all';
$valid_categories = array('all', 'footwear', 'clothing', 'accessories', 'equipment');

if (!in_array($category, $valid_categories)) {
    $category = 'all';
}

$query = "SELECT * FROM products WHERE 1=1";
if ($category !== 'all') {
    $query .= " AND category = '" . $conn->real_escape_string($category) . "'";
}
$query .= " ORDER BY product_id ASC";

$result = $conn->query($query);

if ($result === false) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="shop-header">
            <h1>Our Products</h1>
            <p>Browse our complete collection of premium sports equipment</p>
        </div>

        <div class="filter-bar">
            <button class="filter-btn <?php echo ($category === 'all') ? 'active' : ''; ?>" onclick="filterCategory('all')">All Products</button>
            <button class="filter-btn <?php echo ($category === 'footwear') ? 'active' : ''; ?>" onclick="filterCategory('footwear')">Footwear</button>
            <button class="filter-btn <?php echo ($category === 'clothing') ? 'active' : ''; ?>" onclick="filterCategory('clothing')">Clothing</button>
            <button class="filter-btn <?php echo ($category === 'accessories') ? 'active' : ''; ?>" onclick="filterCategory('accessories')">Accessories</button>
            <button class="filter-btn <?php echo ($category === 'equipment') ? 'active' : ''; ?>" onclick="filterCategory('equipment')">Equipment</button>
        </div>

        <div class="products-grid" id="products-grid">
            <?php
            if ($result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    echo '<div class="product-card" data-product-id="' . htmlspecialchars($product['product_id']) . '" data-category="' . htmlspecialchars($product['category']) . '">';
                    echo '<div class="product-image">';
                    echo '<img src="' . htmlspecialchars($product['image_url']) . '" alt="' . htmlspecialchars($product['product_name']) . '" loading="lazy">';
                    
                    if ($product['is_sale']) {
                        echo '<span class="product-badge">Sale</span>';
                    } else {
                        echo '<span class="product-badge">Popular</span>';
                    }
                    
                    echo '</div>';
                    echo '<div class="product-info">';
                    echo '<div class="product-category">' . htmlspecialchars($product['category']) . '</div>';
                    echo '<div class="product-name">' . htmlspecialchars($product['product_name']) . '</div>';
                    echo '<div class="product-description">' . htmlspecialchars($product['description']) . '</div>';
                    echo '<div class="product-footer">';
                    echo '<div class="product-price">£' . number_format($product['price'], 2) . '</div>';
                    
                    $stock_class = $product['stock_quantity'] > 15 ? 'stock-high' : 'stock-low';
                    echo '<div class="product-stock ' . $stock_class . '">' . $product['stock_quantity'] . ' in stock</div>';
                    
                    echo '</div>';
                    
                    echo '<div class="product-actions-group">';
                    echo '<a href="product-detail.php?id=' . $product['product_id'] . '" class="btn btn-secondary btn-small btn-full-width">View Details</a>';
                    echo '<button class="btn btn-primary btn-small btn-full-width" onclick="addToCart(' . $product['product_id'] . ', \'' . htmlspecialchars($product['product_name']) . '\', ' . $product['price'] . ')">Buy Now</button>';
                    echo '</div>';
                    
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p class="no-products-found">No products found in this category.</p>';
            }
            ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>