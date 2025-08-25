<?php
    session_start();
    error_reporting(E_ALL ^ E_DEPRECATED);
    // Correct path: this file is in project root
    require_once 'model/connect.php';

    if (isset($_POST['submit']))
    {
        // Optional redirect after login success
        $redirect = isset($_POST['redirect']) ? trim($_POST['redirect']) : '';
        // basic sanitization: allow only relative .php paths without protocol
        if ($redirect !== '' && (preg_match('/^https?:\/\//i', $redirect) || strpos($redirect, '\\') !== false)) {
            $redirect = '';
        }

        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE username = '$username' AND password = md5('$password')";
        $res = mysqli_query($conn,$sql);

        $rows = mysqli_num_rows($res);
        if ($rows > 0)
        {
            $_SESSION['username'] = $username; // Initializing Session,Khởi tạo Session cho username
            while($row = mysqli_fetch_assoc($res)) {
                $_SESSION['id-user'] = $row['id'];
            }
            // Redirect to intended page or fallback to cart
            if ($redirect !== '') {
                header("location:" . $redirect);
            } else {
                header("location:cart.php?ls=success");
            }
            exit();

        } else {
            $_SESSION['error'] = 'Tên đăng nhập hoặc mật khẩu không hợp lệ!';
            // Redirect back to login and preserve redirect param if present
            if ($redirect !== '') {
                header("location:login.php?error=wrong&redirect=" . urlencode($redirect));
            } else {
                header("location:login.php?error=wrong");
            }
            exit();
        }
    } else {
    //    echo 'lala';
    }
?>