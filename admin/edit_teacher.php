<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

function edit_teacher_upload_photo($fieldName = 'photo') {
    if (empty($_FILES[$fieldName]['name'])) {
        return '';
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Photo upload failed. Please try again.');
    }

    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $originalName = basename($_FILES[$fieldName]['name']);
    $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
    $targetPath = $uploadDir . $safeName;

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        throw new Exception('Unable to save uploaded photo.');
    }

    return $safeName;
}

$id = (int)($_GET['id'] ?? 0);
$result = mysqli_query($conn,"SELECT * FROM teachers WHERE teacher_id='$id'");
$row = mysqli_fetch_assoc($result);
if(!$row){ header("Location: teachers.php"); exit(); }

if(isset($_POST['update']))
{
    $full_name = esc($conn, post_value('full_name'));
    $ic_number = esc($conn, post_value('ic_number'));
    $phone = esc($conn, post_value('phone'));
    $email = esc($conn, post_value('email'));
    $position = esc($conn, post_value('position'));
    $hire_date_value = post_value('hire_date');
    $salary_value = post_value('salary');
    $password_raw = post_value('password');
    $user_id = (int)($row['user_id'] ?? 0);

    if ($full_name === '' || $email === '') {
        $_SESSION['error'] = 'Full name and email are required.';
        header("Location: edit_teacher.php?id=$id");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address.';
        header("Location: edit_teacher.php?id=$id");
        exit();
    }

    $duplicateSql = "SELECT user_id FROM users WHERE email='$email'";
    if ($user_id > 0) {
        $duplicateSql .= " AND user_id <> '$user_id'";
    }
    $duplicateSql .= " LIMIT 1";
    $duplicate = mysqli_query($conn, $duplicateSql);
    if ($duplicate && mysqli_num_rows($duplicate) > 0) {
        $_SESSION['error'] = 'Email already exists. Please use another email.';
        header("Location: edit_teacher.php?id=$id");
        exit();
    }

    $hire_date_sql = $hire_date_value !== '' ? "'" . esc($conn, $hire_date_value) . "'" : "NULL";
    $salary_sql = ($salary_value !== '' && is_numeric($salary_value)) ? "'" . esc($conn, $salary_value) . "'" : "NULL";

    mysqli_begin_transaction($conn);

    try {
        $photo_sql = '';
        $photo = edit_teacher_upload_photo('photo');
        if ($photo !== '') {
            $photo = esc($conn, $photo);
            $photo_sql = ", photo='$photo'";
        }

        if ($user_id > 0) {
            $password_sql = '';
            if ($password_raw !== '') {
                $password = esc($conn, password_hash($password_raw, PASSWORD_DEFAULT));
                $password_sql = ", password='$password'";
            }

            $updateUser = mysqli_query($conn, "
                UPDATE users SET
                full_name='$full_name', email='$email', phone='$phone', role='teacher', status='active'
                $password_sql
                WHERE user_id='$user_id'
            ");

            if (!$updateUser) {
                throw new Exception('Failed to update teacher login: ' . mysqli_error($conn));
            }
        } elseif ($password_raw !== '') {
            $password = esc($conn, password_hash($password_raw, PASSWORD_DEFAULT));
            $insertUser = mysqli_query($conn, "
                INSERT INTO users (full_name, email, phone, password, role, status)
                VALUES ('$full_name', '$email', '$phone', '$password', 'teacher', 'active')
            ");

            if (!$insertUser) {
                throw new Exception('Failed to create teacher login: ' . mysqli_error($conn));
            }

            $user_id = mysqli_insert_id($conn);
        }

        $user_sql = $user_id > 0 ? ", user_id='$user_id'" : '';
        $updateTeacher = mysqli_query($conn, "
            UPDATE teachers SET
            full_name='$full_name', ic_number='$ic_number', phone='$phone', email='$email',
            position='$position', hire_date=$hire_date_sql, salary=$salary_sql
            $photo_sql
            $user_sql
            WHERE teacher_id='$id'
        ");

        if (!$updateTeacher) {
            throw new Exception('Failed to update teacher profile: ' . mysqli_error($conn));
        }

        mysqli_commit($conn);
        $_SESSION['success'] = 'Teacher updated successfully.';
        header("Location: teachers.php");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = $e->getMessage();
        header("Location: edit_teacher.php?id=$id");
        exit();
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Edit Teacher</h2>
        <div class="d-flex gap-2">
            <a href="view_teachers.php?id=<?= e($id) ?>" class="btn btn-info">View</a>
            <a href="teachers.php" class="btn btn-secondary">Back to Teachers</a>
        </div>
    </div>

    <?php if(isset($_SESSION['error'])){ ?>
        <div class="alert alert-danger"><?= e($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Current Photo</label><br>
                <?php if(!empty($row['photo'])){ ?><img src="../uploads/<?= e($row['photo']); ?>" width="90" height="90" class="rounded object-fit-cover mb-2"><br><?php } else { ?><span class="text-muted">No photo</span><br><?php } ?>
                <input type="file" name="photo" class="form-control mt-2" accept="image/*">
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" value="<?= e($row['full_name']); ?>" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">IC Number</label><input type="text" name="ic_number" value="<?= e($row['ic_number']); ?>" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" value="<?= e($row['phone']); ?>" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?= e($row['email']); ?>" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">New Password <small class="text-muted">(leave blank to keep current password)</small></label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Position</label><input type="text" name="position" value="<?= e($row['position']); ?>" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Hire Date</label><input type="date" name="hire_date" value="<?= e($row['hire_date']); ?>" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Salary</label><input type="number" step="0.01" name="salary" value="<?= e($row['salary']); ?>" class="form-control"></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update" class="btn btn-success">Update Teacher</button>
            <a href="teachers.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
