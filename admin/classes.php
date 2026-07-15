<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$search = get_value('search');
$teacher_id = get_value('teacher_id');
$age_group = get_value('age_group');

$where = [];
if ($search !== '') {
    $s = esc($conn, $search);
    $where[] = "classes.class_name LIKE '%$s%'";
}
if ($teacher_id !== '') {
    $where[] = "classes.teacher_id = '" . (int)$teacher_id . "'";
}
if ($age_group !== '') {
    $where[] = "classes.age_group = '" . esc($conn, $age_group) . "'";
}

$sql = "
SELECT classes.*, teachers.full_name AS teacher_full_name,
       COUNT(students.student_id) AS student_count
FROM classes
LEFT JOIN teachers ON classes.teacher_id = teachers.teacher_id
LEFT JOIN students ON classes.class_id = students.class_id
";
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " GROUP BY classes.class_id ORDER BY classes.class_id DESC";
$result = mysqli_query($conn, $sql);
$teachers = mysqli_query($conn, "SELECT teacher_id, full_name FROM teachers ORDER BY full_name");
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Class Management</h2>
        <div class="d-flex gap-2">
            <a href="add_class.php" class="btn btn-primary">+ Add Class</a>
            <a href="print_classes.php" class="btn btn-success">Print List</a>
        </div>

    </div>

    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Class Name</label>
                <input type="text" name="search" class="form-control" placeholder="Search class" value="<?= e($search) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Teacher</label>
                <select name="teacher_id" class="form-control">
                    <option value="">All Teachers</option>
                    <?php while($t = mysqli_fetch_assoc($teachers)) { ?>
                        <option value="<?= e($t['teacher_id']) ?>" <?= selected($teacher_id, $t['teacher_id']) ?>><?= e($t['full_name']) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Age Group</label>
                <select name="age_group" class="form-control">
                    <option value="">All</option>
                    <option value="4" <?= selected($age_group, '4') ?>>4 Years Old</option>
                    <option value="5" <?= selected($age_group, '5') ?>>5 Years Old</option>
                    <option value="6" <?= selected($age_group, '6') ?>>6 Years Old</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="classes.php" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Bil.</th>
                    <th>Class Name</th>
                    <th>Age Group</th>
                    <th>Teacher</th>
                    <th>Capacity</th>
                    <th>Students</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $bil=1; while($row=mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td><?= $bil++; ?></td>
                        <td><?= e($row['class_name']); ?></td>
                        <td><?= e($row['age_group']); ?> Years Old</td>
                        <td><?= e($row['teacher_full_name'] ?: $row['teacher_name'] ?: 'No Teacher Assigned'); ?></td>
                        <td><?= e($row['capacity']); ?></td>
                        <td><?= e($row['student_count']); ?></td>
                        <td class="text-nowrap">
                            <a href="view_classes.php?id=<?= e($row['class_id']); ?>" class="btn btn-info btn-sm">View</a>
                            <a href="edit_class.php?id=<?= e($row['class_id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_class.php?id=<?= e($row['class_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this class?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(mysqli_num_rows($result) == 0){ ?>
                    <tr><td colspan="7" class="text-center text-muted">No class records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
