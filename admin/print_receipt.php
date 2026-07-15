<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$fee_id = (int)$_GET['id'];

$sql = "
SELECT fees.*, students.full_name, students.ic_number
FROM fees
LEFT JOIN students
ON fees.student_id = students.student_id
WHERE fees.fee_id = $fee_id
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    die("Receipt not found.");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Receipt</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#ececec;
    font-family:Arial, Helvetica, sans-serif;
}

.receipt{
    max-width:850px;
    margin:40px auto;
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 0 20px rgba(0,0,0,.15);
}

.header{
    display:flex;
    align-items:center;
    border-bottom:2px solid #000;
    padding-bottom:20px;
    margin-bottom:30px;
}

.header img{
    width:90px;
    margin-right:20px;
}

.header h2{
    margin:0;
    font-weight:bold;
}

.header p{
    margin:0;
    color:#666;
}

.receipt-title{
    text-align:center;
    font-size:28px;
    font-weight:bold;
    margin-bottom:30px;
    letter-spacing:2px;
}

.table td{
    padding:12px;
}

.status-paid{
    color:#198754;
    border:3px solid #198754;
    display:inline-block;
    padding:8px 25px;
    font-size:24px;
    font-weight:bold;
}

.footer{
    margin-top:70px;
    display:flex;
    justify-content:space-between;
}

.signature{
    width:250px;
    text-align:center;
}

.signature hr{
    border:1px solid #000;
}

.buttons{
    text-align:center;
    margin-top:30px;
}

@media print{

    body{
        background:white;
    }

    .buttons{
        display:none;
    }

    .receipt{
        box-shadow:none;
        margin:0;
        max-width:100%;
        border:none;
    }

}

</style>

</head>

<body>

<div class="receipt">

<div class="header">

<img src="../assets/img/riang-ria-logo.png">

<div>
<h2>Riang Ria Preschool</h2>
<p>Official Fee Payment Receipt</p>
</div>

</div>

<div class="receipt-title">
PAYMENT RECEIPT
</div>

<table class="table table-bordered">

<tr>
<th width="30%">Receipt Number</th>
<td><?= e($row['receipt_no']) ?></td>
</tr>

<tr>
<th>Student Name</th>
<td><?= e($row['full_name']) ?></td>
</tr>

<tr>
<th>IC Number</th>
<td><?= e($row['ic_number']) ?></td>
</tr>

<tr>
<th>Payment Month</th>
<td><?= e($row['month']) ?></td>
</tr>

<tr>
<th>Amount Paid</th>
<td><strong>RM <?= e(format_money($row['amount'])) ?></strong></td>
</tr>

<tr>
<th>Payment Date</th>
<td><?= e($row['payment_date']) ?></td>
</tr>

<tr>
<th>Status</th>
<td>

<?php if($row['payment_status']=="Paid"){ ?>

<span class="status-paid">
PAID
</span>

<?php }else{ ?>

<?= e($row['payment_status']) ?>

<?php } ?>

</td>
</tr>

</table>

<div class="footer">

<div>
<p><strong>Remarks</strong></p>
<p>
Thank you for your payment.<br>
This receipt serves as an official acknowledgement of payment.
</p>
</div>

<div class="signature">

<br><br><br>

<hr>

Authorized Signature

</div>

</div>

<div class="buttons">

<button class="btn btn-primary" onclick="window.print()">
🖨 Print Receipt
</button>

<a href="fees.php" class="btn btn-secondary">
Back
</a>

</div>

</div>

</body>
</html>