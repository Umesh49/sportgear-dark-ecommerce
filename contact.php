<?php
require_once 'config/database.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Name is required';
    if ($email === '') $errors[] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';
    if ($subject === '') $errors[] = 'Subject is required';
    if ($message === '') $errors[] = 'Message is required';

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
            if ($stmt->execute()) {
                $success = 'Thank you! Your message has been sent successfully.';
                $_POST = [];
            } else {
                $errors[] = 'Failed to send message: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SportGear</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="contact-hero">
        <div class="hero-contact-content">
            <div class="hero-contact-text">
                <div class="hero-badge">Get In Touch</div>
                <h1>Contact SportGear</h1>
                <p>We're here to help! Whether you have questions about your order, need product advice, or want to explore partnerships, our team is ready to assist you.</p>
            </div>
            <div class="hero-contact-quick">
                <div class="quick-contact-item"><span class="quick-text">+44 (0) 161 555 0147</span></div>
                <div class="quick-contact-item"><span class="quick-text">support@sportgear.co.uk</span></div>
                <div class="quick-contact-item"><span class="quick-text">Manchester, UK</span></div>
            </div>
        </div>
    </section>

    <div class="container">
        <section class="section contact-form-section">
            <h2 class="section-title">Send us a Message</h2>
            <p class="section-subtitle">Have questions or feedback? We'll get back to you within 24 hours</p>

            <div class="contact-wrapper-center">
                <form method="POST" id="contactForm" novalidate>
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        <span class="error-message" id="name-error"></span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            <span class="error-message" id="email-error"></span>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            <span class="error-message" id="phone-error"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <select id="subject" name="subject" required>
                           <option value="">Select a subject</option>
                            <option value="product_info" <?php echo (($_POST['subject'] ?? '') === 'product_info') ? 'selected' : ''; ?>>Product Information & Specifications</option>
                            <option value="order_status" <?php echo (($_POST['subject'] ?? '') === 'order_status') ? 'selected' : ''; ?>>Order Status & Tracking</option>
                            <option value="delivery_issue" <?php echo (($_POST['subject'] ?? '') === 'delivery_issue') ? 'selected' : ''; ?>>Delivery Issue</option>
                            <option value="payment_issue" <?php echo (($_POST['subject'] ?? '') === 'payment_issue') ? 'selected' : ''; ?>>Payment Problem</option>
                            <option value="damaged_item" <?php echo (($_POST['subject'] ?? '') === 'damaged_item') ? 'selected' : ''; ?>>Damaged or Defective Item</option>
                            <option value="return_exchange" <?php echo (($_POST['subject'] ?? '') === 'return_exchange') ? 'selected' : ''; ?>>Return & Exchange</option>
                            <option value="refund_status" <?php echo (($_POST['subject'] ?? '') === 'refund_status') ? 'selected' : ''; ?>>Refund Status</option>
                            <option value="bulk_order" <?php echo (($_POST['subject'] ?? '') === 'bulk_order') ? 'selected' : ''; ?>>Bulk & Team Orders</option>
                            <option value="warranty" <?php echo (($_POST['subject'] ?? '') === 'warranty') ? 'selected' : ''; ?>>Warranty & Care</option>
                            <option value="discount_codes" <?php echo (($_POST['subject'] ?? '') === 'discount_codes') ? 'selected' : ''; ?>>Discount Codes & Offers</option>
                            <option value="feedback" <?php echo (($_POST['subject'] ?? '') === 'feedback') ? 'selected' : ''; ?>>Feedback & Suggestions</option>
                            <option value="partnership" <?php echo (($_POST['subject'] ?? '') === 'partnership') ? 'selected' : ''; ?>>Partnership Inquiry</option>
                            <option value="other" <?php echo (($_POST['subject'] ?? '') === 'other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                        <span class="error-message" id="subject-error"></span>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        <span class="error-message" id="message-error"></span>
                    </div>

                    <div class="form-group checkbox">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms" class="checkbox-label">I agree to the privacy policy and terms of service</label>
                        <span class="error-message" id="terms-error"></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full-width">Send Message</button>
                </form>
            </div>
        </section>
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
            <?php endif; ?>
        });
    </script>
</body>
</html>
