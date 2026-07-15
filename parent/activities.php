<?php

include '../includes/session.php';
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$query=mysqli_query($conn,
"SELECT * FROM activities
ORDER BY activity_date DESC");

?>

<div class="container mt-4">

<h2>Activities</h2>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<div class="card mb-3 shadow">

<div class="card-body">

<h5><?= $row['activity_name']; ?></h5>

<p><?= $row['activity_date']; ?></p>

<p><?= $row['description']; ?></p>

</div>

</div>

<?php } ?>

</div>