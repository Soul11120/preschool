<?php

include '../includes/session.php';
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT fees.*,
students.full_name

FROM fees

LEFT JOIN students
ON fees.student_id = students.student_id

LEFT JOIN parents
ON students.parent_id = parents.parent_id

WHERE parents.user_id='$user_id'
");

?>

<div class="container mt-4">

<h2>Fees Information</h2>

<table class="table table-bordered">

<tr>

<th>Student</th>
<th>Month</th>
<th>Amount</th>
<th>Status</th>

</tr>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?= $row['full_name']; ?></td>
<td><?= $row['month']; ?></td>
<td>RM <?= $row['amount']; ?></td>
<td><?= $row['payment_status']; ?></td>

</tr>

<?php } ?>

</table>

</div>