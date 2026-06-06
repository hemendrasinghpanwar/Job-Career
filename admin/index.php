<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalContacts = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();

$pageTitle = 'Admin Dashboard';
include '../includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <!-- Narrow sidebar -->
        <div class="col-md-2 mb-4">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>

        <!-- Wide content area -->
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2"><i class="bi bi-speedometer2 me-2" style="color: var(--orange);"></i> Dashboard</h2>
                    <p class="text-muted">Welcome to the MySBA administration area. Manage users, jobs, categories, contacts, and settings.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-6">
                    <div class="dashboard-card text-center p-3">
                        <i class="bi bi-people fs-1" style="color: var(--orange);"></i>
                        <h3><?php echo $totalUsers; ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="dashboard-card text-center p-3">
                        <i class="bi bi-briefcase fs-1" style="color: var(--green);"></i>
                        <h3><?php echo $totalJobs; ?></h3>
                        <p>Total Jobs</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="dashboard-card text-center p-3">
                        <i class="bi bi-tags fs-1" style="color: var(--orange);"></i>
                        <h3><?php echo $totalCategories; ?></h3>
                        <p>Categories</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="dashboard-card text-center p-3">
                        <i class="bi bi-envelope fs-1" style="color: var(--green);"></i>
                        <h3><?php echo $totalContacts; ?></h3>
                        <p>Unread Messages</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>