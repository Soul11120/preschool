<?php
include '../includes/session.php';
include '../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if($id > 0){ mysqli_query($conn,"DELETE FROM classes WHERE class_id='$id'"); }
header('Location: classes.php');
exit();
?>
