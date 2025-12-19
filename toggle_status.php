<?php
session_start();
include 'includes/db.php';

// Kiểm tra login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 1. Lấy trạng thái cũ
    $sql = "SELECT status FROM exams WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $current_status = $row['status'];
        
        // 2. Đảo ngược trạng thái (Nếu 1 thành 0, nếu 0 thành 1)
        $new_status = ($current_status == 1) ? 0 : 1;
        
        // 3. Cập nhật vào DB
        $conn->query("UPDATE exams SET status = $new_status WHERE id = $id");
    }
}

// Quay lại trang danh sách
header("Location: exams.php");
exit();
?>