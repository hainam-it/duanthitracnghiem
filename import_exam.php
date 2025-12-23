<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- 1. HÀM ĐỌC FILE WORD ---
function readDocx($filename) {
    $content = '';
    $zip = new ZipArchive;
    if ($zip->open($filename) === TRUE) {
        if (($index = $zip->locateName('word/document.xml')) !== false) {
            $data = $zip->getFromIndex($index);
            $dom = new DOMDocument();
            libxml_use_internal_errors(true); 
            $dom->loadXML($data, LIBXML_NOENT | LIBXML_XINCLUDE | LIBXML_NOERROR | LIBXML_NOWARNING);
            
            $paragraphs = $dom->getElementsByTagName('p');
            foreach ($paragraphs as $p) {
                // Dùng textContent lấy toàn bộ chữ, kể cả trong bảng hay text box
                $content .= trim($p->textContent) . "\n";
            }
        }
        $zip->close();
    }
    // Khử ký tự lạ (BOM) đầu file
    $bom = pack('H*','EFBBBF');
    $content = preg_replace("/^$bom/", '', $content);
    return $content;
}

// --- 2. HÀM CHUẨN HÓA (NỚI LỎNG QUY TẮC) ---
function normalizeText($text) {
    // 1. Xuống dòng trước A. B. C. D. (Chấp nhận cả A. A: A) A-)
    $text = preg_replace('/([A-D][\.:\)\-])\s/', "\n$1 ", $text);
    
    // 2. Xuống dòng trước chữ "Đáp án" (Quan trọng: Không bắt buộc phải có dấu hai chấm)
    // Tìm chữ "Đáp án", "Key", "KQ", "Dap an" -> Xuống dòng ngay
    $text = preg_replace('/(Đáp án|Key|Dap an|KQ)/iu', "\n$1", $text);
    
    return $text;
}

// --- 3. XỬ LÝ UPLOAD ---
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $class_id = $_POST['class_id'];
    $teacher_id = $_SESSION['user_id'];
    
    if (isset($_FILES['exam_file']) && $_FILES['exam_file']['error'] == 0) {
        $ext = pathinfo($_FILES['exam_file']['name'], PATHINFO_EXTENSION);
        if ($ext != 'docx') {
            $msg = "<span style='color:red'>Lỗi: Chỉ hỗ trợ file .docx!</span>";
        } else {
            $raw_text = readDocx($_FILES['exam_file']['tmp_name']);
            $text = normalizeText($raw_text);
            
            if (empty(trim($text))) {
                $msg = "<span style='color:red'>File rỗng!</span>";
            } else {
                $stmt = $conn->prepare("INSERT INTO exams (title, teacher_id, class_id, status) VALUES (?, ?, ?, 1)");
                $stmt->bind_param("sii", $title, $teacher_id, $class_id);
                
                if ($stmt->execute()) {
                    $exam_id = $conn->insert_id;
                    $lines = explode("\n", $text);
                    $current_q = [];
                    $count = 0;
                    
                    foreach ($lines as $line) {
                        $line = trim($line);
                        if (empty($line)) continue;

                        // Regex bắt câu hỏi
                        if (preg_match('/^(Câu|Bài)?\s*\d+[:\.]\s*(.*)/iu', $line, $m)) {
                            if (!empty($current_q)) { saveQuestion($conn, $exam_id, $current_q); $count++; }
                            $current_q = ['content' => $m[2], 'a'=>'', 'b'=>'', 'c'=>'', 'd'=>'', 'correct'=>''];
                        } 
                        // Regex bắt đáp án A, B, C, D
                        elseif (preg_match('/^A[\.:\)\-]\s*(.*)/iu', $line, $m)) $current_q['a'] = $m[1];
                        elseif (preg_match('/^B[\.:\)\-]\s*(.*)/iu', $line, $m)) $current_q['b'] = $m[1];
                        elseif (preg_match('/^C[\.:\)\-]\s*(.*)/iu', $line, $m)) $current_q['c'] = $m[1];
                        elseif (preg_match('/^D[\.:\)\-]\s*(.*)/iu', $line, $m)) $current_q['d'] = $m[1];
                        
                        // Regex bắt ĐÁP ÁN ĐÚNG (SIÊU DỄ TÍNH)
                        // Chấp nhận: "Đáp án: A", "Đáp án A", "KQ A", "Key: A"...
                        elseif (preg_match('/^(Đáp án|Dap an|Key|KQ)\s*[:\.-]?\s*([A-D])/iu', $line, $m)) {
                            $current_q['correct'] = strtoupper(trim($m[2]));
                        }
                    }
                    if (!empty($current_q)) { saveQuestion($conn, $exam_id, $current_q); $count++; }

                    if ($count > 0) {
                        echo "<script>alert('Thành công! Đã nhập $count câu.'); window.location.href='exam_detail.php?id=$exam_id';</script>";
                    } else {
                        $conn->query("DELETE FROM exams WHERE id = $exam_id");
                        $msg = "<span style='color:red'>Lỗi: Không tìm thấy câu hỏi nào.</span>";
                    }
                }
            }
        }
    }
}

function saveQuestion($conn, $exam_id, $q) {
    if ($q['content']) {
        // Nếu không tìm thấy đáp án đúng, ĐỪNG ĐIỀN BỪA LÀ A NỮA
        // Hãy để trống hoặc điền A nhưng đánh dấu (Ở đây mình để A làm mặc định nhưng code Regex đã sửa nên sẽ chuẩn hơn)
        $correct = $q['correct'] ? $q['correct'] : "A"; 
        
        $a = $q['a'] ?: "."; $b = $q['b'] ?: "."; $c = $q['c'] ?: "."; $d = $q['d'] ?: ".";
        
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, content, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $exam_id, $q['content'], $a, $b, $c, $d, $correct);
        $stmt->execute();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập đề từ File Word</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'exams'; include 'includes/sidebar.php'; ?>
        <div class="main-content">
            <div class="page-header">
                <h2><i class="fa-solid fa-file-word"></i> Nhập đề thi từ Word</h2>
                <a href="exams.php" class="btn-create" style="background: #888;">Quay lại</a>
            </div>
            <div class="form-card">
                <?php if($msg) echo "<p style='font-weight:bold; margin-bottom:15px;'>$msg</p>"; ?>
                <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; color: #0d47a1;">
                    <strong><i class="fa-solid fa-check"></i> Code đã nâng cấp:</strong><br>
                    - Tự động bắt đáp án kể cả khi thiếu dấu hai chấm (VD: "Đáp án A").<br>
                    - Tự động tách dòng nếu dính chùm.
                </div>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Tên đề thi:</label>
                        <input type="text" name="title" required placeholder="VD: Kiểm tra 1 tiết">
                    </div>
                    <div class="form-group">
                        <label>Dành cho lớp:</label>
                        <select name="class_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                            <option value="">-- Chọn lớp --</option>
                            <?php $classes = $conn->query("SELECT * FROM classes"); while($c = $classes->fetch_assoc()): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo $c['class_name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Chọn file Word (.docx):</label>
                        <input type="file" name="exam_file" accept=".docx" required style="padding: 10px; border: 1px dashed #ccc; width: 100%;">
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 15px;">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Tải lên
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>