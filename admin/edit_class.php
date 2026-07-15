<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$id = (int)($_GET['id'] ?? 0);
$result=mysqli_query($conn,"SELECT * FROM classes WHERE class_id='$id'");
$class = mysqli_fetch_assoc($result);
if(!$class){ header("Location: classes.php"); exit(); }

if(isset($_POST['update']))
{
    $class_name = esc($conn, post_value('class_name'));
    $age_group = esc($conn, post_value('age_group'));
    $teacher_id = (int)post_value('teacher_id');
    $capacity = (int)post_value('capacity');
    $teacher_name = '';
    $teacher_query = mysqli_query($conn,"SELECT full_name FROM teachers WHERE teacher_id='$teacher_id'");
    if($teacher = mysqli_fetch_assoc($teacher_query)){
        $teacher_name = esc($conn, $teacher['full_name']);
    }

    mysqli_query($conn,"
        UPDATE classes SET
        class_name='$class_name', age_group='$age_group', teacher_id='$teacher_id', capacity='$capacity', teacher_name='$teacher_name'
        WHERE class_id='$id'
    ");

    header("Location: classes.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Edit Class</h2>
        <div class="d-flex gap-2">
            <a href="view_classes.php?id=<?= e($id) ?>" class="btn btn-info">View</a>
            <a href="classes.php" class="btn btn-secondary">Back to Classes</a>
        </div>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Class Name</label><input type="text" name="class_name" class="form-control" value="<?= e($class['class_name']); ?>" required></div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Age Group</label>
                <select name="age_group" class="form-control" required>
                    <option value="4" <?= selected($class['age_group'], '4') ?>>4 Years Old</option>
                    <option value="5" <?= selected($class['age_group'], '5') ?>>5 Years Old</option>
                    <option value="6" <?= selected($class['age_group'], '6') ?>>6 Years Old</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Class Teacher</label>
                <select name="teacher_id" class="form-control" required>
                    <option value="">Select Teacher</option>
                    <?php $teachers = mysqli_query($conn,"SELECT * FROM teachers ORDER BY full_name"); while($teacher=mysqli_fetch_assoc($teachers)){ ?>
                        <option value="<?= e($teacher['teacher_id']); ?>" <?= selected($teacher['teacher_id'], $class['teacher_id']) ?>><?= e($teacher['full_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" value="<?= e($class['capacity']); ?>" min="1" required></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update" class="btn btn-success">Update Class</button>
            <a href="classes.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
