<?php
session_start();
require_once __DIR__ . '/model/connect.php';

// Require login (support both user_id and legacy id-user)
if (!isset($_SESSION['user_id']) && !isset($_SESSION['id-user'])) {
    header('Location: login.php');
    exit;
}
$uid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : (int)($_SESSION['id-user'] ?? 0);

// Fetch all orders of this user (treat any status as placed for now)
$orders = [];
$stmt = mysqli_prepare($conn, "SELECT id, total, date_order, status FROM orders WHERE user_id=? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $oid, $ototal, $odate, $ostatus);
while (mysqli_stmt_fetch($stmt)) {
    $orders[] = [
        'id' => $oid,
        'total' => $ototal,
        'date_order' => $odate,
        'status' => $ostatus,
    ];
}
mysqli_stmt_close($stmt);

// Helper: load shipping per order
function load_shipping($conn, $orderId) {
    $s = mysqli_prepare($conn, "SELECT fullname, phone, email, address, note FROM order_shipping WHERE order_id=?");
    mysqli_stmt_bind_param($s, 'i', $orderId);
    mysqli_stmt_execute($s);
    mysqli_stmt_bind_result($s, $fullname, $phone, $email, $address, $note);
    $has = mysqli_stmt_fetch($s);
    mysqli_stmt_close($s);
    if ($has) return compact('fullname','phone','email','address','note');
    return null;
}

// Helper: load items per order
function load_items($conn, $orderId) {
    $items = [];
    $si = mysqli_prepare($conn, "SELECT po.product_id, p.name, p.price, po.quantity, p.image FROM product_order po JOIN products p ON p.id = po.product_id WHERE po.order_id=?");
    mysqli_stmt_bind_param($si, 'i', $orderId);
    mysqli_stmt_execute($si);
    mysqli_stmt_bind_result($si, $pid, $pname, $pprice, $qty, $pimg);
    while (mysqli_stmt_fetch($si)) {
        $items[] = [
            'product_id' => $pid,
            'name' => $pname,
            'price' => $pprice,
            'quantity' => $qty,
            'image' => $pimg,
        ];
    }
    mysqli_stmt_close($si);
    return $items;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi - LUCID WEAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/model/header.php'; ?>

<main class="container my-5 orders-page">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Đơn hàng của tôi</li>
        </ol>
    </nav>

    <h1 class="h4 mb-4">Đơn hàng đã đặt</h1>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info"><i class="fa-regular fa-circle-info me-2"></i>Bạn chưa có đơn hàng nào.</div>
    <?php else: ?>
        <div class="accordion" id="ordersAccordion">
            <?php foreach ($orders as $index => $o): 
                $ship = load_shipping($conn, $o['id']);
                $items = load_items($conn, $o['id']);
                $panelId = 'orderPanel' . $o['id'];
            ?>
            <div class="accordion-item mb-3 shadow-sm rounded-3 overflow-hidden">
                <h2 class="accordion-header" id="heading<?= $o['id'] ?>">
                    <button class="accordion-button <?= $index>0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $panelId ?>" aria-expanded="<?= $index===0 ? 'true':'false' ?>" aria-controls="<?= $panelId ?>">
                        <div class="w-100 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Đơn #<?= $o['id'] ?> • <?= htmlspecialchars($o['date_order']) ?></div>
                                <div class="text-muted small">Tổng: <strong class="text-primary"><?= number_format($o['total']) ?> đ</strong></div>
                            </div>
                            <span class="badge bg-<?= (int)$o['status'] === 1 ? 'success' : 'secondary' ?> ms-3">
                                <?= (int)$o['status'] === 1 ? 'Hoàn tất' : 'Đã đặt' ?>
                            </span>
                        </div>
                    </button>
                </h2>
                <div id="<?= $panelId ?>" class="accordion-collapse collapse <?= $index===0 ? 'show':'' ?>" aria-labelledby="heading<?= $o['id'] ?>" data-bs-parent="#ordersAccordion">
                    <div class="accordion-body">
                        <?php if ($ship): ?>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header bg-white">Thông tin giao hàng</div>
                                    <div class="card-body small">
                                        <div><strong>Người nhận:</strong> <?= htmlspecialchars($ship['fullname']) ?></div>
                                        <div><strong>Điện thoại:</strong> <?= htmlspecialchars($ship['phone']) ?></div>
                                        <div><strong>Email:</strong> <?= htmlspecialchars($ship['email']) ?></div>
                                        <div><strong>Địa chỉ:</strong> <?= htmlspecialchars($ship['address']) ?></div>
                                        <?php if (!empty($ship['note'])): ?><div><strong>Ghi chú:</strong> <?= htmlspecialchars($ship['note']) ?></div><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header bg-white">Tổng tiền</div>
                                    <div class="card-body d-flex align-items-center justify-content-between">
                                        <div class="fs-5 text-primary fw-bold mb-0"><?= number_format($o['total']) ?> đ</div>
                                        <a class="btn btn-outline-primary btn-sm" href="donhangdadat.php?order_id=<?= $o['id'] ?>">
                                            Xem trang xác nhận
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:60px"></th>
                                        <th>Sản phẩm</th>
                                        <th class="text-end">Đơn giá</th>
                                        <th class="text-center">SL</th>
                                        <th class="text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $it): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($it['image'])): ?>
                                                <img src="<?= htmlspecialchars($it['image']) ?>" alt="<?= htmlspecialchars($it['name']) ?>" class="rounded" style="width:50px;height:50px;object-fit:cover;">
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-semibold small"><?= htmlspecialchars($it['name']) ?></td>
                                        <td class="text-end small"><?= number_format($it['price']) ?> đ</td>
                                        <td class="text-center small">x<?= (int)$it['quantity'] ?></td>
                                        <td class="text-end small fw-semibold"><?= number_format($it['price'] * $it['quantity']) ?> đ</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <?php include __DIR__ . '/model/footer.php'; ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
