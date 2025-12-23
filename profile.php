<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'general';

// --- XỬ LÝ LƯU THÔNG TIN (TAB CHUNG) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $fullname = $_POST['fullname']; 
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : NULL;
    $gender = $_POST['gender']; 

    // Upload Avatar
    if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] == 0) {
        $target_dir = "images/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $filename = time() . "_" . basename($_FILES["avatar_file"]["name"]);
        if (move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $target_dir . $filename)) {
            $conn->query("UPDATE users SET avatar = '$filename' WHERE id = $user_id");
            $_SESSION['avatar'] = $filename; 
        }
    }

    $stmt = $conn->prepare("UPDATE users SET fullname=?, email=?, phone=?, dob=?, gender=? WHERE id=?");
    $stmt->bind_param("sssssi", $fullname, $email, $phone, $dob, $gender, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['fullname'] = $fullname;
        echo "<script>alert('Cập nhật thông tin thành công!'); window.location.href='profile.php?tab=general';</script>";
    } else {
        $msg = "<p style='color:red;'>Lỗi: " . $stmt->error . "</p>";
    }
}

// --- XỬ LÝ ĐỔI MẬT KHẨU (TAB PASSWORD) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($current_pass == $res['password']) {
        $stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_update->bind_param("si", $new_pass, $user_id);
        
        if ($stmt_update->execute()) {
            echo "<script>alert('Đổi mật khẩu thành công!'); window.location.href='profile.php?tab=password';</script>";
        }
    } else {
        $msg = "<p style='color:red;'>Mật khẩu hiện tại không đúng!</p>";
    }
}

// Lấy thông tin user
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
$display_name = $user['fullname'] ?? $user['username']; 
$avatarName = urlencode($display_name);
$current_avatar = isset($_SESSION['avatar']) ? $_SESSION['avatar'] : $user['avatar'];
$avatarSrc = !empty($current_avatar) ? "images/" . $current_avatar : "https://ui-avatars.com/api/?name=$avatarName&background=random&size=128";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cài đặt tài khoản</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'profile'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <a href="index.php" style="color: #6b7280; font-size: 14px; display: flex; align-items: center; gap: 5px; margin-bottom: 5px; font-weight: 500;">
                        <i class="fa-solid fa-chevron-left"></i> Quay lại
                    </a>
                    <h2>Cài đặt tài khoản</h2>
                </div>
                <div style="display: flex; gap: 10px;">
                     <button class="btn-header btn-blue-dark"><i class="fa-regular fa-gem"></i> Mua Point</button>
                     <button class="btn-header btn-purple"><i class="fa-solid fa-crown"></i> Nâng VIP</button>
                </div>
            </div>

            <div class="settings-layout">
                <div class="settings-sidebar">
                    <ul class="settings-nav">
                        <li><a href="profile.php?tab=general" class="nav-item <?php echo ($tab == 'general') ? 'active' : ''; ?>"><i class="fa-regular fa-user"></i> Chung</a></li>
                        <li><a href="profile.php?tab=password" class="nav-item <?php echo ($tab == 'password') ? 'active' : ''; ?>"><i class="fa-solid fa-lock"></i> Đổi mật khẩu</a></li>
                        <li><a href="#" class="nav-item"><i class="fa-solid fa-receipt"></i> Lịch sử giao dịch</a></li>
                        <li style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f3f4f6;">
                            <a href="#" class="nav-item" style="color: #dc2430; font-weight: bold;"><i class="fa-solid fa-gem"></i> Azota VIP</a>
                        </li>
                    </ul>
                </div>

                <div class="settings-content">
                    <?php echo $msg; ?>

                    <?php if ($tab == 'general'): ?>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="update_profile" value="1">
                            <div class="avatar-section">
                                <img src="<?php echo $avatarSrc; ?>" id="preview">
                                <div>
                                    <input type="file" name="avatar_file" id="fileInput" accept="image/*" style="display: none;" onchange="previewImage(this)">
                                    <button type="button" class="btn-upload-small" onclick="document.getElementById('fileInput').click()">
                                        <i class="fa-solid fa-arrow-up-from-bracket"></i> Tải lên
                                    </button>
                                    <p style="font-size: 12px; color: #9ca3af; margin-top: 5px;">Tải lên file ảnh và kích thước tối đa 5MB</p>
                                </div>
                            </div>

                            <div class="grid-2-col input-group">
                                <div>
                                    <label class="input-label">Họ và tên</label>
                                    <input type="text" name="fullname" class="input-box" value="<?php echo htmlspecialchars($user['fullname'] ?? ''); ?>" required>
                                </div>
                                <div>
                                    <label class="input-label">Username</label>
                                    <input type="text" class="input-box input-disabled" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                                </div>
                            </div>

                            <div class="grid-2-col input-group">
                                <div>
                                    <label class="input-label">Ngày sinh</label>
                                    <input type="date" name="dob" class="input-box" value="<?php echo $user['dob'] ?? ''; ?>">
                                </div>
                                <div>
                                    <label class="input-label">Email</label>
                                    <input type="email" name="email" class="input-box" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" placeholder="Nhập email...">
                                </div>
                            </div>

                            <div class="grid-2-col input-group">
                                <div>
                                    <label class="input-label">Số điện thoại</label>
                                    <input type="text" name="phone" class="input-box" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Nhập số điện thoại...">
                                </div>
                                <div>
                                    <label class="input-label">Giới tính</label>
                                    <div class="gender-group">
                                        <label class="gender-option"><input type="radio" name="gender" value="nam" <?php echo (($user['gender'] ?? 'nam') == 'nam') ? 'checked' : ''; ?>> Nam</label>
                                        <label class="gender-option"><input type="radio" name="gender" value="nu" <?php echo (($user['gender'] ?? '') == 'nu') ? 'checked' : ''; ?>> Nữ</label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi</button>
                        </form>
                    
                    <?php elseif ($tab == 'password'): ?>
                        <h3 style="margin-bottom: 20px; color: #1a2c5b;">Đổi mật khẩu</h3>
                        <form action="" method="POST">
                            <input type="hidden" name="change_password" value="1">
                            
                            <div class="grid-2-col">
                                <div class="input-group">
                                    <label class="input-label">Mật khẩu hiện tại</label>
                                    <div class="password-wrapper">
                                        <input type="password" name="current_password" class="input-box" placeholder="Nhập mật khẩu..." required id="pass1">
                                        <i class="fa-regular fa-eye-slash toggle-password" onclick="togglePass('pass1', this)"></i>
                                    </div>
                                    <div style="margin-top: 5px; font-size: 13px; color: #666;">
                                        Bạn cần nhập mật khẩu hiện tại để có thể đổi mật khẩu mới
                                    </div>
                                </div>

                                <div class="input-group">
                                    <label class="input-label">Mật khẩu mới</label>
                                    <div class="password-wrapper">
                                        <input type="password" name="new_password" class="input-box" placeholder="Nhập mật khẩu mới..." required id="pass2">
                                        <i class="fa-regular fa-eye-slash toggle-password" onclick="togglePass('pass2', this)"></i>
                                    </div>
                                    <div style="margin-top: 20px; text-align: right;">
                                        <button type="submit" class="btn-update-pass">Cập nhật</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function togglePass(inputId, icon) {
            var input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>
</html>