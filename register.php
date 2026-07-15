<?php
session_start();
include 'config/database.php';

function clean_input($conn, $value) {
    return mysqli_real_escape_string($conn, trim($value ?? ''));
}

if (isset($_POST['register'])) {
    $full_name = clean_input($conn, $_POST['full_name'] ?? '');
    $ic_number = clean_input($conn, $_POST['ic_number'] ?? '');
    $phone = clean_input($conn, $_POST['phone'] ?? '');
    $email = clean_input($conn, $_POST['email'] ?? '');
    $position = clean_input($conn, $_POST['position'] ?? 'Teacher');
    $hire_date_raw = trim($_POST['hire_date'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || $email === '' || $password === '' || $confirm_password === '') {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'Password and confirm password do not match.';
    } else {
        $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email' LIMIT 1");

        if ($check && mysqli_num_rows($check) > 0) {
            $error = 'This email is already registered. Please use another email.';
        } else {
            $hire_date = $hire_date_raw !== '' ? "'" . clean_input($conn, $hire_date_raw) . "'" : 'NULL';
            $hashed_password = clean_input($conn, password_hash($password, PASSWORD_DEFAULT));

            mysqli_begin_transaction($conn);

            try {
                $insert_user = mysqli_query($conn, "
                    INSERT INTO users (full_name, email, phone, password, role, status)
                    VALUES ('$full_name', '$email', '$phone', '$hashed_password', 'teacher', 'active')
                ");

                if (!$insert_user) {
                    throw new Exception('Failed to create login account: ' . mysqli_error($conn));
                }

                $user_id = mysqli_insert_id($conn);

                $insert_teacher = mysqli_query($conn, "
                    INSERT INTO teachers (user_id, full_name, ic_number, phone, email, position, hire_date)
                    VALUES ('$user_id', '$full_name', '$ic_number', '$phone', '$email', '$position', $hire_date)
                ");

                if (!$insert_teacher) {
                    throw new Exception('Failed to create teacher profile: ' . mysqli_error($conn));
                }

                mysqli_commit($conn);
                $_SESSION['success'] = 'Teacher account registered successfully. Please login.';
                header('Location: login.php');
                exit();
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $error = $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    margin:0;
    font-family: Poppins;
    min-height:100vh;
    background: linear-gradient(-45deg,#4f46e5,#06b6d4,#22c55e,#8b5cf6);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
}

@keyframes gradientBG {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.register-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius:20px;
    padding:30px;
    width:520px;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

input {
    border-radius:10px !important;
}

.btn-register {
    background:#111827;
    color:white;
    border:none;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center py-4" style="min-height:100vh;">

<div class="register-card">

<h3 class="text-center mb-3">👩‍🏫 Teacher Registration</h3>

<?php if(isset($error)) echo "<div class='alert alert-warning'>" . htmlspecialchars($error) . "</div>"; ?>

<form method="POST">

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Full Name <span class="text-warning">*</span></label>
        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>IC Number</label>
        <input type="text" name="ic_number" class="form-control" value="<?= htmlspecialchars($_POST['ic_number'] ?? '') ?>">
    </div>

    <div class="col-md-6 mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
    </div>

    <div class="col-md-6 mb-3">
        <label>Email <span class="text-warning">*</span></label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Position</label>
        <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($_POST['position'] ?? 'Teacher') ?>">
    </div>

    <div class="col-md-6 mb-3">
        <label>Hire Date</label>
        <input type="date" name="hire_date" class="form-control" value="<?= htmlspecialchars($_POST['hire_date'] ?? '') ?>">
    </div>

    <div class="col-md-6 mb-3">
        <label>Password <span class="text-warning">*</span></label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Confirm Password <span class="text-warning">*</span></label>
        <input type="password" name="confirm_password" class="form-control" required>
    </div>
</div>

<button name="register" class="btn btn-register w-100">Register</button>

<div class="text-center mt-3">
    <span>Already have an account?</span><br>
    <a href="login.php" class="text-white fw-semibold">Back to Login</a>
</div>

</form>

</div>

</div>

</body>
</html>
