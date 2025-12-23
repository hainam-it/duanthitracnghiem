<?php
session_start();
include 'includes/db.php';

// Kiểm tra đăng nhập & ID đề thi
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: exams.php");
    exit();
}

$exam_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Lấy thông tin đề thi
$exam = $conn->query("SELECT * FROM exams WHERE id = $exam_id")->fetch_assoc();

if (!$exam) die("Đề thi không tồn tại.");

// Lấy danh sách câu hỏi
$questions = $conn->query("SELECT * FROM questions WHERE exam_id = $exam_id");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Làm bài thi: <?php echo htmlspecialchars($exam['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <style>
        .exam-paper { background: white; padding: 40px; border-radius: 10px; max-width: 800px; margin: 0 auto; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .q-item { margin-bottom: 30px; border-bottom: 1px dashed #ddd; padding-bottom: 20px; }
        .q-title { font-weight: bold; font-size: 16px; margin-bottom: 15px; color: #1a2c5b; }
        .radio-group label { display: block; margin-bottom: 10px; cursor: pointer; padding: 10px; border-radius: 5px; border: 1px solid #eee; transition: 0.2s; }
        .radio-group label:hover { background: #f0f8ff; border-color: #1a2c5b; }
        .radio-group input { margin-right: 10px; accent-color: #1a2c5b; }
        
        /* Dark Mode Fix */
        body.dark-mode .exam-paper { background: #1e293b; border: 1px solid #334155; }
        body.dark-mode .q-title { color: #e2e8f0; }
        body.dark-mode .radio-group label { background: #0f172a; border-color: #334155; color: #cbd5e1; }
        body.dark-mode .radio-group label:hover { border-color: #60a5fa; }
    </style>
</head>
<body>
    <div class="container">
        <?php $page = 'exams'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <h2>📝 <?php echo htmlspecialchars($exam['title']); ?></h2>
                <a href="exams.php" class="btn-create" style="background:#888;">Thoát</a>
            </div>

            <div class="exam-paper">
                <form action="submit_exam.php" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn nộp bài?');">
                    
                    <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

                    <?php 
                    if ($questions->num_rows > 0): 
                        $i = 1; 
                        while($q = $questions->fetch_assoc()): 
                    ?>
                        <div class="q-item">
                            <div class="q-title">Câu <?php echo $i++; ?>: <?php echo htmlspecialchars($q['content']); ?></div>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="A"> 
                                    A. <?php echo htmlspecialchars($q['option_a']); ?>
                                </label>
                                <label>
                                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="B"> 
                                    B. <?php echo htmlspecialchars($q['option_b']); ?>
                                </label>
                                <label>
                                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="C"> 
                                    C. <?php echo htmlspecialchars($q['option_c']); ?>
                                </label>
                                <label>
                                    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="D"> 
                                    D. <?php echo htmlspecialchars($q['option_d']); ?>
                                </label>
                            </div>
                        </div>
                    <?php 
                        endwhile; 
                    else: 
                        echo "<p>Đề này chưa có câu hỏi nào.</p>";
                    endif; 
                    ?>

                    <?php if ($questions->num_rows > 0): ?>
                        <button type="submit" class="btn-primary" style="width: 100%; padding: 15px; font-size: 18px; margin-top: 20px;">
                            Nộp bài & Xem điểm
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</body>
</html>