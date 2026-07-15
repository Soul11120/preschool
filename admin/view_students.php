<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$id = (int)($_GET['id'] ?? 0);
$query = mysqli_query($conn,"
SELECT students.*, classes.class_name, parents.full_name AS parent_name, parents.phone AS parent_phone
FROM students
LEFT JOIN classes ON students.class_id = classes.class_id
LEFT JOIN parents ON students.parent_id = parents.parent_id
WHERE students.student_id='$id'");
$row = mysqli_fetch_assoc($query);
?>

<div class="container mt-4 printable-area">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">View Student</h2>
        <div class="d-flex gap-2 no-print"><button type="button" class="btn btn-info print-btn no-print" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button>
            <a href="edit_student.php?id=<?= e($id) ?>" class="btn btn-warning">Edit</a>
            <a href="students.php" class="btn btn-secondary">Back</a>
        </div>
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
                    <tr><th>Gender</th><td><?= e($row['gender']) ?></td></tr>
                    <tr><th>Birth Date</th><td><?= e($row['birth_date']) ?></td></tr>
                    <tr><th>Registration Date</th><td><?= e($row['registration_date']) ?></td></tr>
                    <tr><th>Class</th><td><?= e($row['class_name'] ?? 'Not Assigned') ?></td></tr>
                    <tr><th>Parent</th><td><?= e($row['parent_name'] ?? 'Not Assigned') ?> <?= !empty($row['parent_phone']) ? '('.e($row['parent_phone']).')' : '' ?></td></tr>
                    <tr><th>Health Issue</th><td><?= e($row['health_issue']) ?></td></tr>
                    <tr><th>Allergy</th><td><?= e($row['allergy']) ?></td></tr>
                    <tr><th>Address</th><td><?= e($row['address']) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <?php } else { ?>
        <div class="alert alert-warning">Student record not found.</div>
    <?php } ?>
</div>

<?php include '../includes/footer.php'; ?>
