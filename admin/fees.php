<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';
include '../includes/header.php';
include '../includes/navbar.php';

$student = get_value('student');
$month = get_value('month');
$status = get_value('status');

$where = [];
if($student !== ''){
    $s = esc($conn, $student);
    $where[] = "(students.full_name LIKE '%$s%' OR students.ic_number LIKE '%$s%')";
}
if($month !== ''){
    $where[] = "fees.month LIKE '%" . esc($conn, $month) . "%'";
}
if($status !== ''){
    $where[] = "fees.payment_status = '" . esc($conn, $status) . "'";
}

$sql = "
SELECT fees.*, students.full_name, students.ic_number
FROM fees
LEFT JOIN students ON fees.student_id = students.student_id
";
if(!empty($where)){
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY fees.fee_id DESC";
$query = mysqli_query($conn,$sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h2 class="mb-0">Fees Management</h2>
        <div class="d-flex gap-2">
            <a href="add_fee.php" class="btn btn-primary">+ Add Fee</a>
            <a href="print_fees.php" class="btn btn-success">Print List</a>
        </div>
    </div>

    <form method="GET" class="card p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Student Name / IC</label>
                <input type="text" name="student" class="form-control" placeholder="Search student" value="<?= e($student) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Month</label>
                <input type="text" name="month" class="form-control" placeholder="e.g. June2026" value="<?= e($month) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">All</option>
                    <option value="Paid" <?= selected($status, 'Paid') ?>>Paid</option>
                    <option value="Pending" <?= selected($status, 'Pending') ?>>Pending</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="fees.php" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Bil.</th>
                    <th>Student</th>
                    <th>IC Number</th>
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Receipt</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=1; while($row=mysqli_fetch_assoc($query)){ ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= e($row['full_name']) ?></td>
                        <td><?= e($row['ic_number']) ?></td>
                        <td><?= e($row['month']) ?></td>
                        <td>RM <?= e(format_money($row['amount'])) ?></td>
                        <td><?= e($row['payment_date']) ?></td>
                        <td><?= e($row['receipt_no']) ?></td>
                        <td><?= e($row['payment_status']) ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-info btn-sm" href="view_fees.php?id=<?= e($row['fee_id']) ?>">View</a>
                            <a class="btn btn-warning btn-sm" href="edit_fee.php?id=<?= e($row['fee_id']) ?>">Edit</a>
                            <?php if ($row['payment_status'] == 'Paid') { ?>
                                <a class="btn btn-success btn-sm"
                                href="print_receipt.php?id=<?= e($row['fee_id']) ?>"
                                target="_blank">
                                    Print Receipt
                                </a>
                            <?php } ?>
                            <a class="btn btn-danger btn-sm"
                            href="delete_fee.php?id=<?= e($row['fee_id']) ?>"
                            onclick="return confirm('Delete fee record?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if(mysqli_num_rows($query) == 0){ ?>
                    <tr><td colspan="9" class="text-center text-muted">No fee records found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
