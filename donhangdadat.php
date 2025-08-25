<?php
session_start();
require_once __DIR__ . '/model/connect.php';

// Expect order_id from redirect; fallback to last order for current user_id if available
$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if ($orderId <= 0) {
    $uid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
    if ($uid > 0) {
        $q = mysqli_prepare($conn, "SELECT id FROM orders WHERE user_id=? ORDER BY id DESC LIMIT 1");
        mysqli_stmt_bind_param($q, 'i', $uid);
        mysqli_stmt_execute($q);
        mysqli_stmt_bind_result($q, $orderId);
        mysqli_stmt_fetch($q);
        mysqli_stmt_close($q);
    }
}

if ($orderId <= 0) {
    header('Location: cart.php');
    exit;
}

// Load order (use existing schema: total, date_order, status, user_id)
$stmt = mysqli_prepare($conn, "SELECT total, date_order FROM orders WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $orderId);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $total, $createdAt);
if (!mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    header('Location: cart.php');
    exit;
}
mysqli_stmt_close($stmt);

// Load shipping info
$fullname = $phone = $email = $address = '';
$note = null;
$stmtS = mysqli_prepare($conn, "SELECT fullname, phone, email, address, note FROM order_shipping WHERE order_id=?");
mysqli_stmt_bind_param($stmtS, 'i', $orderId);
mysqli_stmt_execute($stmtS);
mysqli_stmt_bind_result($stmtS, $fullname, $phone, $email, $address, $note);
mysqli_stmt_fetch($stmtS);
mysqli_stmt_close($stmtS);

// Load items from product_order join products to get name/price/image
$items = [];
$stmtItems = mysqli_prepare($conn, "SELECT po.product_id, p.name, p.price, po.quantity, p.image FROM product_order po JOIN products p ON p.id = po.product_id WHERE po.order_id=?");
mysqli_stmt_bind_param($stmtItems, 'i', $orderId);
mysqli_stmt_execute($stmtItems);
mysqli_stmt_bind_result($stmtItems, $pid, $iname, $iprice, $iqty, $iimg);
while (mysqli_stmt_fetch($stmtItems)) {
    $items[] = [
        'product_id' => $pid,
        'name' => $iname,
        'price' => $iprice,
        'quantity' => $iqty,
        'image' => $iimg,
    ];
}
mysqli_stmt_close($stmtItems);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng đã đặt - LUCID WEAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/model/header.php'; ?>

<main class="container my-5">
    <div class="text-center mb-5">
        <div class="display-6 text-success mb-3"><i class="fa-regular fa-circle-check"></i></div>
        <h1 class="h3 mb-2">Đặt hàng thành công!</h1>
        <p class="text-muted">Mã đơn hàng: <strong><?= htmlspecialchars($orderNo) ?></strong></p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><h5 class="mb-0">Thông tin giao hàng</h5></div>
                <div class="card-body">
                    <p class="mb-1"><strong>Họ và tên:</strong> <?= htmlspecialchars($fullname) ?></p>
                    <p class="mb-1"><strong>Số điện thoại:</strong> <?= htmlspecialchars($phone) ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                    <p class="mb-0"><strong>Địa chỉ:</strong> <?= htmlspecialchars($address) ?></p>
                    <?php if (!empty($note)): ?>
                        <p class="mt-2"><strong>Ghi chú:</strong> <?= htmlspecialchars($note) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><h5 class="mb-0">Chi tiết đơn hàng</h5></div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($items as $it): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small"><?= htmlspecialchars($it['name']) ?></div>
                                    <div class="text-muted small">x<?= (int)$it['quantity'] ?></div>
                                </div>
                                <div class="fw-semibold small"><?= number_format($it['price'] * $it['quantity']) ?> đ</div>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Tổng cộng</strong>
                            <strong class="text-primary"><?= number_format($total) ?> đ</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="index.php" class="btn btn-primary">Tiếp tục mua sắm</a>
    </div>
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <?php include __DIR__ . '/model/footer.php'; ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
