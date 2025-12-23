<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = trim($_POST['class_name']);
    $teacher_id = $_SESSION['user_id'];

    if (!empty($class_name)) {
        $stmt = $conn->prepare("INSERT INTO classes (class_name, teacher_id) VALUES (?, ?)");
        $stmt->bind_param("si", $class_name, $teacher_id);
        
        if ($stmt->execute()) {
            header("Location: classes.php");
            exit();
        } else {
            $error = "Lỗi tạo lớp!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm lớp mới</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'classes'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <h2><i class="fa-solid fa-plus-circle"></i> Thêm lớp học mới</h2>
                <a href="classes.php" class="btn-create" style="background: #888;">Quay lại</a>
            </div>

            <div class="form-card">
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Tên lớp học:</label>
                        <input type="text" name="class_name" placeholder="Ví dụ: 12A1 - Niên khóa 2024-2025" required>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px;">
                        <i class="fa-solid fa-check"></i> Lưu lại
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>