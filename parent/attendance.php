<?php

include '../includes/session.php';
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$user_id = $_SESSION['user_id'];

$attendance = mysqli_query($conn,"
SELECT attendance.*,
students.full_name

FROM attendance

LEFT JOIN students
ON attendance.student_id = students.student_id

LEFT JOIN parents
ON students.parent_id = parents.parent_id

WHERE parents.user_id='$user_id'
");

?>

<div class="container mt-4">

<h2>Attendance Record</h2>

<table class="table table-bordered">

<tr>
<th>Date</th>
<th>Student</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($attendance)){ ?>

<tr>

<td><?= $row['attendance_date']; ?></td>
<td><?= $row['full_name']; ?></td>
<td><?= $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>