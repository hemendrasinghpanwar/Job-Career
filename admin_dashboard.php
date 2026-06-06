<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied.", "danger");
    redirect('admin_login.php');
}
$pageTitle = 'Admin Dashboard';
include 'includes/header.php';
?>

<div class="container my-5">
    <h1 class="fw-bold mb-4">Admin Dashboard</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="dashboard-card p-4 text-center">
                <i class="bi bi-people fs-1" style="color: var(--orange);"></i>
                <h3><?php echo $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); ?></h3>
                <p>Total Users</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 text-center">
                <i class="bi bi-briefcase fs-1" style="color: var(--green);"></i>
                <h3><?php echo $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn(); ?></h3>
                <p>Total Jobs</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4 text-center">
                <i class="bi bi-envelope fs-1" style="color: var(--orange);"></i>
                <h3><?php echo $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetchColumn(); ?></h3>
                <p>Unread Messages</p>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <a href="logout.php?redirect=admin" class="btn btn-outline-danger rounded-pill">Logout</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>