<?php
session_start();
include 'includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    
    // 1. Xóa tất cả câu hỏi thuộc đề thi này trước
    $conn->query("DELETE FROM questions WHERE exam_id = $id");

    // 2. Sau đó mới xóa đề thi
    $conn->query("DELETE FROM exams WHERE id = $id");

    header("Location: exams.php");
} else {
    header("Location: exams.php");
}
?>