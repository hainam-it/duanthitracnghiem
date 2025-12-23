<?php
session_start();
include 'includes/db.php';

// 1. KIỂM TRA ĐĂNG NHẬP & ID ĐỀ THI
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Không tìm thấy ID đề thi!'); window.location.href='exams.php';</script>";
    exit();
}

$exam_id = intval($_GET['id']);

// 2. LẤY THÔNG TIN ĐỀ THI
$stmt = $conn->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam = $stmt->get_result()->fetch_assoc();

if (!$exam) {
    die("<h3>Lỗi: Đề thi này không tồn tại hoặc đã bị xóa! (ID: $exam_id)</h3><a href='exams.php'>Quay lại</a>");
}

// 3. XỬ LÝ THÊM CÂU HỎI MỚI (THỦ CÔNG)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_question'])) {
    $content = $_POST['content'];
    $opt_a = $_POST['option_a'];
    $opt_b = $_POST['option_b'];
    $opt_c = $_POST['option_c'];
    $opt_d = $_POST['option_d'];
    $correct = $_POST['correct_option'];

    if (!empty($content) && !empty($opt_a)) {
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, content, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $exam_id, $content, $opt_a, $opt_b, $opt_c, $opt_d, $correct);
        
        if ($stmt->execute()) {
            header("Location: exam_detail.php?id=" . $exam_id);
            exit();
        } else {
            $error = "Lỗi thêm câu hỏi: " . $conn->error;
        }
    }
}

// 4. XỬ LÝ XÓA CÂU HỎI
if (isset($_GET['delete_q'])) {
    $q_id = intval($_GET['delete_q']);
    $conn->query("DELETE FROM questions WHERE id = $q_id AND exam_id = $exam_id");
    header("Location: exam_detail.php?id=" . $exam_id);
    exit();
}

// 5. LẤY DANH SÁCH CÂU HỎI
$questions = $conn->query("SELECT * FROM questions WHERE exam_id = $exam_id ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Soạn đề: <?php echo htmlspecialchars($exam['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    
    <style>
        .content-split { display: flex; gap: 20px; margin-top: 20px; align-items: flex-start; }
        .left-panel { flex: 1; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: sticky; top: 20px; }
        .right-panel { flex: 1.5; }
        .question-item { background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 15px; border-left: 5px solid #1a2c5b; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .q-header { display: flex; justify-content: space-between; margin-bottom: 10px; color: #1a2c5b; }
        .q-content { font-weight: 500; font-size: 16px; margin-bottom: 10px; color: #333; white-space: pre-wrap; }
        .q-options { list-style: none; padding: 0; }
        .q-options li { padding: 8px 12px; border: 1px solid #eee; margin-bottom: 5px; border-radius: 6px; font-size: 14px; background: #fafafa; }
        
        /* Tô màu xanh cho đáp án đúng */
        .q-options li.correct { background: #e8f5e9; color: #2e7d32; border-color: #c8e6c9; font-weight: bold; }
        
        .btn-delete-mini { color: #999; cursor: pointer; transition: 0.2s; }
        .btn-delete-mini:hover { color: #e74c3c; transform: scale(1.2); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px; color: #555; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; outline: none; transition: 0.3s; }
        .form-group input:focus, .form-group textarea:focus { border-color: #1a2c5b; box-shadow: 0 0 5px rgba(26, 44, 91, 0.2); }
        .grid-2-col { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <?php $page = 'exams'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2><?php echo htmlspecialchars($exam['title']); ?></h2>
                    <p style="color: #666;">
                        <span class="badge" style="background:#e3f2fd; color:#1565c0;">ID: #<?php echo $exam_id; ?></span> 
                        &bull; Tổng số câu: <strong><?php echo $questions->num_rows; ?></strong>
                    </p>
                </div>
                <div>
                    <a href="import_exam.php" class="btn-create" style="background: #27ae60; margin-right: 10px;">
                        <i class="fa-solid fa-file-word"></i> Nhập từ Word
                    </a>
                    <a href="exams.php" class="btn-create" style="background: #888;">
                        <i class="fa-solid fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>

            <div class="content-split">
                <div class="left-panel">
                    <h3 style="color: #1a2c5b; margin-bottom: 20px; border-bottom: 2px solid #f0f2f5; padding-bottom: 10px;">
                        <i class="fa-solid fa-pen-to-square"></i> Soạn câu hỏi
                    </h3>
                    
                    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

                    <form action="" method="POST">
                        <div class="form-group">
                            <label>Nội dung câu hỏi:</label>
                            <textarea name="content" rows="4" placeholder="Nhập câu hỏi tại đây..." required></textarea>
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
                            <select name="correct_option" style="background: #fff3e0; border-color: #ffe0b2; font-weight: bold; color: #e65100;">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                        <button type="submit" name="add_question" class="btn-primary" style="width: 100%; padding: 12px;">
                            <i class="fa-solid fa-plus-circle"></i> Thêm vào đề thi
                        </button>
                    </form>
                </div>

                <div class="right-panel">
                    <?php if ($questions->num_rows > 0): ?>
                        <?php $i = 1; while($q = $questions->fetch_assoc()): ?>
                            <div class="question-item">
                                <div class="q-header">
                                    <strong><i class="fa-regular fa-circle-question"></i> Câu <?php echo $i++; ?></strong>
                                    <a href="exam_detail.php?id=<?php echo $exam_id; ?>&delete_q=<?php echo $q['id']; ?>" 
                                       onclick="return confirm('Bạn chắc chắn muốn xóa câu này?')" 
                                       class="btn-delete-mini" title="Xóa câu này">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </div>
                                <div class="q-content"><?php echo htmlspecialchars($q['content']); ?></div>
                                <ul class="q-options">
                                    <li class="<?php echo (trim($q['correct_option']) == 'A') ? 'correct' : ''; ?>">
                                        <b>A.</b> <?php echo htmlspecialchars($q['option_a']); ?>
                                    </li>
                                    <li class="<?php echo (trim($q['correct_option']) == 'B') ? 'correct' : ''; ?>">
                                        <b>B.</b> <?php echo htmlspecialchars($q['option_b']); ?>
                                    </li>
                                    <li class="<?php echo (trim($q['correct_option']) == 'C') ? 'correct' : ''; ?>">
                                        <b>C.</b> <?php echo htmlspecialchars($q['option_c']); ?>
                                    </li>
                                    <li class="<?php echo (trim($q['correct_option']) == 'D') ? 'correct' : ''; ?>">
                                        <b>D.</b> <?php echo htmlspecialchars($q['option_d']); ?>
                                    </li>
                                </ul>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 50px; background: white; border-radius: 10px; color: #888;">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="80" style="opacity: 0.5; margin-bottom: 10px;">
                            <p>Đề thi này chưa có câu hỏi nào.</p>
                            <p style="font-size: 13px;">Hãy nhập câu hỏi bên trái hoặc dùng chức năng Nhập từ Word.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>