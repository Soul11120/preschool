<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$sql = "
SELECT attendance.*, 
students.full_name,
students.ic_number,
classes.class_name
FROM attendance

LEFT JOIN students 
ON attendance.student_id = students.student_id

LEFT JOIN classes 
ON students.class_id = classes.class_id

ORDER BY attendance.attendance_date DESC, attendance.attendance_id DESC
";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Attendance List</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    font-family: Arial, Helvetica, sans-serif;
    background: white;
}

.container-print {
    width: 95%;
    margin: 30px auto;
}

.header {
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 2px solid #000;
    padding-bottom: 15px;
    margin-bottom: 25px;
}

.header img {
    width: 80px;
    margin-right: 20px;
}

.header h2 {
    margin: 0;
    font-weight: bold;
}

.header p {
    margin: 0;
    color: #555;
}

.title {
    text-align: center;
    margin-bottom: 25px;
}

.title h3 {
    font-weight: bold;
    text-transform: uppercase;
}

.table th {
    background: #f2f2f2;
    text-align: center;
}

.table td {
    vertical-align: middle;
}

.footer {
    margin-top: 40px;
    display: flex;
    justify-content: space-between;
}

.signature {
    width: 250px;
    text-align: center;
}

.signature hr {
    border: 1px solid black;
}

.print-btn {
    text-align: center;
    margin: 30px;
}


@media print {

    .print-btn {
        display: none;
    }

    body {
        margin: 0;
    }

}

</style>

</head>


<body>

<div class="container-print">


    <div class="header">

        <img src="../assets/img/riang-ria-logo.png">

        <div>
            <h2>Riang Ria Kindergarten</h2>
            <p>Student Attendance Records</p>
        </div>

    </div>


    <div class="title">

        <h3>Attendance List</h3>

        <p>
            Generated Date:
            <?= date('d M Y') ?>
        </p>

    </div>


    <table class="table table-bordered table-sm">

        <thead>

            <tr>
                <th width="5%">Bil.</th>
                <th>Student</th>
                <th>IC Number</th>
                <th>Class</th>
                <th>Date</th>
                <th>Status</th>
                <th>Remarks</th>
            </tr>

        </thead>


        <tbody>


        <?php

        $bil = 1;
        $total = 0;

        while($row = mysqli_fetch_assoc($query)) {

            $total++;

        ?>

            <tr>

                <td class="text-center">
                    <?= $bil++ ?>
                </td>


                <td>
                    <?= e($row['full_name']) ?>
                </td>


                <td>
                    <?= e($row['ic_number']) ?>
                </td>


                <td>
                    <?= e($row['class_name'] ?? 'Not Assigned') ?>
                </td>


                <td>
                    <?= e($row['attendance_date']) ?>
                </td>


                <td class="text-center">

                    <?php if($row['status'] == "Present"){ ?>

                        <span class="text-success fw-bold">
                            Present
                        </span>

                    <?php } elseif($row['status'] == "Absent"){ ?>

                        <span class="text-danger fw-bold">
                            Absent
                        </span>

                    <?php } elseif($row['status'] == "Late"){ ?>

                        <span class="text-warning fw-bold">
                            Late
                        </span>

                    <?php } ?>

                </td>


                <td>
                    <?= e($row['remarks']) ?>
                </td>


            </tr>


        <?php } ?>


        <?php if($total == 0){ ?>

            <tr>

                <td colspan="7" class="text-center text-muted">
                    No attendance records found.
                </td>

            </tr>

        <?php } ?>


        <tr>

            <th colspan="6" class="text-end">
                Total Attendance Records
            </th>


            <th>
                <?= $total ?>
            </th>

        </tr>


        </tbody>

    </table>


    <div class="footer">


        <div>

            <p>
                <strong>Prepared By:</strong>
                <br><br>
                Admin
            </p>

        </div>


        <div class="signature">

            <br><br><br>

            <hr>

            Authorized Signature

        </div>


    </div>


    <div class="print-btn">

        <button onclick="window.print()" class="btn btn-success">
            🖨 Print Attendance List
        </button>


        <a href="attendance.php" class="btn btn-secondary">
            Back
        </a>


    </div>


</div>


</body>

</html>