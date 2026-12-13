<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'add') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }

    $query = "SELECT * FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        $stmt->close();
        exit;
    }

    $product = $result->fetch_assoc();
    $stmt->close();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $product_id) {
            $item['quantity'] += 1;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = array(
            'product_id' => $product_id,
            'quantity' => 1
        );
    }

    $_SESSION['cartItems'] = count($_SESSION['cart']);
    
    echo json_encode([
        'success' => true,
        'message' => $product['product_name'] . ' added to cart',
        'cart_count' => $_SESSION['cartItems']
    ]);
    exit;
}

if ($action === 'update') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $change = isset($_POST['change']) ? intval($_POST['change']) : 0;
    
    if ($product_id <= 0 || $change === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    }

    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $product_id) {
            $item['quantity'] += $change;
            if ($item['quantity'] < 1) {
                $item['quantity'] = 1;
            }
            break;
        }
    }

    echo json_encode(['success' => true, 'message' => 'Quantity updated']);
    exit;
}

if ($action === 'remove') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }

    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($product_id) {
        return $item['product_id'] !== $product_id;
    });

    $_SESSION['cart'] = array_values($_SESSION['cart']);
    $_SESSION['cartItems'] = count($_SESSION['cart']);

    echo json_encode([
        'success' => true,
        'message' => 'Item removed from cart',
        'cart_count' => $_SESSION['cartItems']
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
?>