<?php
require_once 'config/database.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT j.*, u.name as employer_name, u.email as employer_email, u.phone as employer_phone, c.name as category_name FROM jobs j JOIN users u ON j.posted_by = u.id LEFT JOIN categories c ON j.category_id = c.id WHERE j.id = ? AND j.is_active = 1");
$stmt->execute([$id]);
$job = $stmt->fetch();
if(!$job) { showAlert("Job not found", "danger"); redirect('jobs.php'); }
// Increment views
$pdo->prepare("UPDATE jobs SET views = views + 1 WHERE id = ?")->execute([$id]);
$pageTitle = $job['title'];
include 'includes/header.php';
?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start mb-3"><h1 class="fw-bold"><?php echo htmlspecialchars($job['title']); ?></h1><span class="badge bg-success"><?php echo str_replace('-',' ',$job['job_type']); ?></span></div>
                <div class="mb-3"><i class="bi bi-building"></i> <strong><?php echo htmlspecialchars($job['company']); ?></strong> • <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?> • <i class="bi bi-tag"></i> <?php echo $job['category_name'] ?: 'General'; ?></div>
                <div class="mb-3"><span class="badge bg-info">💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?></span> <span class="badge bg-secondary"><?php echo ucfirst($job['experience_level']); ?> level</span></div>
                <hr><h5>Job Description</h5><p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                <?php if($job['requirements']): ?><h5 class="mt-3">Requirements</h5><p><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p><?php endif; ?>
                <?php if($job['benefits']): ?><h5 class="mt-3">Benefits</h5><p><?php echo nl2br(htmlspecialchars($job['benefits'])); ?></p><?php endif; ?>
                <div class="mt-4 text-muted small"><i class="bi bi-eye"></i> <?php echo $job['views']; ?> views • Posted <?php echo timeAgo($job['created_at']); ?></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5>About the Employer</h5><hr>
                <p><i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($job['employer_name']); ?></p>
                <p><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($job['employer_email']); ?></p>
                <?php if($job['employer_phone']): ?><p><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($job['employer_phone']); ?></p><?php endif; ?>
            </div>
            <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5>Apply for this job</h5>
            <hr>
            <?php if(!isLoggedIn()): ?>
                <div class="text-center">
                    <p class="mb-3">Please log in or register to apply for this job.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-outline-orange rounded-pill px-4">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-orange rounded-pill px-4">
                            <i class="bi bi-person-plus"></i> Register
                        </a>
                    </div>
                </div>
            <?php elseif(isRole('job_seeker')): ?>
                <a href="apply_job.php?id=<?php echo $job['id']; ?>" class="btn btn-orange w-100 rounded-pill">Apply Now</a>
            <?php elseif(isRole('job_provider')): ?>
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle-fill"></i> You are an employer. Switch to job seeker account to apply.
                    <hr>
                    <a href="<?php echo BASE_URL; ?>logout.php?redirect=register&role=job_seeker" class="btn btn-outline-danger rounded-pill w-100" onclick="return confirm('Logout and switch to job seeker?');">
                        <i class="bi bi-arrow-repeat"></i> Switch to Job Seeker
                    </a>
                </div>
            <?php endif; ?>
        </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>