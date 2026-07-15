<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$id = (int)($_GET['id'] ?? 0);
$result = mysqli_query($conn,"SELECT * FROM parents WHERE parent_id='$id'");
$row = mysqli_fetch_assoc($result);
if(!$row){ header("Location: parents.php"); exit(); }

if(isset($_POST['update']))
{
    $full_name = esc($conn, post_value('full_name'));
    $phone = esc($conn, post_value('phone'));
    $email = esc($conn, post_value('email'));
    $occupation = esc($conn, post_value('occupation'));
    $address = esc($conn, post_value('address'));
    $emergency_contact = esc($conn, post_value('emergency_contact'));

    mysqli_query($conn,"
        UPDATE parents SET
        full_name='$full_name', phone='$phone', email='$email', occupation='$occupation',
        address='$address', emergency_contact='$emergency_contact'
        WHERE parent_id='$id'
    ");

    if(!empty($row['user_id'])){
        $user_id = (int)$row['user_id'];
        mysqli_query($conn,"UPDATE users SET full_name='$full_name', email='$email', phone='$phone' WHERE user_id='$user_id'");
    }

    header("Location: parents.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Edit Parent</h2>
        <div class="d-flex gap-2">
            <a href="view_parents.php?id=<?= e($id) ?>" class="btn btn-info">View</a>
            <a href="parents.php" class="btn btn-secondary">Back to Parents</a>
        </div>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" value="<?= e($row['full_name']); ?>" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Phone Number</label><input type="text" name="phone" value="<?= e($row['phone']); ?>" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?= e($row['email']); ?>" class="form-control" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Occupation</label><input type="text" name="occupation" value="<?= e($row['occupation']); ?>" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Emergency Contact</label><input type="text" name="emergency_contact" value="<?= e($row['emergency_contact']); ?>" class="form-control"></div>
            <div class="col-md-12 mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="3"><?= e($row['address']); ?></textarea></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update" class="btn btn-success">Update Parent</button>
            <a href="parents.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
