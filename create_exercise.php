<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $deadline = $_POST['deadline'];
    $teacher_id = $_SESSION['user_id'];
    
    // Xử lý upload file
    $file_path = "";
    if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] == 0) {
        $target_dir = "uploads/";
        // Tạo tên file duy nhất để tránh trùng (thêm thời gian vào tên)
        $file_name = time() . "_" . basename($_FILES["file_upload"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["file_upload"]["tmp_name"], $target_file)) {
            $file_path = $target_file;
        } else {
            $msg = "Lỗi upload file!";
        }
    }

    if (!$msg) {
        $stmt = $conn->prepare("INSERT INTO assignments (title, description, file_path, deadline, teacher_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $desc, $file_path, $deadline, $teacher_id);
        
        if ($stmt->execute()) {
            header("Location: exercises.php");
            exit();
        } else {
            $msg = "Lỗi Database: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giao bài tập mới</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'exercises'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <h2><i class="fa-solid fa-plus-circle"></i> Giao bài tập mới</h2>
                <a href="exercises.php" class="btn-create" style="background: #888;">Hủy bỏ</a>
            </div>

            <div class="form-card">
                <?php if($msg): ?><p style="color:red;"><?php echo $msg; ?></p><?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Tiêu đề bài tập:</label>
                        <input type="text" name="title" placeholder="VD: Bài tập về nhà Đại số Tuần 1" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Mô tả / Hướng dẫn:</label>
                        <textarea name="description" rows="3" placeholder="Ghi chú cho học sinh..."></textarea>
                    </div>

                    <div class="grid-2-col">
                        <div class="form-group">
                            <label>Hạn nộp (Deadline):</label>
                            <input type="datetime-local" name="deadline" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Đính kèm file đề bài (PDF, Word, Ảnh):</label>
                            <input type="file" name="file_upload" style="padding: 7px;">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="margin-top: 15px; width: 100%;">
                        <i class="fa-solid fa-paper-plane"></i> Giao bài
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>