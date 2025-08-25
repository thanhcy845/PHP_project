<?php 
session_start();
require_once('model/connect.php'); 

if (isset($_GET['error'])) {
    $error = "Đăng ký thất bại! Vui lòng kiểm tra lại thông tin.";
} else {
    $error = "";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - LUCID WEAR</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/logohong.png">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <!-- Header -->
    <?php include("model/header.php"); ?>
    <div class="register-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                    <div class="register-card">
                        <div class="register-header">
                            <p class="form-subtitle">Tạo tài khoản để bắt đầu mua sắm</p>
                            <h4 class="mb-0 fw-bold">
                                <i class="fas fa-user-plus me-2"></i>
                                Đăng ký tài khoản mới
                            </h4>
                        </div>
                        
                        <div class="register-body">
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                                </div>
                            <?php endif; ?>
                            
                            <form action="register-back.php" method="POST" name="myForm" onsubmit="return validateForm();">
                                <div class="form-group">
                                    <label for="fullname" class="form-label">
                                        <i class="fas fa-user-circle me-2"></i>Họ và tên đầy đủ
                                    </label>
                                    <input type="text" name="fullname" class="form-control" 
                                           id="fullname" placeholder="Nhập họ tên đầy đủ của bạn" required>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="username" class="form-label">
                                            <i class="fas fa-user me-2"></i>Tên đăng nhập
                                        </label>
                                        <input type="text" name="username" class="form-control" 
                                               id="username" placeholder="Nhập tên đăng nhập" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-2"></i>Email
                                        </label>
                                        <input type="email" name="email" class="form-control" 
                                               id="email" placeholder="Nhập địa chỉ email" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="phone" class="form-label">
                                            <i class="fas fa-phone me-2"></i>Số điện thoại
                                        </label>
                                        <input type="text" name="phone" class="form-control" 
                                               id="phone" placeholder="Nhập số điện thoại" 
                                               onkeypress="return event.charCode >= 48 && event.charCode <= 57" 
                                               minlength="9" maxlength="11" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="address" class="form-label">
                                            <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ
                                        </label>
                                        <input type="text" name="address" class="form-control" 
                                               id="address" placeholder="Nhập địa chỉ của bạn" required>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="password" class="form-label">
                                            <i class="fas fa-lock me-2"></i>Mật khẩu
                                        </label>
                                        <input type="password" name="password" class="form-control" 
                                               id="password" placeholder="Nhập mật khẩu" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="confirmPassword" class="form-label">
                                            <i class="fas fa-lock me-2"></i>Xác nhận mật khẩu
                                        </label>
                                        <input type="password" name="confirmPassword" class="form-control" 
                                               id="confirmPassword" placeholder="Nhập lại mật khẩu" required>
                                    </div>
                                </div>
                                
                                <button type="submit" name="submit" class="btn btn-register">
                                    <i class="fas fa-user-plus me-2"></i>Đăng ký tài khoản
                                </button>
                            </form>
                        </div>
                        
                        <div class="register-footer">
                            <p class="mb-0">
                                Đã có tài khoản? 
                                <a href="login.php" class="login-link">
                                    Đăng nhập ngay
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
    
    <script>
    function validateForm() {
        var password = document.forms["myForm"]["password"].value;
        var confirmPassword = document.forms["myForm"]["confirmPassword"].value;
        
        if (password !== confirmPassword) {
            alert("Mật khẩu xác nhận không khớp!");
            return false;
        }
        
        if (password.length < 6) {
            alert("Mật khẩu phải có ít nhất 6 ký tự!");
            return false;
        }
        
        return true;
    }
    </script>
</body>
</html>
