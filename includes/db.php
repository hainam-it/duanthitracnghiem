<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tracnghiem_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>