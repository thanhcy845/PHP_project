<?php
session_start();
require_once __DIR__ . '/model/connect.php';

// Ensure cart exists and not empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Require login before checkout
if (!isset($_SESSION['user_id']) && !isset($_SESSION['id-user'])) {
    header('Location: login.php?redirect=checkout.php');
    exit;
}

$errors = [];
$values = [
    'fullname' => $_SESSION['username'] ?? '',
    'phone' => '',
    'email' => '',
    'address' => '',
    'note' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $k => $_) {
        if (isset($_POST[$k])) $values[$k] = trim($_POST[$k]);
    }

    if ($values['fullname'] === '') $errors['fullname'] = 'Vui lòng nhập họ và tên';
    if ($values['phone'] === '') $errors['phone'] = 'Vui lòng nhập số điện thoại';
    if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email không hợp lệ';
    if ($values['address'] === '') $errors['address'] = 'Vui lòng nhập địa chỉ nhận hàng';

    if (empty($errors)) {
        // Ensure shipping table exists (store delivery info separate from orders schema)
        $createShipping = "CREATE TABLE IF NOT EXISTS order_shipping (
            order_id INT UNSIGNED NOT NULL PRIMARY KEY,
            fullname VARCHAR(150) NOT NULL,
            phone VARCHAR(30) NOT NULL,
            email VARCHAR(150) NOT NULL,
            address VARCHAR(255) NOT NULL,
            note TEXT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        mysqli_query($conn, $createShipping);

        // Begin transaction (note: if product_order is MyISAM, FK/rollback won't apply there)
        mysqli_query($conn, "START TRANSACTION");
        $ok = true;

        // Insert base order (matching existing schema: total, date_order, status, user_id)
        $sum = 0;
        foreach ($_SESSION['cart'] as $it) { $sum += ((int)$it['price'] * (int)$it['quantity']); }
        $status = 0;
        // Support both session keys: user_id (new) and id-user (legacy from login-back.php)
        $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : (int)($_SESSION['id-user'] ?? 0);

        $stmtOrder = mysqli_prepare($conn, "INSERT INTO orders(total, date_order, status, user_id) VALUES(?, NOW(), ?, ?)");
        mysqli_stmt_bind_param($stmtOrder, 'dii', $sum, $status, $userId);
        if (!mysqli_stmt_execute($stmtOrder)) { $ok = false; }
        $orderId = mysqli_insert_id($conn);
        mysqli_stmt_close($stmtOrder);

        // Insert items into existing product_order table: (order_id, product_id, quantity)
        if ($ok) {
            $stmtItem = mysqli_prepare($conn, "INSERT INTO product_order(order_id, product_id, quantity) VALUES(?,?,?)");
            foreach ($_SESSION['cart'] as $it) {
                $pid = (int)$it['id'];
                $qty = (int)$it['quantity'];
                mysqli_stmt_bind_param($stmtItem, 'iii', $orderId, $pid, $qty);
                if (!mysqli_stmt_execute($stmtItem)) { $ok = false; break; }
            }
            mysqli_stmt_close($stmtItem);
        }

        // Save shipping info
        if ($ok) {
            $stmtShip = mysqli_prepare($conn, "INSERT INTO order_shipping(order_id, fullname, phone, email, address, note) VALUES(?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmtShip, 'isssss', $orderId, $values['fullname'], $values['phone'], $values['email'], $values['address'], $values['note']);
            if (!mysqli_stmt_execute($stmtShip)) { $ok = false; }
            mysqli_stmt_close($stmtShip);
        }

        if ($ok) {
            mysqli_query($conn, "COMMIT");
            $_SESSION['cart'] = [];
            header('Location: donhangdadat.php?order_id=' . $orderId);
            exit;
        } else {
            mysqli_query($conn, "ROLLBACK");
            $errors['general'] = 'Có lỗi khi lưu đơn hàng. Vui lòng thử lại.';
        }
    }
}

// Calculate summary
$cart_items = $_SESSION['cart'];
$total_price = 0;
foreach ($cart_items as $item) {
    $total_price += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - LUCID WEAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/model/header.php'; ?>

<main class="container my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="cart.php">Giỏ hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Thanh toán</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><h5 class="mb-0">Thông tin giao hàng</h5></div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-warning"><strong>Vui lòng kiểm tra lại:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form method="post" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($values['fullname']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($values['phone']) ?>" required>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($values['email']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Địa chỉ nhận hàng</label>
                                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($values['address']) ?>" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ghi chú (tuỳ chọn)</label>
                                <textarea name="note" rows="3" class="form-control" placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao "><?= htmlspecialchars($values['note']) ?></textarea>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <a href="cart.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Quay lại giỏ hàng</a>
                            <button class="btn btn-primary">Xác nhận đặt hàng</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><h5 class="mb-0">Tóm tắt đơn hàng</h5></div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($cart_items as $it): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small"><?= htmlspecialchars($it['name']) ?></div>
                                    <div class="text-muted small">x<?= (int)$it['quantity'] ?></div>
                                </div>
                                <div class="fw-semibold small"><?= number_format($it['price'] * $it['quantity']) ?> đ</div>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Tạm tính</span>
                            <span><?= number_format($total_price) ?> đ</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Vận chuyển</span>
                            <span class="text-success">Miễn phí</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Tổng cộng</strong>
                            <strong class="text-primary"><?= number_format($total_price) ?> đ</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <?php include __DIR__ . '/model/footer.php'; ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
