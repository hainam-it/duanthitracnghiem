<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Lấy danh sách lớp để cho vào thẻ select
$classes = $conn->query("SELECT * FROM classes");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password']; // Lưu text trần theo yêu cầu cũ
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $class_id = ($role == 'student') ? $_POST['class_id'] : NULL;
    $avatar = 'avatar.png'; // Mặc định

    // Kiểm tra trùng username
    $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
    if ($check->num_rows > 0) {
        $error = "Tên đăng nhập đã tồn tại!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, fullname, email, role, class_id, avatar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $username, $password, $fullname, $email, $role, $class_id, $avatar);
        
        if ($stmt->execute()) {
            header("Location: users.php");
            exit();
        } else {
            $error = "Lỗi hệ thống!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm tài khoản mới</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'users'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <h2><i class="fa-solid fa-user-plus"></i> Thêm tài khoản mới</h2>
                <a href="users.php" class="btn-create" style="background: #888;">Quay lại</a>
            </div>

            <div class="form-card">
                <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
                
                <form action="" method="POST">
                    <div class="grid-2-col">
                        <div class="form-group">
                            <label>Tên đăng nhập:</label>
                            <input type="text" name="username" required>
                        </div>
                        <div class="form-group">
                            <label>Mật khẩu:</label>
                            <input type="text" name="password" value="123456" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Họ và tên:</label>
                        <input type="text" name="fullname" required>
                    </div>

                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="grid-2-col">
                        <div class="form-group">
                            <label>Vai trò:</label>
                            <select name="role" id="roleSelect" onchange="toggleClasses()">
                                <option value="student">Học sinh</option>
                                <option value="teacher">Giáo viên</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        
                        <div class="form-group" id="classDiv">
                            <label>Chọn lớp (Nếu là học sinh):</label>
                            <select name="class_id">
                                <option value="">-- Chưa vào lớp --</option>
                                <?php while($c = $classes->fetch_assoc()): ?>
                                    <option value="<?php echo $c['id']; ?>">
                                        <?php echo $c['class_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 15px;">
                        <i class="fa-solid fa-save"></i> Tạo tài khoản
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleClasses() {
            var role = document.getElementById("roleSelect").value;
            var classDiv = document.getElementById("classDiv");
            // Chỉ hiện chọn lớp nếu là học sinh
            if(role === 'student') {
                classDiv.style.opacity = "1";
                classDiv.style.pointerEvents = "auto";
            } else {
                classDiv.style.opacity = "0.3";
                classDiv.style.pointerEvents = "none";
            }
        }
    </script>
</body>
</html>