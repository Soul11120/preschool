<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$class_id = get_value('class_id');
$search = get_value('search');
$date = get_value('date');
$status = get_value('status');

$where = [];
if($search !== ''){
    $s = esc($conn, $search);
    $where[] = "(students.full_name LIKE '%$s%' OR students.ic_number LIKE '%$s%')";
}
if($class_id !== ''){
    $where[] = "students.class_id = '" . (int)$class_id . "'";
}
if($date !== ''){
    $where[] = "attendance.attendance_date = '" . esc($conn, $date) . "'";
}
if($status !== ''){
    $where[] = "attendance.status = '" . esc($conn, $status) . "'";
}

$query_str = "
SELECT attendance.*, students.full_name, students.ic_number, classes.class_name
FROM attendance
LEFT JOIN students ON attendance.student_id = students.student_id
LEFT JOIN classes ON students.class_id = classes.class_id
";
if (!empty($where)) {
    $query_str .= " WHERE " . implode(' AND ', $where);
}
$query_str .= " ORDER BY attendance.attendance_date DESC, attendance.attendance_id DESC";
$query = mysqli_query($conn, $query_str);
$classes = mysqli_query($conn,"SELECT class_id, class_name FROM classes ORDER BY class_name");
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Attendance Management</h2>
        <div class="d-flex gap-2">
            <a href="add_attendance.php" class="btn btn-primary">+ Add Attendance</a>
            <a href="print_attendance.php" class="btn btn-success">Print List</a>
        </div>
    </div>

    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Student Name / IC</label>
                <input type="text" name="search" class="form-control" placeholder="Search student" value="<?= e($search) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= e($date) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-control">
                    <option value="">All Classes</option>
                    <?php while($c = mysqli_fetch_assoc($classes)){ ?>
                        <option value="<?= e($c['class_id']) ?>" <?= selected($class_id, $c['class_id']) ?>><?= e($c['class_name']) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">All</option>
                    <option value="Present" <?= selected($status, 'Present') ?>>Present</option>
                    <option value="Absent" <?= selected($status, 'Absent') ?>>Absent</option>
                    <option value="Late" <?= selected($status, 'Late') ?>>Late</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="attendance.php" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Bil.</th>
                    <th>Student</th>
                    <th>IC Number</th>
                    <th>Class</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $bil=1; while($row=mysqli_fetch_assoc($query)){ ?>
                    <tr>
                        <td><?= $bil++ ?></td>
                        <td><?= e($row['full_name']) ?></td>
                        <td><?= e($row['ic_number']) ?></td>
                        <td><?= e($row['class_name'] ?? 'Not Assigned') ?></td>
                        <td><?= e($row['attendance_date']) ?></td>
                        <td><?= e($row['status']) ?></td>
                        <td><?= e($row['remarks']) ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-info btn-sm" href="view_attendance.php?id=<?= e($row['attendance_id']) ?>">View</a>
                            <a class="btn btn-warning btn-sm" href="edit_attendance.php?id=<?= e($row['attendance_id']) ?>">Edit</a>
                            <a class="btn btn-danger btn-sm" href="delete_attendance.php?id=<?= e($row['attendance_id']) ?>" onclick="return confirm('Delete attendance record?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(mysqli_num_rows($query) == 0){ ?>
                    <tr><td colspan="8" class="text-center text-muted">No attendance records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
