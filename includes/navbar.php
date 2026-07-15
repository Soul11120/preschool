<div class="dashboard-video-bg-wrap" aria-hidden="true">
    <video class="dashboard-video-bg" autoplay muted loop playsinline>
        <source src="../assets/videos/dashboard_bg.mp4" type="video/mp4">
    </video>
    <div class="dashboard-video-overlay"></div>
</div>

<?php $current_page = basename($_SERVER['PHP_SELF'] ?? ''); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm custom-navbar">
    <div class="container-fluid align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3 navbar-left-block">
            <?php if(isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','teacher'])){ ?>
                <button class="btn nav-toggle-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainShortcutsCanvas" aria-controls="mainShortcutsCanvas" title="Open Navigation" aria-label="Open Navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
            <?php } ?>

            <a class="navbar-brand mb-0 fw-semibold" href="#">
                Preschool System
            </a>
        </div>

        <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
        aria-controls="navbarNav"
        aria-expanded="false"
        aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="d-flex align-items-center gap-2 flex-wrap navbar-actions">
                <span class="nav-link text-muted mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>

                <?php if($_SESSION['role']=="admin"){ ?>
                    <a class="btn btn-outline-primary btn-icon" href="../admin/dashboard.php" title="Dashboard" aria-label="Dashboard">
                        <i class="fa-solid fa-house-chimney"></i>
                    </a>
                <?php } ?>

                <?php if($_SESSION['role']=="teacher"){ ?>
                    <a class="btn btn-outline-primary btn-icon" href="../teacher/dashboard.php" title="Dashboard" aria-label="Dashboard">
                        <i class="fa-solid fa-house-chimney"></i>
                    </a>
                <?php } ?>

                <?php if($_SESSION['role']=="parent"){ ?>
                    <a class="btn btn-outline-primary btn-icon" href="../parent/dashboard.php" title="Dashboard" aria-label="Dashboard">
                        <i class="fa-solid fa-house-chimney"></i>
                    </a>
                <?php } ?>

                <a class="btn btn-outline-danger btn-icon" href="../logout.php" title="Logout" aria-label="Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<?php if(isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','teacher'])){ ?>
<div class="offcanvas offcanvas-start admin-offcanvas" tabindex="-1" id="mainShortcutsCanvas" aria-labelledby="mainShortcutsCanvasLabel">
    <div class="offcanvas-header admin-offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-1" id="mainShortcutsCanvasLabel">
                <i class="fa-solid fa-bars-staggered me-2"></i>Navigation
            </h5>
            <div class="sidebar-subtitle">Quick access menu</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
        <div class="sidebar-profile-card">
            <img src="../assets/logo_riang_ria.png" alt="Riang Ria Logo" class="sidebar-logo">
            <div class="sidebar-profile-text">
                <div class="sidebar-app-name">Riang Ria Preschool</div>
                <div class="sidebar-role-badge"><?= $_SESSION['role'] === 'admin' ? 'Administrator' : 'Teacher'; ?></div>
            </div>
        </div>

        <?php if($_SESSION['role'] === 'admin'){ ?>
            <div class="admin-nav-section-title">Admin Shortcuts</div>
            <div class="admin-shortcut-list">
                <a href="../admin/dashboard.php" class="admin-shortcut-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-dashboard"><i class="fa-solid fa-house-chimney"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Dashboard</span><small>Overview and quick access</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/students.php" class="admin-shortcut-link <?= $current_page === 'students.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-students"><i class="fa-solid fa-user-graduate"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Students</span><small>Manage and filter student records</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/teachers.php" class="admin-shortcut-link <?= $current_page === 'teachers.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-teachers"><i class="fa-solid fa-chalkboard-user"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Teachers</span><small>View and filter teacher accounts</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/parents.php" class="admin-shortcut-link <?= $current_page === 'parents.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-parents"><i class="fa-solid fa-people-roof"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Parents</span><small>Manage parent information</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/classes.php" class="admin-shortcut-link <?= $current_page === 'classes.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-classes"><i class="fa-solid fa-school"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Classes</span><small>Class list and filtering tools</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/attendance.php" class="admin-shortcut-link <?= $current_page === 'attendance.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-attendance"><i class="fa-solid fa-calendar-check"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Attendance</span><small>Track attendance by class or name</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/activities.php" class="admin-shortcut-link <?= $current_page === 'activities.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-activities"><i class="fa-solid fa-puzzle-piece"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Activities</span><small>Manage school activities</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/fees.php" class="admin-shortcut-link <?= $current_page === 'fees.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-fees"><i class="fa-solid fa-money-bill-wave"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Fees</span><small>View monthly and student fees</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
            </div>
        <?php } ?>

        <?php if($_SESSION['role'] === 'teacher'){ ?>
            <div class="admin-nav-section-title">Teacher Functions</div>
            <div class="admin-shortcut-list">
                <a href="../teacher/dashboard.php" class="admin-shortcut-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-dashboard"><i class="fa-solid fa-house-chimney"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Dashboard</span><small>Teacher overview page</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/students.php" class="admin-shortcut-link <?= $current_page === 'students.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-students"><i class="fa-solid fa-user-graduate"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Student List</span><small>Open and review student records</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/classes.php" class="admin-shortcut-link <?= $current_page === 'classes.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-classes"><i class="fa-solid fa-school"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Class Management</span><small>View class information</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/attendance.php" class="admin-shortcut-link <?= $current_page === 'attendance.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-attendance"><i class="fa-solid fa-calendar-check"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Attendance</span><small>Check attendance records</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="../admin/activities.php" class="admin-shortcut-link <?= $current_page === 'activities.php' ? 'active' : '' ?>">
                    <span class="shortcut-icon icon-activities"><i class="fa-solid fa-palette"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Activities</span><small>Browse activity information</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
                <a href="#" onclick="window.print(); return false;" class="admin-shortcut-link no-print">
                    <span class="shortcut-icon icon-print"><i class="fa-solid fa-print"></i></span>
                    <span class="shortcut-content"><span class="shortcut-label">Print Page</span><small>Print the current teacher page</small></span>
                    <span class="shortcut-arrow"><i class="fa-solid fa-chevron-right"></i></span>
                </a>
            </div>
        <?php } ?>
    </div>
</div>
<?php } ?>
