<?php
session_start();
include 'includes/db.php';

$message = "";
$step = 1; // Bước 1: Nhập info, Bước 2: Đổi pass

// Xử lý Form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // BƯỚC 1: Kiểm tra tài khoản
    if (isset($_POST['check_user'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Tìm thấy -> Chuyển sang bước 2
            $step = 2;
            $user = $result->fetch_assoc();
            $_SESSION['reset_user_id'] = $user['id']; // Lưu tạm ID user cần reset
        } else {
            $message = "Không tìm thấy tài khoản với email này!";
        }
    }

    // BƯỚC 2: Cập nhật mật khẩu mới
    if (isset($_POST['update_pass'])) {
        $new_pass = trim($_POST['new_password']);
        $user_id = $_SESSION['reset_user_id'];

        // Cập nhật vào DB (Lưu text trần như yêu cầu)
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_pass, $user_id);
        
        if($stmt->execute()) {
            echo "<script>alert('Đổi mật khẩu thành công!'); window.location='login.php';</script>";
            unset($_SESSION['reset_user_id']);
        } else {
            $message = "Lỗi hệ thống!";
        }
        $step = 2; // Giữ nguyên form nếu lỗi
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h3>Khôi phục mật khẩu</h3>
            
            <?php if($message): ?>
                <div class="error-msg" style="background:#fff3cd; color:#856404;"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($step == 1): ?>
            <form action="" method="POST">
                <p style="font-size: 14px; color: #666; margin-bottom: 20px;">
                    Nhập tên đăng nhập và email đã đăng ký để lấy lại mật khẩu.
                </p>
                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="username" placeholder="Tên đăng nhập" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email đăng ký" required>
                </div>
                <button type="submit" name="check_user" class="btn-login">Tiếp tục</button>
                <div class="footer-login">
                    <a href="login.php">Quay lại đăng nhập</a>
                </div>
            </form>
            <?php endif; ?>

            <?php if ($step == 2): ?>
            <form action="" method="POST">
                <p style="font-size: 14px; color: green; margin-bottom: 20px;">
                    Đã xác minh! Mời nhập mật khẩu mới.
                </p>
                <div class="input-group">
                    <i class="fa-solid fa-key"></i>
                    <input type="password" name="new_password" placeholder="Mật khẩu mới" required>
                </div>
                <button type="submit" name="update_pass" class="btn-login">Cập nhật mật khẩu</button>
            </form>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>