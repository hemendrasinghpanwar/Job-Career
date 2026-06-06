<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isRole('job_provider')) redirect('login.php');
$jobs = $pdo->prepare("SELECT j.*, (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as app_count FROM jobs j WHERE j.posted_by = ? ORDER BY j.created_at DESC");
$jobs->execute([$_SESSION['user_id']]);
$pageTitle = 'My Jobs';
include 'includes/header.php';
?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">My Jobs</h1>
        <a href="post_job.php" class="btn btn-orange rounded-pill"><i class="bi bi-plus-circle"></i> Post New Job</a>
    </div>
    <?php if($jobs->rowCount() == 0): ?>
        <div class="alert alert-info">You haven't posted any jobs yet. <a href="post_job.php">Post your first job</a></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>ID</th><th>Title</th><th>Company</th><th>Location</th><th>Posted</th><th>Applications</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php while($job = $jobs->fetch()): ?>
                <tr>
                    <td><?php echo $job['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($job['title']); ?></strong></td>
                    <td><?php echo htmlspecialchars($job['company']); ?></td>
                    <td><?php echo htmlspecialchars($job['location']); ?></td>
                    <td><?php echo date('d M Y', strtotime($job['created_at'])); ?></td>
                    <td><a href="applicants.php?job_id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-info rounded-pill"><?php echo $job['app_count']; ?> applicants</a></td>
                    <td><?php echo getJobStatusBadge($job['expires_at'], $job['is_active']); ?></td>
                    <td>
                        <a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-warning rounded-pill"><i class="bi bi-pencil"></i></a>
                        <a href="delete_job.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Delete this job? All applications will be lost.')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>