<?php
include '../includes/session.php';
include '../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if($id > 0){ mysqli_query($conn,"DELETE FROM fees WHERE fee_id='$id'"); }
header('Location: fees.php');
exit();
?>
