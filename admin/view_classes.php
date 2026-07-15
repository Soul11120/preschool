<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$id = (int)($_GET['id'] ?? 0);
$query = mysqli_query($conn,"
SELECT classes.*, teachers.full_name AS teacher_full_name, teachers.phone AS teacher_phone, COUNT(students.student_id) AS student_count
FROM classes
LEFT JOIN teachers ON classes.teacher_id = teachers.teacher_id
LEFT JOIN students ON classes.class_id = students.class_id
WHERE classes.class_id='$id'
GROUP BY classes.class_id");
$row = mysqli_fetch_assoc($query);
$students = mysqli_query($conn,"SELECT full_name, ic_number FROM students WHERE class_id='$id' ORDER BY full_name");
?>

<div class="container mt-4 printable-area">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">View Class</h2>
        <div class="d-flex gap-2 no-print"><button type="button" class="btn btn-info print-btn no-print" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button><a href="edit_class.php?id=<?= e($id) ?>" class="btn btn-warning">Edit</a><a href="classes.php" class="btn btn-secondary">Back</a></div>
    </div>
    <?php if($row){ ?>
    <div class="card p-4 mb-3">
        <table class="table table-bordered">
            <tr><th>Class Name</th><td><?= e($row['class_name']) ?></td></tr>
            <tr><th>Age Group</th><td><?= e($row['age_group']) ?> Years Old</td></tr>
            <tr><th>Teacher</th><td><?= e($row['teacher_full_name'] ?: $row['teacher_name'] ?: 'No Teacher Assigned') ?> <?= !empty($row['teacher_phone']) ? '('.e($row['teacher_phone']).')' : '' ?></td></tr>
            <tr><th>Capacity</th><td><?= e($row['capacity']) ?></td></tr>
            <tr><th>Total Students</th><td><?= e($row['student_count']) ?></td></tr>
        </table>
    </div>
    <div class="card p-4">
        <h5>Students in this Class</h5>
        <table class="table table-bordered">
            <thead><tr><th>Bil.</th><th>Name</th><th>IC Number</th></tr></thead>
            <tbody>
                <?php $i=1; while($s=mysqli_fetch_assoc($students)){ ?>
                    <tr><td><?= $i++ ?></td><td><?= e($s['full_name']) ?></td><td><?= e($s['ic_number']) ?></td></tr>
                <?php } ?>
                <?php if(mysqli_num_rows($students) == 0){ ?><tr><td colspan="3" class="text-center text-muted">No students assigned.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>
    <?php } else { ?>
        <div class="alert alert-warning">Class record not found.</div>
    <?php } ?>
</div>

<?php include '../includes/footer.php'; ?>
