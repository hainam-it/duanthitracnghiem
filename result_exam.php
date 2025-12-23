<?php
session_start();
include 'includes/db.php';

// Kiểm tra ID kết quả
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: exams.php");
    exit();
}

$result_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// 1. LẤY THÔNG TIN KẾT QUẢ
$sql_info = "SELECT r.*, e.title, e.id as exam_original_id 
             FROM exam_results r 
             JOIN exams e ON r.exam_id = e.id 
             WHERE r.id = $result_id";

// Nếu là học sinh thì chỉ xem được bài của mình
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    $sql_info .= " AND r.student_id = $user_id";
}

$res_info = $conn->query($sql_info)->fetch_assoc();

if (!$res_info) {
    die("<h3>Không tìm thấy kết quả bài thi!</h3><a href='exams.php'>Quay lại</a>");
}

// 2. LẤY CHI TIẾT CÂU HỎI & ĐÁP ÁN
$sql_questions = "SELECT q.*, a.selected_option 
                  FROM questions q 
                  LEFT JOIN exam_answers a ON q.id = a.question_id AND a.result_id = $result_id
                  WHERE q.exam_id = {$res_info['exam_id']} 
                  ORDER BY q.id ASC";
$questions = $conn->query($sql_questions);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả: <?php echo htmlspecialchars($res_info['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <style>
        .result-header {
            background: linear-gradient(135deg, #1a2c5b 0%, #2563eb 100%);
            color: white; padding: 40px; border-radius: 15px; text-align: center; margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3); position: relative; overflow: hidden;
        }
        .score-big { font-size: 64px; font-weight: 800; margin: 10px 0; letter-spacing: -2px; text-shadow: 0 2px 10px rgba(0,0,0,0.2); }
        .score-info { opacity: 0.95; font-size: 16px; font-weight: 500; }
        
        .question-item { border-left-width: 0; border-top: 4px solid #1a2c5b; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; text-transform: uppercase; font-weight: bold; }
        .badge.success { background: #dcfce7; color: #166534; }
        .badge.danger { background: #fee2e2; color: #991b1b; }
        .badge.warning { background: #fef9c3; color: #854d0e; }
        .user-check { float: right; font-size: 18px; margin-top: -2px; }
        
        /* Dark Mode Fix */
        body.dark-mode .result-header { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); border: 1px solid #334155; }
        body.dark-mode .question-item { border-top-color: #3b82f6; }
    </style>
</head>
<body>
    <div class="container">
        <?php $page = 'exams'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <a href="exams.php" style="color: #6b7280; font-size: 14px; display: flex; align-items: center; gap: 5px; margin-bottom: 5px; font-weight: 500;">
                        <i class="fa-solid fa-chevron-left"></i> Quay lại danh sách
                    </a>
                    <h2>Chi tiết kết quả</h2>
                </div>
                <a href="take_exam.php?id=<?php echo $res_info['exam_original_id']; ?>" class="btn-create" style="background: #27ae60;">
                    <i class="fa-solid fa-rotate-right"></i> Làm lại đề này
                </a>
            </div>

            <div class="result-header">
                <p class="score-info" style="text-transform: uppercase;">Kết quả bài thi: <?php echo htmlspecialchars($res_info['title']); ?></p>
                <div class="score-big"><?php echo number_format($res_info['score'], 2); ?></div>
                <p class="score-info">
                    <i class="fa-regular fa-clock"></i> Hoàn thành lúc: <?php echo date('H:i - d/m/Y', strtotime($res_info['created_at'])); ?>
                </p>
            </div>

            <div class="questions-list">
                <?php 
                $i = 1; 
                while($q = $questions->fetch_assoc()): 
                    $user_choice = trim($q['selected_option'] ?? '');
                    $correct_ans = trim($q['correct_option']);
                    
                    $options_arr = ['A' => $q['option_a'], 'B' => $q['option_b'], 'C' => $q['option_c'], 'D' => $q['option_d']];
                ?>
                    <div class="question-item">
                        <div class="q-header">
                            <span><i class="fa-regular fa-circle-question"></i> Câu <?php echo $i++; ?></span>
                            <?php if($user_choice === $correct_ans): ?>
                                <span class="badge success"><i class="fa-solid fa-check"></i> Đúng</span>
                            <?php elseif(empty($user_choice)): ?>
                                <span class="badge warning"><i class="fa-solid fa-minus"></i> Bỏ qua</span>
                            <?php else: ?>
                                <span class="badge danger"><i class="fa-solid fa-xmark"></i> Sai</span>
                            <?php endif; ?>
                        </div>

                        <div class="q-content"><?php echo htmlspecialchars($q['content']); ?></div>

                        <ul class="q-options">
                            <?php foreach($options_arr as $key => $val): 
                                $li_class = '';
                                $icon = '';

                                if ($key === $correct_ans) {
                                    $li_class = 'correct'; // Luôn xanh
                                    if ($key === $user_choice) $icon = '<i class="fa-solid fa-circle-check user-check"></i>';
                                } elseif ($key === $user_choice) {
                                    $li_class = 'wrong'; // Chọn sai -> Đỏ
                                    $icon = '<i class="fa-solid fa-circle-xmark user-check"></i>';
                                }
                            ?>
                                <li class="<?php echo $li_class; ?>">
                                    <b><?php echo $key; ?>.</b> <?php echo htmlspecialchars($val); ?>
                                    <?php echo $icon; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>