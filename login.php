<?php
session_start();
include 'includes/db.php';

$error = "";

// Nếu đã đăng nhập thì đá về trang chủ
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Truy vấn database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // So sánh mật khẩu (dạng text trần)
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['avatar'] = $user['avatar'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Mật khẩu không đúng!";
        }
    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Azota System</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <i class="fa-solid fa-cloud-moon"></i>
                <h2>AZOTA SYSTEM</h2>
            </div>
            <h3>Đăng nhập hệ thống</h3>
            
            <?php if($error): ?>
                <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input type="text" name="username" placeholder="Tên đăng nhập" required>
                </div>
                
                <div class="input-group">
                    <i class="fa-solid fa-lock input-icon"></i>
                    
                    <input type="password" name="password" id="passwordInput" placeholder="Mật khẩu" required>
                    
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
                </div>

                <div class="options-right">
                    <a href="forgot_password.php">Quên mật khẩu?</a>
                </div>

                <button type="submit" class="btn-login">Đăng nhập</button>
            </form>
            
            <div class="divider">
                <span>Hoặc đăng nhập với</span>
            </div>

            <button class="btn-google" onclick="alert('Chức năng đang phát triển!')">
                <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google">
                Google
            </button>

            <div class="footer-login">
                <p>Chưa có tài khoản? <a href="#">Đăng ký ngay</a></p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("passwordInput");
            var toggleIcon = document.querySelector(".toggle-password");

            // Nếu đang ẩn -> hiện
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash"); // Đổi icon thành mắt gạch chéo
            } else {
                // Nếu đang hiện -> ẩn
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye"); // Đổi lại icon mắt thường
            }
        }
    </script>
</body>
</html>