<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$id = (int)($_GET['id'] ?? 0);
$query = mysqli_query($conn,"
SELECT fees.*, students.full_name, students.ic_number
FROM fees
LEFT JOIN students ON fees.student_id = students.student_id
WHERE fees.fee_id='$id'");
$row = mysqli_fetch_assoc($query);
?>

<div class="container mt-4 printable-area">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">View Fee</h2>
        <div class="d-flex gap-2 no-print"><button type="button" class="btn btn-info print-btn no-print" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button><a href="edit_fee.php?id=<?= e($id) ?>" class="btn btn-warning">Edit</a><a href="fees.php" class="btn btn-secondary">Back</a></div>
    </div>
    <?php if($row){ ?>
    <div class="card p-4">
        <table class="table table-bordered">
            <tr><th>Student</th><td><?= e($row['full_name']) ?></td></tr>
            <tr><th>IC Number</th><td><?= e($row['ic_number']) ?></td></tr>
            <tr><th>Month</th><td><?= e($row['month']) ?></td></tr>
            <tr><th>Amount</th><td>RM <?= e(format_money($row['amount'])) ?></td></tr>
            <tr><th>Payment Date</th><td><?= e($row['payment_date']) ?></td></tr>
            <tr><th>Status</th><td><?= e($row['payment_status']) ?></td></tr>
            <tr><th>Receipt No.</th><td><?= e($row['receipt_no']) ?></td></tr>
        </table>
    </div>
    <?php } else { ?>
        <div class="alert alert-warning">Fee record not found.</div>
    <?php } ?>
</div>

<?php include '../includes/footer.php'; ?>
