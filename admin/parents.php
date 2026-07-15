<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$search = get_value('search');
$occupation = get_value('occupation');

$where = [];
if ($search !== '') {
    $s = esc($conn, $search);
    $where[] = "(full_name LIKE '%$s%' OR phone LIKE '%$s%' OR email LIKE '%$s%' OR emergency_contact LIKE '%$s%')";
}
if ($occupation !== '') {
    $where[] = "occupation LIKE '%" . esc($conn, $occupation) . "%'";
}

$sql = "SELECT * FROM parents";
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY parent_id DESC";
$query = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Parent Management</h2>
        <div class="d-flex gap-2">
            <a href="add_parent.php" class="btn btn-primary">+ Add Parent</a>
            <a href="print_parent.php" class="btn btn-success">Print List</a>
        </div>
    </div>

    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Search Name / Phone / Email</label>
                <input type="text" name="search" class="form-control" placeholder="Search parent" value="<?= e($search) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Occupation</label>
                <input type="text" name="occupation" class="form-control" placeholder="e.g. Nurse" value="<?= e($occupation) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="parents.php" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Bil.</th>
                    <th>Parent Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Occupation</th>
                    <th>Emergency Contact</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $bil = 1; while($row=mysqli_fetch_assoc($query)){ ?>
                    <tr>
                        <td><?= $bil++; ?></td>
                        <td><?= e($row['full_name']); ?></td>
                        <td><?= e($row['phone']); ?></td>
                        <td><?= e($row['email']); ?></td>
                        <td><?= e($row['occupation']); ?></td>
                        <td><?= e($row['emergency_contact']); ?></td>
                        <td class="text-nowrap">
                            <a href="view_parents.php?id=<?= e($row['parent_id']); ?>" class="btn btn-info btn-sm">View</a>
                            <a href="edit_parent.php?id=<?= e($row['parent_id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_parent.php?id=<?= e($row['parent_id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete Parent?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(mysqli_num_rows($query) == 0){ ?>
                    <tr><td colspan="7" class="text-center text-muted">No parent records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
