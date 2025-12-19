<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: exams.php");
    exit();
}

$exam_id = $_GET['id'];

// 1. XỬ LÝ THÊM CÂU HỎI MỚI
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_question'])) {
    $content = $_POST['content'];
    $opt_a = $_POST['option_a'];
    $opt_b = $_POST['option_b'];
    $opt_c = $_POST['option_c'];
    $opt_d = $_POST['option_d'];
    $correct = $_POST['correct_option'];

    $stmt = $conn->prepare("INSERT INTO questions (exam_id, content, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $exam_id, $content, $opt_a, $opt_b, $opt_c, $opt_d, $correct);
    $stmt->execute();
    
    // Refresh để tránh gửi lại form
    header("Location: exam_detail.php?id=" . $exam_id);
    exit();
}

// 2. XỬ LÝ XÓA CÂU HỎI
if (isset($_GET['delete_q'])) {
    $q_id = $_GET['delete_q'];
    $conn->query("DELETE FROM questions WHERE id = $q_id");
    header("Location: exam_detail.php?id=" . $exam_id);
    exit();
}

// Lấy thông tin đề thi
$exam = $conn->query("SELECT * FROM exams WHERE id = $exam_id")->fetch_assoc();

// Lấy danh sách câu hỏi
$questions = $conn->query("SELECT * FROM questions WHERE exam_id = $exam_id");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Soạn đề thi: <?php echo htmlspecialchars($exam['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php $page = 'exams'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2><?php echo htmlspecialchars($exam['title']); ?></h2>
                    <p style="color: #666;">Mã đề: #<?php echo $exam_id; ?> | Số câu: <?php echo $questions->num_rows; ?></p>
                </div>
                <a href="exams.php" class="btn-create" style="background: #888;">Hoàn tất</a>
            </div>

            <div class="content-split">
                <div class="left-panel">
                    <div class="card" style="align-items: flex-start; width: 100%;">
                        <h3 style="margin-bottom: 15px;">Thêm câu hỏi mới</h3>
                        <form action="" method="POST" style="width: 100%;">
                            <div class="form-group">
                                <label>Nội dung câu hỏi:</label>
                                <textarea name="content" rows="3" required></textarea>
                            </div>
                            
                            <div class="grid-2-col">
                                <div class="form-group">
                                    <label>Đáp án A:</label>
                                    <input type="text" name="option_a" required>
                                </div>
                                <div class="form-group">
                                    <label>Đáp án B:</label>
                                    <input type="text" name="option_b" required>
                                </div>
                                <div class="form-group">
                                    <label>Đáp án C:</label>
                                    <input type="text" name="option_c" required>
                                </div>
                                <div class="form-group">
                                    <label>Đáp án D:</label>
                                    <input type="text" name="option_d" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Đáp án đúng:</label>
                                <select name="correct_option">
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>

                            <button type="submit" name="add_question" class="btn-primary" style="width: 100%;">
                                <i class="fa-solid fa-plus"></i> Thêm vào đề
                            </button>
                        </form>
                    </div>
                </div>

                <div class="right-panel">
                    <?php if ($questions->num_rows > 0): ?>
                        <?php $i = 1; while($q = $questions->fetch_assoc()): ?>
                            <div class="question-item">
                                <div class="q-header">
                                    <strong>Câu <?php echo $i++; ?>:</strong>
                                    <a href="exam_detail.php?id=<?php echo $exam_id; ?>&delete_q=<?php echo $q['id']; ?>" 
                                       onclick="return confirm('Xóa câu này?')" 
                                       class="btn-delete-mini"><i class="fa-solid fa-times"></i></a>
                                </div>
                                <p class="q-content"><?php echo htmlspecialchars($q['content']); ?></p>
                                <ul class="q-options">
                                    <li class="<?php echo ($q['correct_option'] == 'A') ? 'correct' : ''; ?>">A. <?php echo htmlspecialchars($q['option_a']); ?></li>
                                    <li class="<?php echo ($q['correct_option'] == 'B') ? 'correct' : ''; ?>">B. <?php echo htmlspecialchars($q['option_b']); ?></li>
                                    <li class="<?php echo ($q['correct_option'] == 'C') ? 'correct' : ''; ?>">C. <?php echo htmlspecialchars($q['option_c']); ?></li>
                                    <li class="<?php echo ($q['correct_option'] == 'D') ? 'correct' : ''; ?>">D. <?php echo htmlspecialchars($q['option_d']); ?></li>
                                </ul>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">Chưa có câu hỏi nào.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>