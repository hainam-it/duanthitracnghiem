<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $teacher_id = $_SESSION['user_id'];
    
    // Tạo đề thi mới
    $stmt = $conn->prepare("INSERT INTO exams (title, teacher_id, status) VALUES (?, ?, 1)");
    $stmt->bind_param("si", $title, $teacher_id);
    
    if ($stmt->execute()) {
        $new_exam_id = $conn->insert_id;
        // Chuyển hướng ngay sang trang soạn câu hỏi
        header("Location: exam_detail.php?id=" . $new_exam_id);
        exit();
    } else {
        $error = "Lỗi hệ thống!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo đề thi mới</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php $page = 'exams'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <h2><i class="fa-solid fa-plus-circle"></i> Tạo đề thi mới</h2>
                <a href="exams.php" class="btn-create" style="background: #888;">Quay lại</a>
            </div>

            <div class="form-card">
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Tên đề thi / Bài kiểm tra:</label>
                        <input type="text" name="title" placeholder="Ví dụ: Kiểm tra 1 tiết Toán Chương 1" required>
                    </div>
                    <button type="submit" class="btn-primary" style="margin-top: 15px;">
                        <i class="fa-solid fa-save"></i> Lưu và Soạn câu hỏi
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>