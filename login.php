<?php
session_start();
require_once('model/connect.php');

if (isset($_GET['error'])) {
    $error = "Vui lòng kiểm tra lại tài khoản hoặc mật khẩu của bạn!";
} else {
    $error = "";
}

// Optional redirect target after successful login
$redirect = isset($_GET['redirect']) ? trim($_GET['redirect']) : '';

if (isset($_GET['rs'])) {
    $success_message = "Bạn đã đăng ký thành công! Vui lòng đăng nhập để mua hàng.";
}
if (isset($_GET['rf'])) {
    $error = "Đăng ký thất bại! Vui lòng thử lại.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - LUCID WEAR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/logohong.png">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <!-- Header -->
    <?php include("model/header.php"); ?>

    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                    <div class="login-card">
                        <div class="login-header">
                            <p class="form-subtitle">Chào mừng trở lại — đăng nhập để tiếp tục</p>
                            <h4 class="mb-0 fw-bold">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Đăng nhập vào tài khoản
                            </h4>
                        </div>
                        
                        <div class="login-body">
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($success_message)): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                                </div>
                            <?php endif; ?>
                            
                            <form action="login-back.php" method="post" name="form-login">
                                <?php if (!empty($redirect)): ?>
                                    <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                                <?php endif; ?>
                                <div class="form-group">
                                    <label for="username" class="form-label">
                                        <i class="fas fa-user me-2"></i>Tên đăng nhập
                                    </label>
                                    <input type="text" name="username" class="form-control" 
                                           id="username" placeholder="Nhập tên đăng nhập của bạn" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-2"></i>Mật khẩu
                                    </label>
                                    <input type="password" name="password" class="form-control" 
                                           id="password" placeholder="Nhập mật khẩu của bạn" required>
                                </div>
                                
                                <button type="submit" name="submit" class="btn btn-login">
                                    <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                                </button>
                            </form>
                        </div>
                        
                        <div class="login-footer">
                            <p class="mb-0">
                                Chưa có tài khoản? 
                                <a href="register.php" class="register-link">
                                    Đăng ký ngay
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>