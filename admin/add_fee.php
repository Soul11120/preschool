<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

if(isset($_POST['save']))
{
    $student_id = (int)post_value('student_id');
    $month = esc($conn, post_value('month'));
    $amount = esc($conn, post_value('amount'));
    $payment_date = esc($conn, post_value('payment_date'));
    $payment_status = esc($conn, post_value('payment_status'));
    $receipt_no = "REC" . date("YmdHis");

    mysqli_query($conn,"
        INSERT INTO fees (student_id, month, amount, payment_date, payment_status, receipt_no)
        VALUES ('$student_id', '$month', '$amount', '$payment_date', '$payment_status', '$receipt_no')
    ");

    header("Location: fees.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Add Fee</h2>
        <a href="fees.php" class="btn btn-secondary">Back to Fees</a>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Student</label>
                <select name="student_id" class="form-control" required>
                    <option value="">Select Student</option>
                    <?php $students=mysqli_query($conn,"SELECT student_id, full_name, ic_number FROM students ORDER BY full_name"); while($s=mysqli_fetch_assoc($students)){ ?>
                        <option value="<?= e($s['student_id']); ?>"><?= e($s['full_name']); ?><?= !empty($s['ic_number']) ? ' - '.e($s['ic_number']) : '' ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Month</label><input type="text" name="month" class="form-control" placeholder="June2026" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Payment Date</label><input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Payment Status</label>
                <select name="payment_status" class="form-control" required>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="save" class="btn btn-success">Save Fee</button>
            <a href="fees.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
