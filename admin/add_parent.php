<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

if(isset($_POST['save']))
{
    $full_name = esc($conn, post_value('full_name'));
    $phone = esc($conn, post_value('phone'));
    $email = esc($conn, post_value('email'));
    $password = md5(post_value('password'));
    $occupation = esc($conn, post_value('occupation'));
    $address = esc($conn, post_value('address'));
    $emergency_contact = esc($conn, post_value('emergency_contact'));

    mysqli_query($conn,"
        INSERT INTO users (full_name, email, phone, password, role, status)
        VALUES ('$full_name', '$email', '$phone', '$password', 'parent', 'active')
    ");
    $user_id = mysqli_insert_id($conn);

    mysqli_query($conn,"
        INSERT INTO parents (user_id, full_name, phone, email, occupation, address, emergency_contact)
        VALUES ('$user_id', '$full_name', '$phone', '$email', '$occupation', '$address', '$emergency_contact')
    ");

    header("Location: parents.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Add Parent</h2>
        <a href="parents.php" class="btn btn-secondary">Back to Parents</a>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Phone Number</label><input type="text" name="phone" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Occupation</label><input type="text" name="occupation" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Emergency Contact</label><input type="text" name="emergency_contact" class="form-control"></div>
            <div class="col-md-12 mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="3"></textarea></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="save" class="btn btn-success">Save Parent</button>
            <a href="parents.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
