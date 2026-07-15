<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$id = (int)($_GET['id'] ?? 0);
$query = mysqli_query($conn,"SELECT * FROM parents WHERE parent_id='$id'");
$row = mysqli_fetch_assoc($query);
?>

<div class="container mt-4 printable-area">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">View Parent</h2>
        <div class="d-flex gap-2 no-print"><button type="button" class="btn btn-info print-btn no-print" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button><a href="edit_parent.php?id=<?= e($id) ?>" class="btn btn-warning">Edit</a><a href="parents.php" class="btn btn-secondary">Back</a></div>
    </div>
    <?php if($row){ ?>
    <div class="card p-4">
        <table class="table table-bordered">
            <tr><th>Parent Name</th><td><?= e($row['full_name']) ?></td></tr>
            <tr><th>Phone</th><td><?= e($row['phone']) ?></td></tr>
            <tr><th>Email</th><td><?= e($row['email']) ?></td></tr>
            <tr><th>Occupation</th><td><?= e($row['occupation']) ?></td></tr>
            <tr><th>Emergency Contact</th><td><?= e($row['emergency_contact']) ?></td></tr>
            <tr><th>Address</th><td><?= e($row['address']) ?></td></tr>
        </table>
    </div>
    <?php } else { ?>
        <div class="alert alert-warning">Parent record not found.</div>
    <?php } ?>
</div>

<?php include '../includes/footer.php'; ?>
