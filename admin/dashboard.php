<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';
?>
<?php

function table_count($conn, $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

$totalStudents = table_count($conn, 'students');
$totalTeachers = table_count($conn, 'teachers');
$totalParents = table_count($conn, 'parents');
$totalClasses = table_count($conn, 'classes');
$totalAttendance = table_count($conn, 'attendance');
$totalFees = table_count($conn, 'fees');
$totalActivities = table_count($conn, 'activities');
$pendingFeesResult = mysqli_query($conn,"SELECT COUNT(*) AS total FROM fees WHERE payment_status='Pending'");
$pendingFees = mysqli_fetch_assoc($pendingFeesResult)['total'] ?? 0;
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">Administrator Dashboard</h2>
        <div class="d-flex gap-2 flex-wrap">
            <a href="students.php" class="btn filter-btn filter-btn-students">Filter Students</a>
            <a href="attendance.php" class="btn filter-btn filter-btn-attendance">Filter Attendance</a>
            <a href="fees.php" class="btn filter-btn filter-btn-fees">Filter Fees</a>
        </div>
    </div>

    <div class="row">
        <?php
        $cards = [
            ['Students', $totalStudents, 'students.php', 'add_student.php', 'Manage Students', 'theme-students', 'fa-user-graduate'],
            ['Teachers', $totalTeachers, 'teachers.php', 'add_teacher.php', 'Manage Teachers', 'theme-teachers', 'fa-chalkboard-user'],
            ['Parents', $totalParents, 'parents.php', 'add_parent.php', 'Manage Parents', 'theme-parents', 'fa-people-roof'],
            ['Classes', $totalClasses, 'classes.php', 'add_class.php', 'Manage Classes', 'theme-classes', 'fa-school'],
            ['Attendance', $totalAttendance, 'attendance.php', 'add_attendance.php', 'Manage Attendance', 'theme-attendance', 'fa-calendar-check'],
            ['Fees', $totalFees, 'fees.php', 'add_fee.php', 'Manage Fees', 'theme-fees', 'fa-money-bill-wave'],
            ['Activities', $totalActivities, 'activities.php', 'add_activity.php', 'Manage Activities', 'theme-activities', 'fa-puzzle-piece'],
            ['Pending Fees', $pendingFees, 'fees.php?status=Pending', 'add_fee.php', 'View Pending', 'theme-fees', 'fa-clock'],
        ];
        foreach($cards as $card){
        ?>
            <div class="col-md-6 col-xl-3 mb-3">
                <div class="card shadow dashboard-card color-card h-100 <?= e($card[5]) ?> <?= ($card[0] === 'Pending Fees' && (int)$card[1] > 0) ? 'pending-fee-alert' : '' ?>">
                    <div class="card-body text-center">
                        <div class="dashboard-card-icon">
                            <i class="fa-solid <?= e($card[6]) ?>"></i>
                        </div>
                        <h5><?= e($card[0]) ?></h5>
                        <h2 class="<?= ($card[0] === 'Pending Fees' && (int)$card[1] > 0) ? 'pending-fee-number-alert' : '' ?>"><?= e($card[1]) ?></h2>
                        <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                            <a href="<?= e($card[2]) ?>" class="btn dashboard-action-btn"><?= e($card[4]) ?></a>
                            <a href="<?= e($card[3]) ?>" class="btn dashboard-action-btn dashboard-action-btn-secondary">Add</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
