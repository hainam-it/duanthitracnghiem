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
            <a href="#">
                <i class="fa-solid fa-users"></i>
                <span class="text">Học sinh & GV</span>
            </a>
        </li>

        <li class="<?php echo ($page == 'settings') ? 'active' : ''; ?>">
            <a href="#">
                <i class="fa-solid fa-gear"></i>
                <span class="text">Cấu hình</span>
            </a>
        </li>
    </ul>
</div>