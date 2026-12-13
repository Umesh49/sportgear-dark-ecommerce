<?php
require_once 'config/database.php';
$featured_query = "SELECT * FROM products LIMIT 4";
$featured_result = $conn->query($featured_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportGear - Premium Sports Equipment Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-tag">🏆 Premium Athletic Gear</div>
            <h1>Elevate Your Game</h1>
            <p>Discover premium sports equipment designed for champions. From professional athletes to fitness enthusiasts, we have everything you need to dominate your sport.</p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-primary">Shop Now</a>
                <a href="products.php" class="btn btn-secondary">Explore Collections</a>
            </div>
        </div>
        <div class="hero-stadium"></div>
    </section>

    <div class="container">
        <section class="section" id="categories">
            <h2 class="section-title">Shop by Category</h2>
            <p class="section-subtitle">Find exactly what you're looking for</p>
            <div class="categories-grid">
                <div class="category-card" onclick="filterCategory('footwear')">
                    <div class="category-image">👟</div>
                    <div class="category-info">
                        <div class="category-name">Footwear</div>
                        <div class="category-description">Running shoes, trainers & more</div>
                    </div>
                </div>
                <div class="category-card" onclick="filterCategory('clothing')">
                    <div class="category-image">👕</div>
                    <div class="category-info">
                        <div class="category-name">Clothing</div>
                        <div class="category-description">T-shirts, shorts & apparel</div>
                    </div>
                </div>
                <div class="category-card" onclick="filterCategory('accessories')">
                    <div class="category-image">🎒</div>
                    <div class="category-info">
                        <div class="category-name">Accessories</div>
                        <div class="category-description">Bags, caps & gear</div>
                    </div>
                </div>
                <div class="category-card" onclick="filterCategory('equipment')">
                    <div class="category-image">⚽</div>
                    <div class="category-info">
                        <div class="category-name">Equipment</div>
                        <div class="category-description">Balls, rackets & more</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Our best-selling items handpicked for you</p>

            <div class="products-grid" id="featured-products">
                <?php if ($featured_result->num_rows > 0): ?>
                    <?php while ($product = $featured_result->fetch_assoc()): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" loading="lazy">
                                <?php if ($product['is_sale']): ?>
                                    <span class="product-badge">Sale</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <div class="product-category"><?= htmlspecialchars($product['category']) ?></div>
                                <div class="product-name"><?= htmlspecialchars($product['product_name']) ?></div>
                                <div class="product-description"><?= htmlspecialchars($product['description']) ?></div>
                                <div class="product-footer">
                                    <div class="product-price">£<?= number_format($product['price'], 2) ?></div>
                                    <div class="product-stock"><?= $product['stock_quantity'] ?> left</div>
                                </div>
                                <div class="product-actions-group">
                                    <a href="product-detail.php?id=<?= $product['product_id'] ?>" class="btn btn-secondary btn-small btn-full-width">View Details</a>
                                    <button class="btn btn-primary btn-small btn-full-width"
                                        onclick="addToCart(<?= $product['product_id'] ?>, '<?= htmlspecialchars($product['product_name'], ENT_QUOTES) ?>', <?= $product['price'] ?>)">
                                        Buy Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>
