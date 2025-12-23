<?php
session_start();
include 'includes/db.php';

// Kiểm tra xem có phải gửi từ form không
if (!isset($_SESSION['user_id']) || $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: exams.php");
    exit();
}

// Lấy dữ liệu từ form
$exam_id = intval($_POST['exam_id']);
$student_id = $_SESSION['user_id'];
$user_answers = isset($_POST['answer']) ? $_POST['answer'] : []; // Mảng: [id_câu_hỏi => 'A']

// 1. LẤY ĐÁP ÁN ĐÚNG TỪ DATABASE
$sql = "SELECT id, correct_option FROM questions WHERE exam_id = $exam_id";
$result = $conn->query($sql);

$total_questions = $result->num_rows;
$correct_count = 0;
$question_data = []; 

if ($total_questions > 0) {
    while ($row = $result->fetch_assoc()) {
        $qid = $row['id'];
        $correct_opt = trim($row['correct_option']);
        
        // Lưu vào mảng tạm
        $question_data[$qid] = $correct_opt;

        // So sánh
        if (isset($user_answers[$qid]) && trim($user_answers[$qid]) === $correct_opt) {
            $correct_count++;
        }
    }
}

// 2. TÍNH ĐIỂM (THANG 10)
if ($total_questions > 0) {
    $score = ($correct_count / $total_questions) * 10;
    $score = round($score, 2); 
} else {
    $score = 0;
}

// 3. LƯU KẾT QUẢ TỔNG
$stmt = $conn->prepare("INSERT INTO exam_results (exam_id, student_id, score) VALUES (?, ?, ?)");
$stmt->bind_param("iid", $exam_id, $student_id, $score);

if ($stmt->execute()) {
    $result_id = $conn->insert_id; 
} else {
    die("Lỗi lưu điểm: " . $conn->error);
}

// 4. LƯU CHI TIẾT TỪNG CÂU
$stmt_detail = $conn->prepare("INSERT INTO exam_answers (result_id, question_id, selected_option) VALUES (?, ?, ?)");

foreach ($question_data as $qid => $correct_opt) {
    $selected = isset($user_answers[$qid]) ? $user_answers[$qid] : null;
    $stmt_detail->bind_param("iis", $result_id, $qid, $selected);
    $stmt_detail->execute();
}

// 5. CHUYỂN HƯỚNG SANG TRANG KẾT QUẢ
header("Location: result_exam.php?id=$result_id");
exit();
?>