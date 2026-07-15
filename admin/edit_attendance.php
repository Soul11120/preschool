<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$id = (int)($_GET['id'] ?? 0);
$result = mysqli_query($conn,"SELECT * FROM attendance WHERE attendance_id='$id'");
$row = mysqli_fetch_assoc($result);
if(!$row){ header("Location: attendance.php"); exit(); }

if(isset($_POST['update']))
{
    $student_id = (int)post_value('student_id');
    $attendance_date = esc($conn, post_value('attendance_date'));
    $status = esc($conn, post_value('status'));
    $remarks = esc($conn, post_value('remarks'));

    mysqli_query($conn,"
        UPDATE attendance SET student_id='$student_id', attendance_date='$attendance_date', status='$status', remarks='$remarks'
        WHERE attendance_id='$id'
    ");

    header("Location: attendance.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Edit Attendance</h2>
        <div class="d-flex gap-2">
            <a href="view_attendance.php?id=<?= e($id) ?>" class="btn btn-info">View</a>
            <a href="attendance.php" class="btn btn-secondary">Back to Attendance</a>
        </div>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Student</label>
                <select name="student_id" class="form-control" required>
                    <option value="">Select Student</option>
                    <?php $students=mysqli_query($conn,"SELECT students.student_id, students.full_name, classes.class_name FROM students LEFT JOIN classes ON students.class_id = classes.class_id ORDER BY students.full_name"); while($s=mysqli_fetch_assoc($students)){ ?>
                        <option value="<?= e($s['student_id']); ?>" <?= selected($row['student_id'], $s['student_id']) ?>><?= e($s['full_name']); ?><?= !empty($s['class_name']) ? ' - '.e($s['class_name']) : '' ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Date</label><input type="date" name="attendance_date" class="form-control" value="<?= e($row['attendance_date']); ?>" required></div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="Present" <?= selected($row['status'], 'Present') ?>>Present</option>
                    <option value="Absent" <?= selected($row['status'], 'Absent') ?>>Absent</option>
                    <option value="Late" <?= selected($row['status'], 'Late') ?>>Late</option>
                </select>
            </div>
            <div class="col-md-12 mb-3"><label class="form-label">Remarks</label><textarea name="remarks" class="form-control" rows="3"><?= e($row['remarks']); ?></textarea></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update" class="btn btn-success">Update Attendance</button>
            <a href="attendance.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
