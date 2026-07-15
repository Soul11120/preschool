<?php

include '../includes/session.php';
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';

$user_id = $_SESSION['user_id'];

$parentQuery = mysqli_query($conn,"
SELECT *
FROM parents
WHERE user_id='$user_id'
");

$parent = mysqli_fetch_assoc($parentQuery);

$parent_id = $parent['parent_id'];

$studentQuery = mysqli_query($conn,"
SELECT students.*,
classes.class_name

FROM students

LEFT JOIN classes
ON students.class_id = classes.class_id

WHERE students.parent_id='$parent_id'
");

?>

<div class="container mt-4">

<h2 class="mb-4">My Child Information</h2>

<?php

if(mysqli_num_rows($studentQuery)>0)
{

while($student=mysqli_fetch_assoc($studentQuery))
{

?>

<div class="card shadow border-0 mb-4">

<div class="card-body">

<div class="row">

<div class="col-md-3 text-center">

<?php if(!empty($student['photo'])){ ?>

<img
src="../uploads/<?php echo $student['photo']; ?>"
class="img-fluid rounded"
style="width:180px;height:180px;object-fit:cover;">

<?php } else { ?>

<img
src="../assets/images/no-image.png"
class="img-fluid rounded"
style="width:180px;height:180px;object-fit:cover;">

<?php } ?>

</div>

<div class="col-md-9">

<h3>
<?php echo $student['full_name']; ?>
</h3>

<hr>

<div class="row">

<div class="col-md-6">

<p>
<strong>IC Number:</strong><br>
<?php echo $student['ic_number']; ?>
</p>

<p>
<strong>Gender:</strong><br>
<?php echo $student['gender']; ?>
</p>

<p>
<strong>Birth Date:</strong><br>
<?php echo $student['birth_date']; ?>
</p>

<p>
<strong>Class:</strong><br>
<?php echo $student['class_name']; ?>
</p>

</div>

<div class="col-md-6">

<p>
<strong>Address:</strong><br>
<?php echo $student['address']; ?>
</p>

<p>
<strong>Health Issue:</strong><br>
<?php echo $student['health_issue']; ?>
</p>

<p>
<strong>Allergy:</strong><br>
<?php echo $student['allergy']; ?>
</p>

<p>
<strong>Registration Date:</strong><br>
<?php echo $student['registration_date']; ?>
</p>

</div>

</div>

</div>

</div>

</div>

</div>

<?php

}

}
else
{

?>

<div class="alert alert-warning">

No child record found.

</div>

<?php

}

?>

</div>

<?php include '../includes/footer.php'; ?>