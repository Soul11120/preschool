<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$id = (int)($_GET['id'] ?? 0);
$result = mysqli_query($conn,"SELECT * FROM fees WHERE fee_id='$id'");
$row = mysqli_fetch_assoc($result);
if(!$row){ header("Location: fees.php"); exit(); }

if(isset($_POST['update']))
{
    $student_id = (int)post_value('student_id');
    $month = esc($conn, post_value('month'));
    $amount = esc($conn, post_value('amount'));
    $payment_date = esc($conn, post_value('payment_date'));
    $payment_status = esc($conn, post_value('payment_status'));
    $receipt_no = esc($conn, post_value('receipt_no'));

    mysqli_query($conn,"
        UPDATE fees SET student_id='$student_id', month='$month', amount='$amount', payment_date='$payment_date', payment_status='$payment_status', receipt_no='$receipt_no'
        WHERE fee_id='$id'
    ");

    header("Location: fees.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Edit Fee</h2>
        <div class="d-flex gap-2">
            <a href="view_fees.php?id=<?= e($id) ?>" class="btn btn-info">View</a>
            <a href="fees.php" class="btn btn-secondary">Back to Fees</a>
        </div>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Student</label>
                <select name="student_id" class="form-control" required>
                    <option value="">Select Student</option>
                    <?php $students=mysqli_query($conn,"SELECT student_id, full_name, ic_number FROM students ORDER BY full_name"); while($s=mysqli_fetch_assoc($students)){ ?>
                        <option value="<?= e($s['student_id']); ?>" <?= selected($row['student_id'], $s['student_id']) ?>><?= e($s['full_name']); ?><?= !empty($s['ic_number']) ? ' - '.e($s['ic_number']) : '' ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Month</label><input type="text" name="month" class="form-control" value="<?= e($row['month']); ?>" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" value="<?= e($row['amount']); ?>" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Payment Date</label><input type="date" name="payment_date" class="form-control" value="<?= e($row['payment_date']); ?>" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Receipt No.</label><input type="text" name="receipt_no" class="form-control" value="<?= e($row['receipt_no']); ?>" required></div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Payment Status</label>
                <select name="payment_status" class="form-control" required>
                    <option value="Paid" <?= selected($row['payment_status'], 'Paid') ?>>Paid</option>
                    <option value="Pending" <?= selected($row['payment_status'], 'Pending') ?>>Pending</option>
                </select>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update" class="btn btn-success">Update Fee</button>
            <a href="fees.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
