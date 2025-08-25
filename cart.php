<?php
session_start();
require_once('model/connect.php');

// Nếu chưa có giỏ hàng thì tạo rỗng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xóa sản phẩm
if (isset($_GET['remove'])) {
    $id_remove = intval($_GET['remove']);
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $id_remove) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reset index
    header("Location: cart.php");
    exit;
}

// Cập nhật số lượng
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $id) {
                $_SESSION['cart'][$key]['quantity'] = max(1, intval($qty)); // không cho dưới 1
            }
        }
    }
    header("Location: cart.php");
    exit;
}

// Lấy dữ liệu sản phẩm trong giỏ hàng
$cart_items = $_SESSION['cart'];
$total_price = 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - LUCID WEAR</title>
    <meta name="description" content="Giỏ hàng của bạn tại LUCID WEAR - Thời trang chất lượng cao">

    <!-- Favicon -->
    <link rel="icon" href="images/logohong.png" type="image/png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Modern Back to Top Button -->
    <a href="#" class="btn btn-primary back-to-top position-fixed bottom-0 end-0 m-3 rounded-circle">
        <i class="fas fa-arrow-up"></i>
    </a>

    <?php include("model/header.php"); ?>

    <!-- Modern Cart Section -->
    <main class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Giỏ hàng</li>
            </ol>
        </nav>

        <div class="text-center mb-5">
            <h1 class="section-title">Giỏ hàng của bạn</h1>
            <p class="lead text-muted">Xem lại các sản phẩm bạn đã chọn</p>
        </div>

        <?php if (empty($cart_items)) { ?>
            <div class="empty-cart-section text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-shopping-cart text-muted" style="font-size: 5rem;"></i>
                </div>
                <h3 class="mb-3">Giỏ hàng của bạn đang trống</h3>
                <p class="text-muted mb-4">Hãy khám phá các sản phẩm thời trang tuyệt vời của chúng tôi</p>
                <a href="index.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-left me-2"></i>
                    Tiếp tục mua sắm
                </a>
            </div>
        <?php } else { ?>
            <div class="cart-content">
                <form method="post" class="mb-4">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white py-3">
                                    <h5 class="mb-0">Sản phẩm trong giỏ (<?= count($cart_items) ?>)</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table cart-table mb-0">
                                            <thead class="table-light d-none d-lg-table-header-group">
                                                <tr>
                                                    <th scope="col" class="ps-4">Sản phẩm</th>
                                                    <th scope="col">Giá</th>
                                                    <th scope="col">Số lượng</th>
                                                    <th scope="col">Tạm tính</th>
                                                    <th scope="col"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($cart_items as $item) {
                                                    $subtotal = $item['price'] * $item['quantity'];
                                                    $total_price += $subtotal;
                                                ?>
                                                <tr class="cart-item-row">
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <a href="detail.php?id=<?= $item['id'] ?>">
                                                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-fluid rounded me-3" style="width: 90px; height: 90px; object-fit: cover;">
                                                            </a>
                                                            <div>
                                                                <a href="detail.php?id=<?= $item['id'] ?>" class="text-dark fw-bold text-decoration-none mb-1 d-inline-block"><?= htmlspecialchars($item['name']) ?></a>
                                                                <p class="text-muted small mb-1">Màu: <?= htmlspecialchars($item['color']) ?></p>
                                                                <p class="text-muted small mb-0">Size: <?= htmlspecialchars($item['size']) ?></p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="d-lg-none">Giá: </span>
                                                        <span><?= number_format($item['price']) ?> đ</span>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="qty[<?= $item['id'] ?>]" value="<?= intval($item['quantity']) ?>" min="1" class="form-control form-control-sm text-center" style="width: 70px;">
                                                    </td>
                                                    <td class="fw-bold">
                                                        <span class="d-lg-none">Tạm tính: </span>
                                                        <span><?= number_format($subtotal) ?> đ</span>
                                                    </td>
                                                    <td class="text-end pe-4">
                                                        <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')" title="Xóa sản phẩm">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="col-lg-4">
                            <div class="card shadow-sm border-0 custom-sticky">
                                <div class="card-header bg-white py-3">
                                    <h5 class="mb-0">Tổng đơn hàng</h5>
                                </div>
                                <div class="card-body">
                                    <div class="input-group mb-4">
                                        <input type="text" class="form-control" placeholder="Mã giảm giá">
                                        <button class="btn btn-outline-secondary" type="button">Áp dụng</button>
                                    </div>
                                    <ul class="list-group list-group-flush mb-4">
                                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pb-2">
                                            <span>Tạm tính</span>
                                            <span><?= number_format($total_price) ?> đ</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <span>Phí vận chuyển</span>
                                            <span class="text-success">Miễn phí</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 pt-2 mb-2">
                                            <div>
                                                <strong class="h5">Tổng cộng</strong>
                                            </div>
                                            <span class="h5 fw-bold text-primary"><?= number_format($total_price) ?> đ</span>
                                        </li>
                                    </ul>

                                    <div class="d-grid gap-2">
<?php $isLoggedIn = isset($_SESSION['user_id']) || isset($_SESSION['id-user']); ?>
<?php if ($isLoggedIn): ?>
                                        <a href="checkout.php" class="btn btn-primary btn-lg">Tiến hành thanh toán</a>
<?php else: ?>
                                        <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#loginRequiredModal">Tiến hành thanh toán</button>
<?php endif; ?>
                                        <button type="submit" name="update_qty" class="btn btn-outline-secondary">Cập nhật giỏ hàng</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                </form>
            </div>
        <?php } ?>
    </div>

    <?php include("model/footer.php"); ?>

    <!-- Login Required Modal -->
    <div class="modal fade" id="loginRequiredModal" tabindex="-1" aria-labelledby="loginRequiredModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="loginRequiredModalLabel">Yêu cầu đăng nhập</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Bạn cần đăng nhập để tiếp tục thanh toán.
          </div>
          <div class="modal-footer border-0 pt-0">
            <div class="d-flex gap-2 justify-content-end w-100 align-items-start">
              <a class="btn btn-outline-primary" href="register.php">Đăng ký</a>
              <div class="d-flex flex-column align-items-center">
                <a class="btn btn-primary" href="login.php?redirect=checkout.php">Đăng nhập</a>
                <button type="button" class="btn btn-outline-secondary mt-1" data-bs-dismiss="modal">Để sau</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS (required for dropdowns, modals, collapse, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
