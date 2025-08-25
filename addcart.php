<?php
session_start();
require_once('model/connect.php');

// Function to add product to cart
function addProductToCart($conn, $product_id, $quantity, $color, $size) {
    $sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        $cart_key = $product_id . '_' . $color . '_' . $size;

        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cart_key] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'image' => $product['image'],
                'price' => $product['price'],
                'saleprice' => $product['saleprice'],
                'quantity' => $quantity,
                'color' => $color,
                'size' => $size
            ];
        }
        return true;
    }
    return false;
}

// AJAX Request from detail.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    header('Content-Type: application/json');
    $response = [
        'success' => false,
        'message' => 'Sản phẩm không tồn tại.',
        'cart_count' => 0
    ];

    $product_id = intval($_POST['id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $color = isset($_POST['color']) ? htmlspecialchars($_POST['color']) : 'default';
    $size = isset($_POST['size']) ? htmlspecialchars($_POST['size']) : 'M';

    if (addProductToCart($conn, $product_id, $quantity, $color, $size)) {
        $response['success'] = true;
        $response['message'] = 'Sản phẩm đã được thêm vào giỏ!';
    }

    $total_items = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_items += $item['quantity'];
        }
    }
    $response['cart_count'] = $total_items;

    echo json_encode($response);
    exit;
}

// GET Request from index.php
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    addProductToCart($conn, $product_id, 1, 'default', 'M'); // Add with default options

    if (isset($_GET['buynow']) && $_GET['buynow'] == 'true') {
        header('Location: cart.php');
        exit;
    }

    // Fallback redirect for other GET requests
    header('Location: index.php');
    exit;
}

// Fallback for any other invalid requests
header('Location: index.php');
exit;
?>
