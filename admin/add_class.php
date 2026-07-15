<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

if(isset($_POST['save']))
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
        INSERT INTO classes (class_name, age_group, teacher_id, capacity, teacher_name)
        VALUES ('$class_name', '$age_group', '$teacher_id', '$capacity', '$teacher_name')
    ");

    header("Location: classes.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Add Class</h2>
        <a href="classes.php" class="btn btn-secondary">Back to Classes</a>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Class Name</label><input type="text" name="class_name" class="form-control" required></div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Age Group</label>
                <select name="age_group" class="form-control" required>
                    <option value="">Select Age Group</option>
                    <option value="4">4 Years Old</option>
                    <option value="5">5 Years Old</option>
                    <option value="6">6 Years Old</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Class Teacher</label>
                <select name="teacher_id" class="form-control" required>
                    <option value="">Select Teacher</option>
                    <?php $teachers = mysqli_query($conn,"SELECT * FROM teachers ORDER BY full_name"); while($teacher=mysqli_fetch_assoc($teachers)){ ?>
                        <option value="<?= e($teacher['teacher_id']); ?>"><?= e($teacher['full_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" min="1" required></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="save" class="btn btn-success">Save Class</button>
            <a href="classes.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
