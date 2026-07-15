<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$sql = "
SELECT classes.*, teachers.full_name AS teacher_full_name,
       COUNT(students.student_id) AS student_count
FROM classes
LEFT JOIN teachers 
ON classes.teacher_id = teachers.teacher_id
LEFT JOIN students 
ON classes.class_id = students.class_id
GROUP BY classes.class_id
ORDER BY classes.class_id DESC
";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Class List</title>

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
            <p>Class Information Records</p>
        </div>

    </div>


    <div class="title">

        <h3>Class List</h3>

        <p>
            Generated Date:
            <?= date('d M Y') ?>
        </p>

    </div>


    <table class="table table-bordered table-sm">

        <thead>

            <tr>
                <th width="5%">Bil.</th>
                <th>Class Name</th>
                <th>Age Group</th>
                <th>Teacher</th>
                <th>Capacity</th>
                <th>Total Students</th>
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
                    <?= e($row['class_name']) ?>
                </td>

                <td class="text-center">
                    <?= e($row['age_group']) ?> Years Old
                </td>

                <td>
                    <?= e($row['teacher_full_name'] ?: 'No Teacher Assigned') ?>
                </td>

                <td class="text-center">
                    <?= e($row['capacity']) ?>
                </td>

                <td class="text-center">
                    <?= e($row['student_count']) ?>
                </td>

            </tr>

        <?php } ?>


        <?php if($total == 0){ ?>

            <tr>
                <td colspan="6" class="text-center text-muted">
                    No class records found.
                </td>
            </tr>

        <?php } ?>


        <tr>

            <th colspan="5" class="text-end">
                Total Classes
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
            🖨 Print Class List
        </button>

        <a href="classes.php" class="btn btn-secondary">
            Back
        </a>

    </div>

</div>

</body>

</html>