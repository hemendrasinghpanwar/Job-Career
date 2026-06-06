<?php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

// Toggle job active status (GET)
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare("UPDATE jobs SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    showAlert("Job status toggled.", "success");
    redirect('jobs.php');
}

// Delete job (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_job'])) {
    $id = (int)$_POST['job_id'];
    $pdo->prepare("DELETE FROM jobs WHERE id = ?")->execute([$id]);
    showAlert("Job deleted successfully.", "success");
    redirect('jobs.php');
}

// Fetch all jobs with employer and category info
$jobs = $pdo->query("
    SELECT j.*, u.name as employer, c.name as category
    FROM jobs j
    LEFT JOIN users u ON j.posted_by = u.id
    LEFT JOIN categories c ON j.category_id = c.id
    ORDER BY j.created_at DESC
")->fetchAll();

$pageTitle = 'Manage Jobs';
include '../includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <div class="col-md-2 mb-4">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>

        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2">
                        <i class="bi bi-briefcase me-2" style="color: var(--orange);"></i>
                        Manage Jobs
                    </h2>
                    <p class="text-muted">
                        View, edit, toggle active status, or delete job postings.
                        Use the toggle button to hide/unhide jobs from the frontend.
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Employer</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($jobs)): ?>
                            <tr>
                                <td colspan="7" class="text-center">
                                    No jobs found.
                                    <?php if (isAdmin()): ?>
                                        <a href="../post_job.php">Post a job</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($jobs as $job): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                    <tr>
                                        <td><?php echo $job['id']; ?></td>
                                        <td><?php echo htmlspecialchars($job['title']); ?></td>
                                        <td><?php echo htmlspecialchars($job['company']); ?></td>
                                        <td><?php echo htmlspecialchars($job['employer']); ?></td>
                                        <td><?php echo htmlspecialchars($job['category'] ?? '-'); ?></td>
                                        <td><?php echo getJobStatusBadge($job['expires_at'], $job['is_active']); ?></td>
                                        <td>
                                            <a href="edit_job.php?id=<?php echo $job['id']; ?>"
                                               class="btn btn-sm btn-outline-warning"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="?toggle=<?php echo $job['id']; ?>"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Toggle Status"
                                               onclick="return confirm('Change status of this job?')">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </a>
                                            <button type="submit"
                                                    name="delete_job"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete"
                                                    onclick="return confirm('Delete this job permanently?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </form>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>