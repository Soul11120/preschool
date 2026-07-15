<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$search = get_value('search');
$class_id = get_value('class_id');
$gender = get_value('gender');

$where = [];
if ($search !== '') {
    $s = esc($conn, $search);
    $where[] = "(students.full_name LIKE '%$s%' OR students.ic_number LIKE '%$s%' OR parents.full_name LIKE '%$s%')";
}
if ($class_id !== '') {
    $where[] = "students.class_id = '" . (int)$class_id . "'";
}
if ($gender !== '') {
    $where[] = "students.gender = '" . esc($conn, $gender) . "'";
}

$query_str = "
SELECT students.*, classes.class_name, parents.full_name AS parent_name
FROM students
LEFT JOIN classes ON students.class_id = classes.class_id
LEFT JOIN parents ON students.parent_id = parents.parent_id
";
if (!empty($where)) {
    $query_str .= " WHERE " . implode(' AND ', $where);
}
$query_str .= " ORDER BY students.student_id DESC";
$query = mysqli_query($conn, $query_str);
$classes = mysqli_query($conn, "SELECT class_id, class_name FROM classes ORDER BY class_name");
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Student Management</h2>
        <div class="d-flex gap-2">
            <a href="add_student.php" class="btn btn-primary">+ Add Student</a>
            <a href="print_student.php" class="btn btn-success">Print List</a>
        </div>
    </div>

    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search Name / IC / Parent</label>
                <input type="text" name="search" class="form-control" placeholder="Search student, IC or parent" value="<?= e($search) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-control">
                    <option value="">All Classes</option>
                    <?php while($c = mysqli_fetch_assoc($classes)) { ?>
                        <option value="<?= e($c['class_id']) ?>" <?= selected($class_id, $c['class_id']) ?>><?= e($c['class_name']) ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control">
                    <option value="">All</option>
                    <option value="Male" <?= selected($gender, 'Male') ?>>Male</option>
                    <option value="Female" <?= selected($gender, 'Female') ?>>Female</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="students.php" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Bil.</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>IC Number</th>
                    <th>Gender</th>
                    <th>Birth Date</th>
                    <th>Class</th>
                    <th>Parent</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $bil=1; while($row=mysqli_fetch_assoc($query)){ ?>
                    <tr>
                        <td><?= $bil++; ?></td>
                        <td>
                            <?php if(!empty($row['photo'])){ ?>
                                <img src="../uploads/<?= e($row['photo']); ?>" width="60" height="60" class="rounded object-fit-cover">
                            <?php } else { ?>
                                <span class="text-muted">No photo</span>
                            <?php } ?>
                        </td>
                        <td><?= e($row['full_name']); ?></td>
                        <td><?= e($row['ic_number']); ?></td>
                        <td><?= e($row['gender']); ?></td>
                        <td><?= e($row['birth_date']); ?></td>
                        <td><?= e($row['class_name'] ?? 'Not Assigned'); ?></td>
                        <td><?= e($row['parent_name'] ?? 'Not Assigned'); ?></td>
                        <td class="text-nowrap">
                            <a href="view_students.php?id=<?= e($row['student_id']); ?>" class="btn btn-info btn-sm">View</a>
                            <a href="edit_student.php?id=<?= e($row['student_id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_student.php?id=<?= e($row['student_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete Student?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(mysqli_num_rows($query) == 0){ ?>
                    <tr><td colspan="9" class="text-center text-muted">No student records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
