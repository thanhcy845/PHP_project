<?php
session_start();
require_once __DIR__ . '/model/connect.php';

// Require login
if (!isset($_SESSION['id-user'])) {
    header('Location: login.php?redirect=profile');
    exit();
}

$userId = intval($_SESSION['id-user']);
$success = '';
$error = '';

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address  = isset($_POST['address']) ? trim($_POST['address']) : '';

    // Basic validation
    if ($fullname === '' || $email === '') {
        $error = 'Vui lòng nhập đầy đủ họ tên và email.';
    } else {
        // Update basic fields with prepared statement
        $stmt = mysqli_prepare($conn, 'UPDATE users SET fullname = ?, email = ?, phone = ?, address = ? WHERE id = ?');
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssssi', $fullname, $email, $phone, $address, $userId);
            if (!mysqli_stmt_execute($stmt)) {
                $error = 'Không thể cập nhật thông tin. Vui lòng thử lại.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Không thể chuẩn bị truy vấn cập nhật.';
        }

        // Optional password change
        if ($error === '') {
            $newPass = isset($_POST['new_password']) ? $_POST['new_password'] : '';
            $confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
            if ($newPass !== '' || $confirm !== '') {
                if ($newPass !== $confirm) {
                    $error = 'Mật khẩu xác nhận không khớp.';
                } else {
                    // Keep consistent with existing system (md5). Recommend change later to password_hash.
                    $stmt2 = mysqli_prepare($conn, 'UPDATE users SET password = md5(?) WHERE id = ?');
                    if ($stmt2) {
                        mysqli_stmt_bind_param($stmt2, 'si', $newPass, $userId);
                        if (!mysqli_stmt_execute($stmt2)) {
                            $error = 'Không thể cập nhật mật khẩu. Vui lòng thử lại.';
                        }
                        mysqli_stmt_close($stmt2);
                    } else {
                        $error = 'Không thể chuẩn bị truy vấn đổi mật khẩu.';
                    }
                }
            }
        }

        if ($error === '') {
            $success = 'Cập nhật thông tin thành công.';
        }
    }
}

// Fetch current user info
$stmtGet = mysqli_prepare($conn, 'SELECT fullname, username, email, phone, address FROM users WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($stmtGet, 'i', $userId);
mysqli_stmt_execute($stmtGet);
mysqli_stmt_bind_result($stmtGet, $fullname, $username, $email, $phone, $address);
mysqli_stmt_fetch($stmtGet);
mysqli_stmt_close($stmtGet);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hồ sơ cá nhân - LUCID WEAR</title>
    <!-- Bootstrap 5 CSS (standardize with index.php) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Site styles -->
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<?php include __DIR__ . '/model/header.php'; ?>

<main class="container py-5 profile-page">
    <?php
        $displayName = $fullname !== '' ? $fullname : $username;
        if (function_exists('mb_substr')) {
            $initial = strtoupper(mb_substr($displayName, 0, 1, 'UTF-8'));
        } else {
            $initial = strtoupper(substr($displayName, 0, 1));
        }
    ?>

    <div class="profile-header card shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3 gap-md-4 p-4">
            <div class="profile-avatar"><?= htmlspecialchars($initial) ?></div>
            <div>
                <h1 class="h4 mb-1"><?= htmlspecialchars($displayName) ?></h1>
                <div class="text-muted small d-flex flex-wrap gap-3">
                    <span><i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($username) ?></span>
                    <span><i class="fa-solid fa-envelope me-1"></i><?= htmlspecialchars($email) ?></span>
                    <?php if ($phone): ?><span><i class="fa-solid fa-phone me-1"></i><?= htmlspecialchars($phone) ?></span><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success border-start border-4 border-success" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-warning border-start border-4 border-warning" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Sidebar summary -->
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="h6 text-muted mb-3">Thông tin nhanh</h5>
                    <ul class="list-unstyled small mb-0 d-grid gap-2">
                        <li><i class="fa-solid fa-id-card me-2"></i>Họ tên: <strong><?= htmlspecialchars($fullname) ?></strong></li>
                        <li><i class="fa-solid fa-at me-2"></i>Email: <strong><?= htmlspecialchars($email) ?></strong></li>
                        <li><i class="fa-solid fa-location-dot me-2"></i>Địa chỉ: <strong><?= htmlspecialchars($address ?: '—') ?></strong></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main form -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="post" autocomplete="off" novalidate>
                        <h5 class="h6 text-muted mb-3">Thông tin cá nhân</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" name="fullname" class="form-control" placeholder="Nguyễn Văn A" value="<?= htmlspecialchars($fullname) ?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tên đăng nhập</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($username) ?>" disabled />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($email) ?>" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" placeholder="09xx xxx xxx" value="<?= htmlspecialchars($phone) ?>" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" name="address" class="form-control" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" value="<?= htmlspecialchars($address) ?>" />
                            </div>
                        </div>

                        <hr class="my-4" />

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h5 class="h6 text-muted mb-0">Đổi mật khẩu</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="togglePasswordChange">
                                <label class="form-check-label" for="togglePasswordChange">Bật</label>
                            </div>
                        </div>

                        <div id="passwordFields" class="row g-3 collapse">
                            <div class="col-md-6">
                                <label class="form-label">Mật khẩu mới</label>
                                <input type="password" name="new_password" class="form-control" autocomplete="new-password" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Xác nhận mật khẩu mới</label>
                                <input type="password" name="confirm_password" class="form-control" autocomplete="new-password" />
                            </div>
                            <div class="col-12">
                                <p class="text-muted small mb-0"><i class="fa-solid fa-circle-info me-1"></i>Để trống nếu bạn không muốn đổi mật khẩu.</p>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 gap-2">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fa-solid fa-arrow-left me-2"></i>Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const toggle = document.getElementById('togglePasswordChange');
  const target = document.getElementById('passwordFields');
  if (toggle && target) {
    toggle.addEventListener('change', function(){
      const bsCollapse = bootstrap.Collapse.getOrCreateInstance(target, {toggle: false});
      if (this.checked) { bsCollapse.show(); } else { bsCollapse.hide(); }
    });
  }
});
</script>
</body>
</html>
