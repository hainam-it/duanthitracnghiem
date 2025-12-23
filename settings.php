<?php
session_start();
include 'includes/db.php';
// Trang này chỉ để demo đổi màu nền, bạn có thể phát triển thêm lưu vào cookie/session
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giao diện</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'settings'; include 'includes/sidebar.php'; ?>
        <div class="main-content">
            <div class="page-header">
                <h2><i class="fa-solid fa-palette"></i> Tùy chỉnh giao diện</h2>
            </div>
            <div class="form-card">
                <p>Chức năng đang phát triển...</p>
                </div>
        </div>
    </div>
</body>
</html>