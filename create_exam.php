<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 1. LẤY DANH SÁCH LỚP HỌC (Để đưa vào menu chọn)
$classes = $conn->query("SELECT * FROM classes ORDER BY id DESC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $class_id = $_POST['class_id']; // Lấy ID lớp từ form
    $teacher_id = $_SESSION['user_id'];
    
    // 2. CẬP NHẬT CÂU LỆNH INSERT (Thêm class_id)
    $stmt = $conn->prepare("INSERT INTO exams (title, teacher_id, class_id, status) VALUES (?, ?, ?, 1)");
    // "sii" nghĩa là: string (tên đề), integer (id gv), integer (id lớp)
    $stmt->bind_param("sii", $title, $teacher_id, $class_id);
    
    if ($stmt->execute()) {
        $new_exam_id = $conn->insert_id;
        // Chuyển hướng sang trang soạn câu hỏi
        header("Location: exam_detail.php?id=" . $new_exam_id);
        exit();
    } else {
        $error = "Lỗi hệ thống: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo đề thi mới</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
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
                <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label>Tên đề thi / Bài kiểm tra:</label>
                        <input type="text" name="title" placeholder="Ví dụ: Kiểm tra 1 tiết Toán Chương 1" required>
                    </div>

                    <div class="form-group">
                        <label>Dành cho lớp:</label>
                        <select name="class_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                            <option value="">-- Chọn lớp áp dụng --</option>
                            <?php if ($classes->num_rows > 0): ?>
                                <?php while($c = $classes->fetch_assoc()): ?>
                                    <option value="<?php echo $c['id']; ?>">
                                        <?php echo htmlspecialchars($c['class_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <option value="" disabled>Chưa có lớp nào. Hãy tạo lớp trước!</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary" style="margin-top: 15px; width: 100%;">
                        <i class="fa-solid fa-save"></i> Lưu và Soạn câu hỏi
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>