<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isRole('job_seeker')) redirect('login.php');

$user_id = $_SESSION['user_id'];

// Fetch saved jobs
$stmt = $pdo->prepare("
    SELECT j.*, c.name as category_name 
    FROM saved_jobs s 
    JOIN jobs j ON s.job_id = j.id 
    LEFT JOIN categories c ON j.category_id = c.id 
    WHERE s.user_id = ? AND j.is_active = 1 
    ORDER BY s.saved_at DESC
");
$stmt->execute([$user_id]);
$saved_jobs = $stmt->fetchAll();

$pageTitle = 'My Saved Jobs';
include 'includes/header.php';
?>

<div class="container my-5">
    <h1 class="fw-bold mb-4"><i class="bi bi-bookmark-fill" style="color: var(--orange);"></i> Saved Jobs</h1>
    <?php if(empty($saved_jobs)): ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-inbox fs-1 d-block"></i>
            <p>You haven't saved any jobs yet.</p>
            <a href="jobs.php" class="btn btn-orange rounded-pill">Browse Jobs</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($saved_jobs as $job): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="job-card p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="company-logo-placeholder"><i class="bi bi-building"></i></div>
                            <i class="bi bi-bookmark-fill remove-saved-btn" 
                               data-job-id="<?php echo $job['id']; ?>" 
                               style="cursor:pointer; font-size:1.5rem; color:#F66B28;"></i>
                        </div>
                        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($job['title']); ?></h5>
                        <div class="text-muted small mb-2">
                            <i class="bi bi-building"></i> <?php echo htmlspecialchars($job['company']); ?> • 
                            <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?>
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-success bg-opacity-10 text-success">
                                💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?>
                            </span>
                            <?php if($job['category_name']): ?>
                                <span class="badge bg-info bg-opacity-10 text-info"><?php echo $job['category_name']; ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="small text-muted mb-3"><?php echo htmlspecialchars(substr($job['description'], 0, 100)) . '...'; ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="bi bi-clock"></i> Posted <?php echo timeAgo($job['created_at']); ?></small>
                            <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-orange rounded-pill">View Job</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// Remove saved job directly from this page
document.querySelectorAll('.remove-saved-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const jobId = this.dataset.jobId;
        const card = this.closest('.col-md-6');
        fetch('save_job.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'job_id=' + jobId
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                card.remove();
                // If no jobs left, show empty message
                if(document.querySelectorAll('.col-md-6').length === 0) {
                    location.reload();
                }
                alert('Job removed from saved');
            } else {
                alert(data.message);
            }
        })
        .catch(err => console.error(err));
    });
});
</script>

<?php include 'includes/footer.php'; ?>