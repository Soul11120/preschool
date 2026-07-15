<?php
include '../includes/session.php';
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container mt-4">
    <div class="p-4 bg-light rounded shadow-sm mb-4">
        <h2>👨‍👩‍👧 Parent Dashboard</h2>
        <p>Welcome, <strong><?= $_SESSION['name']; ?></strong></p>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card shadow h-100 dashboard-card" style="cursor:pointer;" onclick="window.location='child.php'">
                <div class="card-body text-center">
                    <h1>👶</h1>
                    <h5>My Child</h5>
                    <p>View Child Profile</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow h-100 dashboard-card" style="cursor:pointer;" onclick="window.location='attendance.php'">
                <div class="card-body text-center">
                    <h1>📋</h1>
                    <h5>Attendance</h5>
                    <p>View Attendance Record</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow h-100 dashboard-card" style="cursor:pointer;" onclick="window.location='activities.php'">
                <div class="card-body text-center">
                    <h1>🎨</h1>
                    <h5>Activities</h5>
                    <p>View Preschool Activities</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow h-100 dashboard-card" style="cursor:pointer;" onclick="window.location='fees.php'">
                <div class="card-body text-center">
                    <h1>💰</h1>
                    <h5>Fees</h5>
                    <p>View Payment Status</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
