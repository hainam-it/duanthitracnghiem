<div class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-cloud-moon"></i>
        <span class="logo-text">APP</span>
    </div>
    <ul class="menu">
        <li class="<?php echo ($page == 'home') ? 'active' : ''; ?>">
            <a href="index.php">
                <i class="fa-solid fa-house"></i>
                <span class="text">Màn hình chính</span>
            </a>
        </li>

        <li class="<?php echo ($page == 'exams') ? 'active' : ''; ?>">
            <a href="exams.php">
                <i class="fa-regular fa-file-lines"></i>
                <span class="text">Đề thi</span>
            </a>
        </li>

        <li class="<?php echo ($page == 'exercises') ? 'active' : ''; ?>">
            <a href="exercises.php">
                <i class="fa-regular fa-folder"></i>
                <span class="text">Bài tập</span>
            </a>
        </li>
        <li class="<?php echo ($page == 'classes') ? 'active' : ''; ?>">
            <a href="classes.php">
                <i class="fa-solid fa-layer-group"></i>
                <span class="text">Quản lý Lớp</span>
            </a>
        </li>
        <li class="<?php echo ($page == 'users') ? 'active' : ''; ?>">
            <a href="users.php"> <i class="fa-solid fa-users"></i>
                <span class="text">Học sinh & GV</span>
            </a>
        </li>

        <li class="<?php echo ($page == 'settings') ? 'active' : ''; ?>">
            <a href="settings.php"> <i class="fa-solid fa-gear"></i>
                <span class="text">Cấu hình</span>
            </a>
        </li>
    </ul>

    <script>
    // 1. Kiểm tra xem người dùng đã lưu chế độ tối chưa
    const currentTheme = localStorage.getItem('theme');
    const btn = document.getElementById('darkModeBtn');
    
    // Nếu đã lưu là 'dark' thì bật ngay khi load trang
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if(btn) btn.innerHTML = '<i class="fa-regular fa-sun"></i> <span>Chế độ sáng</span>';
    }

    // 2. Hàm chuyển đổi (Chạy khi bấm nút)
    function toggleDarkMode() {
        const body = document.body;
        const btn = document.getElementById('darkModeBtn');
        
        body.classList.toggle('dark-mode');

        // Kiểm tra xem vừa bật hay tắt để đổi chữ và icon
        if (body.classList.contains('dark-mode')) {
            // Đang tối -> Hiện nút chuyển sang sáng
            if(btn) btn.innerHTML = '<i class="fa-regular fa-sun"></i> <span>Chế độ sáng</span>';
            localStorage.setItem('theme', 'dark'); // Lưu lại
        } else {
            // Đang sáng -> Hiện nút chuyển sang tối
            if(btn) btn.innerHTML = '<i class="fa-regular fa-moon"></i> <span>Chế độ tối</span>';
            localStorage.setItem('theme', 'light'); // Lưu lại
        }
    }
</script>
</div>