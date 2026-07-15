<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

if(isset($_POST['save']))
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
    $photo = '';

    if(!empty($_FILES['photo']['name'])){
        $photo = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/".$photo);
        $photo = esc($conn, $photo);
    }

    mysqli_query($conn,"
        INSERT INTO students
        (photo, full_name, ic_number, gender, birth_date, address, health_issue, allergy, registration_date, class_id, parent_id)
        VALUES
        ('$photo', '$full_name', '$ic_number', '$gender', $birth_date_sql, '$address', '$health_issue', '$allergy', $registration_date_sql, $class_id_sql, $parent_id_sql)
    ");

    header("Location: students.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Add Student</h2>
        <a href="students.php" class="btn btn-secondary">Back to Students</a>
    </div>

    <form method="POST" enctype="multipart/form-data" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Student Name</label>
                <input type="text" name="full_name" placeholder="Student Name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Identification ID</label>
                <input type="text" name="ic_number" placeholder="IC Number" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">D.O.B</label>
                <input type="date" name="birth_date" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Registration Date</label>
                <input type="date" name="registration_date" class="form-control" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-control" required>
                    <option value="">Select Class</option>
                    <?php $class=mysqli_query($conn,"SELECT * FROM classes ORDER BY class_name"); while($c=mysqli_fetch_assoc($class)){ ?>
                        <option value="<?= e($c['class_id']); ?>"><?= e($c['class_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Parent</label>
                <select name="parent_id" class="form-control" required>
                    <option value="">Select Parent</option>
                    <?php $parent=mysqli_query($conn,"SELECT * FROM parents ORDER BY full_name"); while($p=mysqli_fetch_assoc($parent)){ ?>
                        <option value="<?= e($p['parent_id']); ?>"><?= e($p['full_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Health Issue</label>
                <input type="text" name="health_issue" placeholder="Health Issue" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Allergy</label>
                <input type="text" name="allergy" placeholder="Allergy" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" placeholder="Address" rows="3"></textarea>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="save" class="btn btn-success">Save Student</button>
            <a href="students.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
