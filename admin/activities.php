<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$search = get_value('search');
$date = get_value('date');

$where = [];
if($search !== ''){
    $s = esc($conn, $search);
    $where[] = "(activity_name LIKE '%$s%' OR description LIKE '%$s%')";
}
if($date !== ''){
    $where[] = "activity_date = '" . esc($conn, $date) . "'";
}

$sql = "SELECT * FROM activities";
if(!empty($where)){
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY activity_date DESC, activity_time DESC";
$query = mysqli_query($conn,$sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Activity Management</h2>
        <div class="d-flex gap-2">
            <a href="add_activity.php" class="btn btn-primary">+ Add Activity</a>
            <a href="print_activity.php" class="btn btn-success">Print List</a>
        </div>
    </div>

    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Activity Name / Description</label>
                <input type="text" name="search" class="form-control" placeholder="Search activity" value="<?= e($search) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="<?= e($date) ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="activities.php" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Bil.</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=1; while($row=mysqli_fetch_assoc($query)){ ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= e($row['activity_name']) ?></td>
                        <td><?= e($row['activity_date']) ?></td>
                        <td><?= e($row['activity_time']) ?></td>
                        <td><?= e($row['description']) ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-info btn-sm" href="view_activities.php?id=<?= e($row['activity_id']) ?>">View</a>
                            <a class="btn btn-warning btn-sm" href="edit_activity.php?id=<?= e($row['activity_id']) ?>">Edit</a>
                            <a class="btn btn-danger btn-sm" href="delete_activity.php?id=<?= e($row['activity_id']) ?>" onclick="return confirm('Delete activity?')">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(mysqli_num_rows($query) == 0){ ?>
                    <tr><td colspan="6" class="text-center text-muted">No activity records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
