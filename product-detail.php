<?php
require_once 'config/database.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: products.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
if (!$stmt) {
    die("SQL prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: products.php');
    exit;
}

$product = $result->fetch_assoc();
$stmt->close();

$detail_stmt = $conn->prepare("SELECT * FROM product_details WHERE product_id = ?");
if (!$detail_stmt) {
    die("SQL prepare failed: " . $conn->error);
}
$detail_stmt->bind_param("i", $product_id);
$detail_stmt->execute();
$detail_result = $detail_stmt->get_result();
$product_detail = $detail_result->fetch_assoc();
$detail_stmt->close();

$features = [];
if (!empty($product_detail['features'])) {
    $features = array_map('trim', explode(',', $product_detail['features']));
}

$related_query = "SELECT * FROM products WHERE category = ? AND product_id != ? LIMIT 4";
$stmt = $conn->prepare($related_query);
$stmt->bind_param("si", $product['category'], $product_id);
$stmt->execute();
$related_result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="separator">/</span>
            <a href="products.php">Products</a>
            <span class="separator">/</span>
            <a href="products.php?category=<?php echo urlencode($product['category']); ?>"><?php echo ucfirst($product['category']); ?></a>
            <span class="separator">/</span>
            <span><?php echo htmlspecialchars($product['product_name']); ?></span>
        </div>

        <div class="product-detail-layout">
            <div class="product-detail-image">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" loading="lazy">
                <?php if ($product['is_sale']): ?>
                    <span class="detail-badge">Sale</span>
                <?php else: ?>
                    <span class="detail-badge">Featured</span>
                <?php endif; ?>
            </div>

            <div class="product-detail-info">
                <div class="detail-category"><?php echo ucfirst($product['category']); ?></div>
                <h1 class="detail-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>

                <div class="detail-rating">
                    <span class="stars">★★★★★</span>
                    <span class="rating-count">(247 reviews)</span>
                </div>

                <div class="detail-price">
                    <span class="price-main">£<?php echo number_format($product['price'], 2); ?></span>
                    <?php if ($product['is_sale']): ?>
                        <span class="price-original">£<?php echo number_format($product['price'] * 1.2, 2); ?></span>
                        <span class="price-discount">Save 20%</span>
                    <?php endif; ?>
                </div>

                <div class="detail-description">
                    <?php echo htmlspecialchars($product['description']); ?>
                </div>

                <div class="detail-stock">
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <span class="stock-status in-stock">O In Stock (<?php echo $product['stock_quantity']; ?> available)</span>
                    <?php else: ?>
                        <span class="stock-status out-of-stock">✗ Out of Stock</span>
                    <?php endif; ?>
                </div>

                <div class="detail-actions">
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo max(1, $product['stock_quantity']); ?>" class="quantity-input">
                    <button class="btn btn-primary btn-large" onclick="addToCart(<?php echo $product['product_id']; ?>, '<?php echo htmlspecialchars($product['product_name']); ?>', <?php echo $product['price']; ?>)" <?php echo $product['stock_quantity'] <= 0 ? 'disabled' : ''; ?>>Add to Cart</button>
                </div>

                <div class="detail-shipping">
                    <div class="shipping-item">
                        <span class="shipping-icon">📦</span>
                        <div>
                            <p class="shipping-title">Free Shipping</p>
                            <p class="shipping-desc">On orders over £100</p>
                        </div>
                    </div>
                    <div class="shipping-item">
                        <span class="shipping-icon">🔄</span>
                        <div>
                            <p class="shipping-title">Easy Returns</p>
                            <p class="shipping-desc">30-day return policy</p>
                        </div>
                    </div>
                    <div class="shipping-item">
                        <span class="shipping-icon">✓</span>
                        <div>
                            <p class="shipping-title">Verified Seller</p>
                            <p class="shipping-desc">100% trusted</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-details-section">
            <div class="details-tabs">
                <button class="tab-btn active" onclick="switchTab('specifications')">Specifications</button>
                <button class="tab-btn" onclick="switchTab('description')">Description</button>
                <button class="tab-btn" onclick="switchTab('shipping')">Shipping & Returns</button>
            </div>

            <div id="specifications" class="tab-content active">
                <div class="specs-grid">
                    <?php if (!empty($product_detail['material'])): ?>
                        <div class="spec-item">
                            <span class="spec-label">Material</span>
                            <span class="spec-value"><?php echo htmlspecialchars($product_detail['material']); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($product_detail['weight'])): ?>
                        <div class="spec-item">
                            <span class="spec-label">Weight</span>
                            <span class="spec-value"><?php echo htmlspecialchars($product_detail['weight']); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($product_detail['sizes'])): ?>
                        <div class="spec-item">
                            <span class="spec-label">Sizes</span>
                            <span class="spec-value"><?php echo htmlspecialchars($product_detail['sizes']); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($product_detail['warranty'])): ?>
                        <div class="spec-item">
                            <span class="spec-label">Warranty</span>
                            <span class="spec-value"><?php echo htmlspecialchars($product_detail['warranty']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($features)): ?>
                    <div class="features-section">
                        <h3>Key Features</h3>
                        <ul class="features-list">
                            <?php foreach ($features as $feature): ?>
                                <li>O <?php echo htmlspecialchars($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>

            <div id="description" class="tab-content">
                <div class="detailed-description">
                    <h3>About This Product</h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <p>This premium product is designed with quality and performance in mind. We carefully select each item to ensure it meets our high standards for durability and functionality.</p>
                </div>
            </div>

            <div id="shipping" class="tab-content">
                <div class="shipping-info">
                    <h3>Shipping Information</h3>
                    <p><strong>Processing Time:</strong> 1-2 business days</p>
                    <p><strong>Delivery Time:</strong> 5-7 business days (UK)</p>
                    <p><strong>Shipping Cost:</strong> Free on orders over £100, otherwise £10</p>
                </div>
            </div>
        </div>

        <?php if ($related_result->num_rows > 0): ?>
            <section class="section">
                <h2 class="section-title">Related Products</h2>
                <div class="products-grid">
                    <?php while ($related = $related_result->fetch_assoc()): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($related['image_url']); ?>" alt="<?php echo htmlspecialchars($related['product_name']); ?>" loading="lazy">
                                <span class="product-badge"><?php echo $related['is_sale'] ? 'Sale' : 'Popular'; ?></span>
                            </div>
                            <div class="product-info">
                                <div class="product-category"><?php echo htmlspecialchars($related['category']); ?></div>
                                <div class="product-name"><?php echo htmlspecialchars($related['product_name']); ?></div>
                                <div class="product-footer">
                                    <div class="product-price">£<?php echo number_format($related['price'], 2); ?></div>
                                </div>
                                <a href="product-detail.php?id=<?php echo $related['product_id']; ?>" class="btn btn-primary btn-small btn-full-width">View Details</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
    <script>
        function switchTab(tabName) {
            const contents = document.querySelectorAll('.tab-content');
            const buttons = document.querySelectorAll('.tab-btn');
            contents.forEach(c => c.classList.remove('active'));
            buttons.forEach(b => b.classList.remove('active'));
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
