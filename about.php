<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="about-hero">
        <div class="hero-about-content">
            <div class="hero-about-text">
                <div class="hero-badge">🏆 Started in 2024</div>
                <h1>Our Story</h1>
                <p>Born from a university project at Manchester Metropolitan, SportGear has evolved into a thriving UK-wide sports retail platform serving thousands of athletes across the country since launch.</p>
            </div>
            <div class="hero-about-stats">
                <div class="hero-stat">
                    <div class="hero-stat-number">2+</div>
                    <div class="hero-stat-label">Years</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-number">5000+</div>
                    <div class="hero-stat-label">Customers</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-number">350+</div>
                    <div class="hero-stat-label">Products</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-number">UK</div>
                    <div class="hero-stat-label">Delivery</div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <section class="section">
            <div class="about-grid-center">
                <div class="about-text-center">
                    <h2>Who We Are</h2>
                    <p>SportGear began as a final-year university project at Manchester Metropolitan University in July 2024, where four business and computer science students decided to create something meaningful for their peers. From that first order in July 2024 to October 2025, the company has grown into a thriving e-commerce platform serving thousands of athletes across the entire UK.</p>
                    <p>We are a young, ambitious team of Manchester-based entrepreneurs dedicated to breaking down barriers to quality sports equipment. We understand student budgets - because we lived them. Our mission evolved from a university project into a serious business venture whilst maintaining affordability and genuine community values.</p>
                    <p>Every product we stock is personally tested and reviewed by our team members who are actual athletes. We partner directly with suppliers to negotiate better prices for our customers, ensuring that British athletes - whether training for the Olympics or hitting the gym between lectures - have access to world-class gear without breaking their budgets.</p>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-title">Our Core Values</h2>
            <p class="section-subtitle">What drives everything we do</p>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">💪</div>
                    <h3>Performance</h3>
                    <p>We believe in helping athletes unlock their potential through quality equipment and genuine support for their fitness goals.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">⭐</div>
                    <h3>Quality</h3>
                    <p>Every product meets rigorous standards. We don't compromise on durability or performance, even as a student-run venture.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Community</h3>
                    <p>Building a supportive network of students, athletes, and fitness enthusiasts who inspire and motivate each other.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🌍</div>
                    <h3>Sustainability</h3>
                    <p>Committed to eco-friendly practices and responsible sourcing to protect our environment for future generations.</p>
                </div>
            </div>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>