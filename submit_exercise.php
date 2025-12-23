<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: exercises.php");
    exit();
}

$assignment_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$msg = "";

// Lấy thông tin bài tập
$assignment = $conn->query("SELECT * FROM assignments WHERE id = $assignment_id")->fetch_assoc();

// Xử lý nộp bài
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] == 0) {
        $target_dir = "uploads/";
        // Tên file = ID bài tập + ID học sinh + Tên gốc (Để tránh trùng)
        $file_name = "bai_" . $assignment_id . "_hs_" . $user_id . "_" . basename($_FILES["submission_file"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["submission_file"]["tmp_name"], $target_file)) {
            // Lưu vào DB
            $stmt = $conn->prepare("INSERT INTO assignment_submissions (assignment_id, user_id, file_path) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $assignment_id, $user_id, $target_file);
            
            if ($stmt->execute()) {
                echo "<script>alert('Nộp bài thành công!'); window.location.href='exercises.php';</script>";
            } else {
                $msg = "Lỗi lưu database!";
            }
        } else {
            $msg = "Lỗi tải file lên server!";
        }
    } else {
        $msg = "Vui lòng chọn file để nộp!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nộp bài tập</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'exercises'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <h2><i class="fa-solid fa-cloud-arrow-up"></i> Nộp bài tập</h2>
                <a href="exercises.php" class="btn-create" style="background:#888;">Quay lại</a>
            </div>

            <div class="form-card">
                <h3 style="color: #1a2c5b; margin-bottom: 10px;"><?php echo htmlspecialchars($assignment['title']); ?></h3>
                <p style="color: #555; margin-bottom: 20px; font-style: italic;">
                    <?php echo nl2br(htmlspecialchars($assignment['description'])); ?>
                </p>

                <?php if($assignment['file_path']): ?>
                    <div style="margin-bottom: 20px; padding: 10px; background: #f0f2f5; border-radius: 8px;">
                        <strong>File đề bài:</strong> 
                        <a href="<?php echo $assignment['file_path']; ?>" target="_blank" style="color: #1976d2;">
                            <i class="fa-solid fa-download"></i> Tải về xem
                        </a>
                    </div>
                <?php endif; ?>

                <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label style="font-weight: bold; font-size: 16px;">Chọn file bài làm của bạn:</label>
                        <p style="font-size: 13px; color: #888; margin-bottom: 10px;">(Hỗ trợ ảnh, word, pdf...)</p>
                        <input type="file" name="submission_file" required style="padding: 10px; border: 2px dashed #ccc; width: 100%; text-align: center;">
                    </div>

                    <?php if($msg): ?><p style="color:red; font-weight:bold;"><?php echo $msg; ?></p><?php endif; ?>

                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 15px; padding: 12px;">
                        <i class="fa-solid fa-paper-plane"></i> Gửi bài ngay
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>