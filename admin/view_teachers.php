<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$id = (int)($_GET['id'] ?? 0);
$query = mysqli_query($conn,"SELECT * FROM teachers WHERE teacher_id='$id'");
$row = mysqli_fetch_assoc($query);
?>

<div class="container mt-4 printable-area">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">View Teacher</h2>
        <div class="d-flex gap-2 no-print"><button type="button" class="btn btn-info print-btn no-print" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button><a href="edit_teacher.php?id=<?= e($id) ?>" class="btn btn-warning">Edit</a><a href="teachers.php" class="btn btn-secondary">Back</a></div>
    </div>
    <?php if($row){ ?>
    <div class="card p-4">
        <div class="row">
            <div class="col-md-3 text-center mb-3">
                <?php if(!empty($row['photo'])){ ?><img src="../uploads/<?= e($row['photo']) ?>" class="rounded img-fluid" style="max-height:180px;object-fit:cover;"><?php } else { ?><div class="text-muted">No photo</div><?php } ?>
            </div>
            <div class="col-md-9">
                <table class="table table-bordered">
                    <tr><th>Name</th><td><?= e($row['full_name']) ?></td></tr>
                    <tr><th>IC Number</th><td><?= e($row['ic_number']) ?></td></tr>
                    <tr><th>Phone</th><td><?= e($row['phone']) ?></td></tr>
                    <tr><th>Email</th><td><?= e($row['email']) ?></td></tr>
                    <tr><th>Position</th><td><?= e($row['position']) ?></td></tr>
                    <tr><th>Hire Date</th><td><?= e($row['hire_date']) ?></td></tr>
                    <tr><th>Salary</th><td>RM <?= e(format_money($row['salary'])) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <?php } else { ?>
        <div class="alert alert-warning">Teacher record not found.</div>
    <?php } ?>
</div>

<?php include '../includes/footer.php'; ?>
