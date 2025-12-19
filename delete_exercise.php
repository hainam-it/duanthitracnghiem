<?php
session_start();
include 'includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];

    // 1. Lấy đường dẫn file để xóa file vật lý
    $sql = "SELECT file_path FROM assignments WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $file_to_delete = $row['file_path'];
        
        // Nếu có file và file đó tồn tại -> Xóa
        if ($file_to_delete && file_exists($file_to_delete)) {
            unlink($file_to_delete); 
        }
    }

    // 2. Xóa dữ liệu trong CSDL
    $conn->query("DELETE FROM assignments WHERE id = $id");

    header("Location: exercises.php");
}
?>