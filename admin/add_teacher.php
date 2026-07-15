<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

function teacher_upload_photo($fieldName = 'photo') {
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

if(isset($_POST['save']))
{
    $full_name = esc($conn, post_value('full_name'));
    $ic_number = esc($conn, post_value('ic_number'));
    $phone = esc($conn, post_value('phone'));
    $email = esc($conn, post_value('email'));
    $position = esc($conn, post_value('position'));
    $hire_date_value = post_value('hire_date');
    $salary_value = post_value('salary');
    $password_raw = post_value('password');

    if ($full_name === '' || $email === '' || $password_raw === '') {
        $_SESSION['error'] = 'Full name, email and password are required.';
        header('Location: add_teacher.php');
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address.';
        header('Location: add_teacher.php');
        exit();
    }

    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email' LIMIT 1");
    if (!$check) {
        $_SESSION['error'] = 'Database error: ' . mysqli_error($conn);
        header('Location: add_teacher.php');
        exit();
    }

    if (mysqli_num_rows($check) > 0) {
        $_SESSION['error'] = 'Email already exists. Please use another email.';
        header('Location: add_teacher.php');
        exit();
    }

    $hire_date_sql = $hire_date_value !== '' ? "'" . esc($conn, $hire_date_value) . "'" : "NULL";
    $salary_sql = ($salary_value !== '' && is_numeric($salary_value)) ? "'" . esc($conn, $salary_value) . "'" : "NULL";
    $password = esc($conn, password_hash($password_raw, PASSWORD_DEFAULT));

    mysqli_begin_transaction($conn);

    try {
        $photo = teacher_upload_photo('photo');
        $photo = esc($conn, $photo);

        $insertUser = mysqli_query($conn, "
            INSERT INTO users (full_name, email, phone, password, role, status)
            VALUES ('$full_name', '$email', '$phone', '$password', 'teacher', 'active')
        ");

        if (!$insertUser) {
            throw new Exception('Failed to create teacher login: ' . mysqli_error($conn));
        }

        $user_id = mysqli_insert_id($conn);

        $insertTeacher = mysqli_query($conn, "
            INSERT INTO teachers (user_id, photo, full_name, ic_number, phone, email, position, hire_date, salary)
            VALUES ('$user_id', '$photo', '$full_name', '$ic_number', '$phone', '$email', '$position', $hire_date_sql, $salary_sql)
        ");

        if (!$insertTeacher) {
            throw new Exception('Failed to create teacher profile: ' . mysqli_error($conn));
        }

        mysqli_commit($conn);
        $_SESSION['success'] = 'Teacher added successfully. The teacher can now log in using the email and password entered.';
        header('Location: teachers.php');
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['error'] = $e->getMessage();
        header('Location: add_teacher.php');
        exit();
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Add Teacher</h2>
        <a href="teachers.php" class="btn btn-secondary">Back to Teachers</a>
    </div>

    <?php if(isset($_SESSION['success'])){ ?>
        <div class="alert alert-success"><?= e($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php } ?>
    <?php if(isset($_SESSION['error'])){ ?>
        <div class="alert alert-danger"><?= e($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">IC Number</label>
                <input type="text" name="ic_number" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Position</label>
                <input type="text" name="position" class="form-control" placeholder="e.g. English Teacher">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Hire Date</label>
                <input type="date" name="hire_date" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Salary</label>
                <input type="number" step="0.01" name="salary" class="form-control" placeholder="0.00">
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="save" class="btn btn-success">Save Teacher</button>
            <a href="teachers.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
