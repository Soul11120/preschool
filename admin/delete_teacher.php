<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$id = (int)($_GET['id'] ?? 0);

if($id > 0){
    $teacher = mysqli_query($conn, "SELECT user_id FROM teachers WHERE teacher_id='$id' LIMIT 1");
    $teacherRow = $teacher ? mysqli_fetch_assoc($teacher) : null;
    $user_id = (int)($teacherRow['user_id'] ?? 0);

    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, "UPDATE classes SET teacher_id=NULL WHERE teacher_id='$id'");
        mysqli_query($conn, "UPDATE activities SET teacher_id=NULL WHERE teacher_id='$id'");

        $deleteTeacher = mysqli_query($conn, "DELETE FROM teachers WHERE teacher_id='$id'");
        if (!$deleteTeacher) {
            throw new Exception('Failed to delete teacher: ' . mysqli_error($conn));
        }

        if ($user_id > 0) {
            $deleteUser = mysqli_query($conn, "DELETE FROM users WHERE user_id='$user_id' AND role='teacher'");
            if (!$deleteUser) {
                throw new Exception('Failed to delete teacher login: ' . mysqli_error($conn));
            }
        }

        mysqli_commit($conn);
        $_SESSION['success'] = 'Teacher deleted successfully.';
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = $e->getMessage();
    }
}

header('Location: teachers.php');
exit();
?>
