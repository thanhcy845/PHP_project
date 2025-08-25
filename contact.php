<?php
session_start();
require_once __DIR__ . '/model/connect.php';

$sent = false;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'Vui lòng nhập họ tên';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ';
    if ($message === '') $errors[] = 'Vui lòng nhập nội dung';

    if (empty($errors)) {
        // For now, just mark as sent; could be saved to DB or emailed later.
        $sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - LUCID WEAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include __DIR__ . '/model/header.php'; ?>

<main class="container my-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <h1 class="h4 mb-3">Liên hệ với LUCID WEAR</h1>
            <p class="text-muted">Chúng tôi luôn sẵn sàng lắng nghe phản hồi của bạn.</p>
            <?php if ($sent): ?>
                <div class="alert alert-success"><i class="fa-regular fa-circle-check me-2"></i>Đã gửi liên hệ thành công!</div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-warning">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="post" class="card p-3 p-md-4">
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@domain.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nội dung</label>
                    <textarea name="message" rows="5" class="form-control" placeholder="Nội dung cần liên hệ" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                <div class="text-end">
                    <button class="btn btn-primary" type="submit">Gửi liên hệ</button>
                </div>
            </form>
        </div>
        <div class="col-lg-6">
            <div class="card h-100 p-3 p-md-4">
                <h2 class="h5 mb-3">Thông tin cửa hàng</h2>
                <ul class="list-unstyled mb-4">
                    <li class="mb-2"><i class="fa-solid fa-location-dot me-2"></i>123 Đường Thời Trang, Q.1, TP.HCM</li>
                    <li class="mb-2"><i class="fa-solid fa-phone me-2"></i>0123 456 789</li>
                    <li class="mb-2"><i class="fa-solid fa-envelope me-2"></i>support@lucidwear.vn</li>
                </ul>
                <div class="ratio ratio-16x9">
                    <iframe src="https://maps.google.com/maps?q=Ho%20Chi%20Minh%20City&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen loading="lazy"></iframe>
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
