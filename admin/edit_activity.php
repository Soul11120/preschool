<?php
include '../includes/session.php';
include '../config/database.php';
include '_helpers.php';

$id = (int)($_GET['id'] ?? 0);
$result = mysqli_query($conn,"SELECT * FROM activities WHERE activity_id='$id'");
$row = mysqli_fetch_assoc($result);
if(!$row){ header("Location: activities.php"); exit(); }

if(isset($_POST['update']))
{
    $activity_name = esc($conn, post_value('activity_name'));
    $activity_date = esc($conn, post_value('activity_date'));
    $activity_time = esc($conn, post_value('activity_time'));
    $description = esc($conn, post_value('description'));

    mysqli_query($conn,"
        UPDATE activities SET activity_name='$activity_name', activity_date='$activity_date', activity_time='$activity_time', description='$description'
        WHERE activity_id='$id'
    ");

    header("Location: activities.php");
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">Edit Activity</h2>
        <div class="d-flex gap-2">
            <a href="view_activities.php?id=<?= e($id) ?>" class="btn btn-info">View</a>
            <a href="activities.php" class="btn btn-secondary">Back to Activities</a>
        </div>
    </div>

    <form method="POST" class="card p-4">
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Activity Name</label><input type="text" name="activity_name" class="form-control" value="<?= e($row['activity_name']); ?>" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Activity Date</label><input type="date" name="activity_date" class="form-control" value="<?= e($row['activity_date']); ?>" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Activity Time</label><input type="time" name="activity_time" class="form-control" value="<?= e($row['activity_time']); ?>" required></div>
            <div class="col-md-12 mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4" required><?= e($row['description']); ?></textarea></div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update" class="btn btn-success">Update Activity</button>
            <a href="activities.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
