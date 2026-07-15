<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$search = get_value('search');
$position = get_value('position');

$where = [];
if ($search !== '') {
    $s = esc($conn, $search);
    $where[] = "(full_name LIKE '%$s%' OR ic_number LIKE '%$s%' OR phone LIKE '%$s%' OR email LIKE '%$s%')";
}
if ($position !== '') {
    $where[] = "position LIKE '%" . esc($conn, $position) . "%'";
}

$sql = "SELECT * FROM teachers";
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY teacher_id DESC";
$query = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Teacher Management</h2>
        <div class="d-flex gap-2">
            <a href="add_teacher.php" class="btn btn-primary">+ Add Teacher</a>
            <a href="print_teacher.php" class="btn btn-success">Print List</a>
        </div>
    </div>

    <?php if(isset($_SESSION['success'])){ ?>
        <div class="alert alert-success"><?= e($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php } ?>
    <?php if(isset($_SESSION['error'])){ ?>
        <div class="alert alert-danger"><?= e($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php } ?>

    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search Name / IC / Phone / Email</label>
                <input type="text" name="search" class="form-control" placeholder="Search teacher" value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Position</label>
                <input type="text" name="position" class="form-control" placeholder="e.g. English Teacher" value="<?= e($position) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="teachers.php" class="btn btn-secondary">Reset</a>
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
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Hire Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $bil = 1; while($row=mysqli_fetch_assoc($query)){ ?>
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
                        <td><?= e($row['phone']); ?></td>
                        <td><?= e($row['email']); ?></td>
                        <td><?= e($row['position']); ?></td>
                        <td><?= e($row['hire_date']); ?></td>
                        <td class="text-nowrap">
                            <a href="view_teachers.php?id=<?= e($row['teacher_id']); ?>" class="btn btn-info btn-sm">View</a>
                            <a href="edit_teacher.php?id=<?= e($row['teacher_id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_teacher.php?id=<?= e($row['teacher_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete Teacher?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(mysqli_num_rows($query) == 0){ ?>
                    <tr><td colspan="9" class="text-center text-muted">No teacher records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
