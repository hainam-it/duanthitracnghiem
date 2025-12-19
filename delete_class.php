<?php
session_start();
include 'includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    
    // 1. Cập nhật học sinh trong lớp này thành "Không có lớp" (NULL)
    $conn->query("UPDATE users SET class_id = NULL WHERE class_id = $id");

    // 2. Xóa lớp
    $conn->query("DELETE FROM classes WHERE id = $id");

    header("Location: classes.php");
}
?>