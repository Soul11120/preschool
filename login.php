<?php
session_start();
include 'config/database.php';

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $password_input = $_POST['password'] ?? '';
    $selected_role = $_POST['role'] ?? '';
    $allowed_roles = ['admin', 'teacher'];

    if(!in_array($selected_role, $allowed_roles, true)){
        $error = "Please select a valid role";
    } else {
        $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");

        if($query && mysqli_num_rows($query)>0)
        {
            $user = mysqli_fetch_assoc($query);
            $stored_password = $user['password'] ?? '';

            $password_ok = password_verify($password_input, $stored_password)
                || hash_equals((string)$stored_password, md5($password_input));

            if($password_ok && $user['role'] === $selected_role)
            {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                if($user['role']=="admin"){
                    header("Location: admin/dashboard.php");
                } elseif($user['role']=="teacher"){
                    header("Location: teacher/dashboard.php");
                }
                exit();
            }
        }

        $error = "Invalid email, password, or selected role";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Preschool Login</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
html, body {
    min-height:100%;
}
body {
    margin:0;
    font-family:Poppins, sans-serif;
    min-height:100vh;
    background: linear-gradient(-45deg,#4f46e5,#06b6d4,#22c55e,#8b5cf6);
    background-size:400% 400%;
    animation: gradientBG 12s ease infinite;
    display:flex;
    flex-direction:column;
    color:white;
}

@keyframes gradientBG {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

.main-content{
    flex:1;
    position:relative;
}

.bg-shapes div {
    position:absolute;
    width:60px;
    height:60px;
    background:rgba(255,255,255,0.15);
    border-radius:50%;
    animation: float 10s infinite;
}

.bg-shapes div:nth-child(1){left:10%;top:20%;}
.bg-shapes div:nth-child(2){left:70%;top:10%;}
.bg-shapes div:nth-child(3){left:40%;top:70%;}
.bg-shapes div:nth-child(4){left:80%;top:60%;}

@keyframes float {
    0%{transform:translateY(0);}
    50%{transform:translateY(-40px);}
    100%{transform:translateY(0);}
}

.login-wrapper{
    min-height:calc(100vh - 70px);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px 15px;
    position:relative;
    z-index:1;
}

.login-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius:20px;
    padding:30px;
    width:370px;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.login-logo{
    display:block;
    width:110px;
    max-width:100%;
    margin:0 auto 15px;
    border-radius:14px;
    background:rgba(255,255,255,0.9);
    padding:8px;
}

input, select {
    border-radius:10px !important;
}

.btn-login {
    background:#111827;
    color:white;
    border:none;
    border-radius:10px;
}

.btn-login:hover {
    background:#0b1220;
    color:white;
    transform: translateY(-1px);
    box-shadow: 0 0 10px rgba(255,255,255,0.28), 0 0 20px rgba(59,130,246,0.24), 0 8px 18px rgba(0,0,0,0.18);
}

button,
.btn {
    transition: transform .2s ease, box-shadow .25s ease, filter .25s ease;
}

.page-footer{
    text-align:center;
    padding:14px 20px;
    background:linear-gradient(135deg, rgba(255,255,255,0.34) 0%, rgba(255,255,255,0.18) 24%, rgba(210,235,255,0.20) 52%, rgba(255,255,255,0.28) 76%, rgba(255,255,255,0.20) 100%);
    backdrop-filter: blur(16px) saturate(160%);
    -webkit-backdrop-filter: blur(16px) saturate(160%);
    color:#ffffff;
    font-size:14px;
    border-top:1px solid rgba(255,255,255,0.34);
    position:relative;
    z-index:1;
    margin-top:auto;
    overflow:hidden;
    text-shadow: 0 1px 2px rgba(15,23,42,0.28);
    box-shadow: 0 -8px 18px rgba(15,23,42,0.12), inset 0 1px 0 rgba(255,255,255,0.32);
}

.page-footer::before{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    background:linear-gradient(115deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.20) 18%, rgba(255,255,255,0.34) 32%, rgba(255,255,255,0.10) 46%, rgba(255,255,255,0.22) 60%, rgba(255,255,255,0) 82%);
    opacity:0.95;
}

.page-footer > *{
    position:relative;
    z-index:1;
}
</style>
</head>

<body>
<div class="main-content">
    <div class="bg-shapes">
        <div></div><div></div><div></div><div></div>
    </div>

    <div class="login-wrapper">
        <div class="login-card">
            <img src="assets/img/riang-ria-logo.png" alt="Riang Ria Playschool Logo" class="login-logo">
            <h3 class="text-center mb-3">PRESCHOOL LOGIN</h3>

            <?php if(isset($error)) echo "<div class='alert alert-warning'>$error</div>"; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="admin" <?= (($_POST['role'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="teacher" <?= (($_POST['role'] ?? '') === 'teacher') ? 'selected' : '' ?>>Teacher</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button name="login" class="btn btn-login w-100">Login</button>
            </form>
        </div>
    </div>
</div>

<footer class="page-footer">
    Copyright &copy; 2026 UITM All Right Reserved
</footer>

</body>
</html>
