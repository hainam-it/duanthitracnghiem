<?php
session_start();
include 'includes/db.php';

// Nếu đã đăng nhập thì đá về trang chủ
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$login_error = "";
$register_error = "";
$register_success = "";
$active_form = 'login'; 

// --- XỬ LÝ ĐĂNG NHẬP ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_login'])) {
    $active_form = 'login'; 
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['avatar'] = $user['avatar'];
            $_SESSION['email'] = $user['email']; // Lưu thêm email vào session
            header("Location: index.php");
            exit();
        } else {
            $login_error = "Mật khẩu không đúng!";
        }
    } else {
        $login_error = "Tài khoản không tồn tại!";
    }
}

// --- XỬ LÝ ĐĂNG KÝ ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_register'])) {
    $active_form = 'register'; 
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']); // <--- NHẬN EMAIL TỪ FORM
    $reg_username = trim($_POST['reg_username']);
    $reg_password = trim($_POST['reg_password']);
    $re_password = trim($_POST['re_password']);

    if ($reg_password !== $re_password) {
        $register_error = "Mật khẩu nhập lại không khớp!";
    } else {
        // Kiểm tra username HOẶC email đã tồn tại chưa
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $reg_username, $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $register_error = "Tên đăng nhập hoặc Email đã tồn tại!";
        } else {
            // Tạo tài khoản MỚI (CÓ LƯU EMAIL)
            $default_role = 'student';
            $default_avatar = 'uploads/default-avatar.png';
            
            // Cập nhật câu lệnh INSERT có thêm cột email
            $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, email, role, avatar) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $reg_username, $reg_password, $fullname, $email, $default_role, $default_avatar);
            
            if ($stmt->execute()) {
                $register_success = "Đăng ký thành công! Hãy đăng nhập.";
                $active_form = 'login'; 
            } else {
                $register_error = "Lỗi hệ thống: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập & Đăng ký - Azota System</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-section { display: none; transition: all 0.3s ease-in-out; }
        .form-section.active { display: block; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .toggle-link { text-align: center; margin-top: 15px; font-size: 14px; }
        .toggle-link a { color: #2575fc; font-weight: bold; cursor: pointer; text-decoration: none; }
        .success-msg { background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: center; border: 1px solid #bbf7d0; }
        /* Chỉnh lại login-box cho dài ra chút để chứa đủ form đăng ký */
        .login-box { margin: 20px auto; } 
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <i class="fa-solid fa-cloud-moon"></i>
                <h2>AZOTA SYSTEM</h2>
            </div>

            <div id="login-form" class="form-section <?php echo ($active_form == 'login') ? 'active' : ''; ?>">
                <h3>Đăng nhập hệ thống</h3>
                <?php if($register_success): ?>
                    <div class="success-msg"><i class="fa-solid fa-check-circle"></i> <?php echo $register_success; ?></div>
                <?php endif; ?>
                <?php if($login_error): ?>
                    <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $login_error; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="input-group">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input type="text" name="username" placeholder="Tên đăng nhập" required>
                    </div>
                    <div class="input-group">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" name="password" id="loginPass" placeholder="Mật khẩu" required>
                        <i class="fa-solid fa-eye toggle-password" onclick="togglePass('loginPass', this)"></i>
                    </div>
                    <div class="options-right"><a href="forgot_password.php">Quên mật khẩu?</a></div>
                    <button type="submit" name="btn_login" class="btn-login">Đăng nhập</button>
                </form>
                <div class="toggle-link">Chưa có tài khoản? <a onclick="switchForm('register')">Đăng ký ngay</a></div>
            </div>

            <div id="register-form" class="form-section <?php echo ($active_form == 'register') ? 'active' : ''; ?>">
                <h3>Đăng ký tài khoản mới</h3>
                <?php if($register_error): ?>
                    <div class="error-msg"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $register_error; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="input-group">
                        <i class="fa-solid fa-id-card input-icon"></i>
                        <input type="text" name="fullname" placeholder="Họ và tên hiển thị" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="email" name="email" placeholder="Địa chỉ Email" required>
                    </div>

                    <div class="input-group">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input type="text" name="reg_username" placeholder="Tên đăng nhập" required>
                    </div>
                    <div class="input-group">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" name="reg_password" id="regPass" placeholder="Mật khẩu" required>
                    </div>
                    <div class="input-group">
                        <i class="fa-solid fa-shield-halved input-icon"></i>
                        <input type="password" name="re_password" id="rePass" placeholder="Nhập lại mật khẩu" required>
                    </div>
                    <button type="submit" name="btn_register" class="btn-login" style="margin-top: 15px;">Đăng ký</button>
                </form>
                <div class="toggle-link">Đã có tài khoản? <a onclick="switchForm('login')">Đăng nhập ngay</a></div>
            </div>

        </div>
    </div>

    <script>
        function switchForm(formName) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            if (formName === 'register') {
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
            } else {
                registerForm.classList.remove('active');
                loginForm.classList.add('active');
            }
        }
        function togglePass(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>