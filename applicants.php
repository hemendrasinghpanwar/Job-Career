<?php
require_once 'config/database.php';

// Only job providers can view applicants
if(!isLoggedIn() || !isRole('job_provider')) {
    showAlert("Access denied.", "danger");
    redirect('login.php');
}

$job_id = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
if(!$job_id) {
    showAlert("Invalid job.", "danger");
    redirect('my_jobs.php');
}

// Verify that this job belongs to the logged-in provider
$stmt = $pdo->prepare("SELECT title FROM jobs WHERE id = ? AND posted_by = ?");
$stmt->execute([$job_id, $_SESSION['user_id']]);
$job = $stmt->fetch();
if(!$job) {
    showAlert("You don't have permission to view applicants for this job.", "danger");
    redirect('my_jobs.php');
}

// Fetch all applicants for this job
$applicants = $pdo->prepare("
    SELECT a.*, u.name, u.email, u.phone 
    FROM applications a 
    JOIN users u ON a.seeker_id = u.id 
    WHERE a.job_id = ? 
    ORDER BY a.applied_at DESC
");
$applicants->execute([$job_id]);

$pageTitle = 'Applicants for ' . htmlspecialchars($job['title']);
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Applicants for: <?php echo htmlspecialchars($job['title']); ?></h1>
        <a href="my_jobs.php" class="btn btn-secondary rounded-pill"><i class="bi bi-arrow-left"></i> Back to My Jobs</a>
    </div>

    <?php if($applicants->rowCount() == 0): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-inbox fs-1 d-block"></i>
            <p>No applicants have applied for this job yet.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php while($app = $applicants->fetch()): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5><?php echo htmlspecialchars($app['name']); ?></h5>
                                <p class="text-muted small mb-1"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($app['email']); ?></p>
                                <p class="text-muted small"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($app['phone'] ?: 'Not provided'); ?></p>
                            </div>
                            <span class="badge bg-secondary"><?php echo date('d M Y', strtotime($app['applied_at'])); ?></span>
                        </div>

                        <?php if($app['cover_letter']): ?>
                            <div class="mt-2">
                                <strong>Cover Letter:</strong>
                                <p class="small bg-light p-2 rounded"><?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3 d-flex gap-2 align-items-center flex-wrap">
                            <?php if($app['resume_path']): ?>
                                <a href="download_resume.php?file=<?php echo urlencode($app['resume_path']); ?>&app_id=<?php echo $app['id']; ?>" 
                                   class="btn btn-sm btn-outline-info rounded-pill" target="_blank">
                                    <i class="bi bi-file-earmark-pdf"></i> View Resume
                                </a>
                            <?php else: ?>
                                <span class="text-muted small"><i class="bi bi-file-earmark-x"></i> No resume uploaded</span>
                            <?php endif; ?>
                        </div>

                        <!-- Optional: Update application status -->
                        <hr>
                        <form method="POST" action="update_application_status.php" class="mt-2">
                            <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                            <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                            <div class="row g-2">
                                <div class="col-8">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="pending" <?php echo $app['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="reviewed" <?php echo $app['status'] == 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                        <option value="shortlisted" <?php echo $app['status'] == 'shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>
                                        <option value="rejected" <?php echo $app['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                        <option value="hired" <?php echo $app['status'] == 'hired' ? 'selected' : ''; ?>>Hired</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-sm btn-orange w-100 rounded-pill">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>