<?php
session_start();
include 'includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];
    // Xóa user
    $conn->query("DELETE FROM users WHERE id = $id");
    header("Location: users.php");
}