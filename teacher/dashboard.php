<?php
include '../includes/session.php';
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
?>
<?php

$totalStudents = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));
$totalClasses = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM classes"));
$totalAttendance = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM attendance"));
$totalActivities = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM activities"));
?>

<div class="container mt-4 printable-area">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="mb-0">Teacher Dashboard</h2>
            <p class="mb-0 text-muted">Welcome back, <strong><?= $_SESSION['name']; ?></strong></p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 h-100 dashboard-card color-card theme-students" style="cursor:pointer;" onclick="window.location='../admin/students.php'">
                <div class="card-body text-center">
                    <div class="dashboard-card-icon"><i class="fa-solid fa-user-graduate"></i></div>
                    <h5>Students</h5>
                    <h3><?= $totalStudents; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 h-100 dashboard-card color-card theme-classes" style="cursor:pointer;" onclick="window.location='../admin/classes.php'">
                <div class="card-body text-center">
                    <div class="dashboard-card-icon"><i class="fa-solid fa-school"></i></div>
                    <h5>Classes</h5>
                    <h3><?= $totalClasses; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 h-100 dashboard-card color-card theme-attendance" style="cursor:pointer;" onclick="window.location='../admin/attendance.php'">
                <div class="card-body text-center">
                    <div class="dashboard-card-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <h5>Attendance</h5>
                    <h3><?= $totalAttendance; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 h-100 dashboard-card color-card theme-activities" style="cursor:pointer;" onclick="window.location='../admin/activities.php'">
                <div class="card-body text-center">
                    <div class="dashboard-card-icon"><i class="fa-solid fa-palette"></i></div>
                    <h5>Activities</h5>
                    <h3><?= $totalActivities; ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
