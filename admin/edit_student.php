<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$id = (int)($_GET['id'] ?? 0);
$result = mysqli_query($conn,"SELECT * FROM students WHERE student_id='$id'");
$row = mysqli_fetch_assoc($result);
if(!$row){ header("Location: students.php"); exit(); }

if(isset($_POST['update']))
{
    $full_name = esc($conn, post_value('full_name'));
    $ic_number = esc($conn, post_value('ic_number'));
    $gender = esc($conn, post_value('gender'));
    $birth_date_value = post_value('birth_date');
    $birth_date_sql = $birth_date_value !== '' ? "'" . esc($conn, $birth_date_value) . "'" : "NULL";
    $address = esc($conn, post_value('address'));
    $health_issue = esc($conn, post_value('health_issue'));
    $allergy = esc($conn, post_value('allergy'));
    $registration_date_value = post_value('registration_date');
    $registration_date_sql = $registration_date_value !== '' ? "'" . esc($conn, $registration_date_value) . "'" : "NULL";
    $class_id_value = post_value('class_id');
    $class_id_sql = $class_id_value !== '' ? (int)$class_id_value : "NULL";
    $parent_id_value = post_value('parent_id');
    $parent_id_sql = $parent_id_value !== '' ? (int)$parent_id_value : "NULL";

    $photo_sql = '';
    if(!empty($_FILES['photo']['name'])){
        $photo = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/".$photo);
        $photo = esc($conn, $photo);
        $photo_sql = ", photo='$photo'";
    }

    mysqli_query($conn,"
        UPDATE students SET
        full_name='$full_name',
        ic_number='$ic_number',
        gender='$gender',
        birth_date=$birth_date_sql,
        address='$address',
        health_issue='$health_issue',
        allergy='$allergy',
        registration_date=$registration_date_sql,
        class_id=$class_id_sql,
        parent_id=$parent_id_sql
        $photo_sql
        WHERE student_id='$id'
    ");

    header("Location: students.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Edit Student</h2>
        <div class="d-flex gap-2">
            <a href="view_students.php?id=<?= e($id) ?>" class="btn btn-info">View</a>
            <a href="students.php" class="btn btn-secondary">Back to Students</a>
        </div>
    </div>

    <form method="POST" enctype="multipart/form-data" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Current Photo</label><br>
                <?php if(!empty($row['photo'])){ ?>
                    <img src="../uploads/<?= e($row['photo']); ?>" width="90" height="90" class="rounded object-fit-cover mb-2"><br>
                <?php } else { ?>
                    <span class="text-muted">No photo</span><br>
                <?php } ?>
                <input type="file" name="photo" class="form-control mt-2" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Student Name</label>
                <input type="text" name="full_name" class="form-control" value="<?= e($row['full_name']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">IC Number</label>
                <input type="text" name="ic_number" class="form-control" value="<?= e($row['ic_number']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?= selected($row['gender'], 'Male') ?>>Male</option>
                    <option value="Female" <?= selected($row['gender'], 'Female') ?>>Female</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Birth Date</label>
                <input type="date" name="birth_date" class="form-control" value="<?= e($row['birth_date']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Registration Date</label>
                <input type="date" name="registration_date" class="form-control" value="<?= e($row['registration_date']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-control" required>
                    <option value="">Select Class</option>
                    <?php $class = mysqli_query($conn,"SELECT * FROM classes ORDER BY class_name"); while($c=mysqli_fetch_assoc($class)){ ?>
                        <option value="<?= e($c['class_id']); ?>" <?= selected($row['class_id'], $c['class_id']) ?>><?= e($c['class_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Parent</label>
                <select name="parent_id" class="form-control" required>
                    <option value="">Select Parent</option>
                    <?php $parent = mysqli_query($conn,"SELECT * FROM parents ORDER BY full_name"); while($p=mysqli_fetch_assoc($parent)){ ?>
                        <option value="<?= e($p['parent_id']); ?>" <?= selected($row['parent_id'], $p['parent_id']) ?>><?= e($p['full_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Health Issue</label>
                <input type="text" name="health_issue" class="form-control" value="<?= e($row['health_issue']); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Allergy</label>
                <input type="text" name="allergy" class="form-control" value="<?= e($row['allergy']); ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"><?= e($row['address']); ?></textarea>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update" class="btn btn-success">Update Student</button>
            <a href="students.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
