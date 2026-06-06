<?php
require_once 'config/database.php';
$pageTitle = 'Job Provider Portal - Hire Top Talent';
include 'includes/header.php';

// Get statistics for provider dashboard
$totalActiveJobs = $pdo->query("SELECT COUNT(*) FROM jobs WHERE is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE())")->fetchColumn();
$totalEmployers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'job_provider'")->fetchColumn();
$totalApplications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();

// Get recent job postings (if logged in as provider, show their jobs; otherwise show sample)
if(isLoggedIn() && isRole('job_provider')) {
    $myJobs = $pdo->prepare("SELECT j.*, COUNT(a.id) as app_count FROM jobs j LEFT JOIN applications a ON j.id = a.job_id WHERE j.posted_by = ? GROUP BY j.id ORDER BY j.created_at DESC LIMIT 5");
    $myJobs->execute([$_SESSION['user_id']]);
    $hasMyJobs = true;
} else {
    $sampleJobs = $pdo->query("SELECT j.*, u.name as employer FROM jobs j JOIN users u ON j.posted_by = u.id WHERE j.is_active = 1 LIMIT 5");
    $hasMyJobs = false;
}

?>

<!-- Hero Section for Job Providers -->
<section class="hero-section" style="background: linear-gradient(145deg, #ffffff 0%, #fff0e6 100%);">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3"><i class="bi bi-building"></i> For Employers & Recruiters</div>
                <h1 class="hero-title mb-3">Hire the <span style="color: var(--green);">Best Talent</span> Faster</h1>
                <p class="text-secondary mb-4">Post jobs, manage applications, and find the perfect candidates for your team. Join thousands of successful employers.</p>
                <div class="d-flex flex-wrap gap-3">
                    <?php if(isLoggedIn() && isRole('job_provider')): ?>
                        <a href="post_job.php" class="btn btn-green rounded-pill px-5 py-3"><i class="bi bi-plus-circle"></i> Post a New Job</a>
                        <a href="my_jobs.php" class="btn btn-outline-orange rounded-pill px-5 py-3"><i class="bi bi-briefcase"></i> Manage Jobs</a>
                    <?php else: ?>
                        <a href="register.php?role=job_provider" class="btn btn-green rounded-pill px-5 py-3"><i class="bi bi-building-add"></i> Register as Employer</a>
                        <a href="login.php" class="btn btn-outline-orange rounded-pill px-5 py-3"><i class="bi bi-box-arrow-in-right"></i> Employer Login</a>
                    <?php endif; ?>
                </div>
                <div class="row mt-5 g-3 text-center text-md-start">
                    <div class="col-4"><div class="stat-number"><?php echo number_format($totalActiveJobs); ?></div><small>Active Jobs</small></div>
                    <div class="col-4"><div class="stat-number"><?php echo number_format($totalEmployers); ?></div><small>Registered Employers</small></div>
                    <div class="col-4"><div class="stat-number"><?php echo number_format($totalApplications); ?></div><small>Applications Processed</small></div>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <img src="assets/images/1.jpg" alt="Job Provider" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Why Post with MySBA -->
<section class="container my-5">
    <div class="text-center mb-5">
        <h2 class="display-6 fw-bold">Why <span style="color: var(--green);">Post Jobs</span> with MySBA?</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <i class="bi bi-people fs-1" style="color: var(--orange);"></i>
                <h5 class="mt-3">2.5L+ Job Seekers</h5>
                <p class="small text-muted">Access to India's largest talent pool</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <i class="bi bi-graph-up fs-1" style="color: var(--green);"></i>
                <h5 class="mt-3">90% Fill Rate</h5>
                <p class="small text-muted">Most jobs get quality applicants</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <i class="bi bi-clock-history fs-1" style="color: var(--orange);"></i>
                <h5 class="mt-3">24hr Response</h5>
                <p class="small text-muted">Average time to first application</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <i class="bi bi-cash-stack fs-1" style="color: var(--green);"></i>
                <h5 class="mt-3">100% Free</h5>
                <p class="small text-muted">No hidden charges, ever</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works for Employers -->
<section class="container my-5">
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <h2 class="fw-bold">Simple <span style="color: var(--orange);">Hiring Process</span></h2>
            <div class="mt-4">
                <div class="d-flex mb-4">
                    <div class="rounded-circle bg-orange bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="min-width: 50px; height: 50px;"><span class="fw-bold fs-4" style="color: var(--orange);">1</span></div>
                    <div><h5 class="mb-1">Create Account</h5><p class="text-muted small">Sign up as Job Provider in 2 minutes</p></div>
                </div>
                <div class="d-flex mb-4">
                    <div class="rounded-circle bg-green bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="min-width: 50px; height: 50px;"><span class="fw-bold fs-4" style="color: var(--green);">2</span></div>
                    <div><h5 class="mb-1">Post Job Opening</h5><p class="text-muted small">Fill job details, requirements, and benefits</p></div>
                </div>
                <div class="d-flex mb-4">
                    <div class="rounded-circle bg-orange bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="min-width: 50px; height: 50px;"><span class="fw-bold fs-4" style="color: var(--orange);">3</span></div>
                    <div><h5 class="mb-1">Receive Applications</h5><p class="text-muted small">Get notified when candidates apply</p></div>
                </div>
                <div class="d-flex">
                    <div class="rounded-circle bg-green bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="min-width: 50px; height: 50px;"><span class="fw-bold fs-4" style="color: var(--green);">4</span></div>
                    <div><h5 class="mb-1">Review & Hire</h5><p class="text-muted small">Shortlist, contact, and hire the best talent</p></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <img src="assets/images/hire.jpg" class="img-fluid rounded-4 shadow">
        </div>
    </div>
</section>

<!-- Recent Job Postings (Sample or Employer's Jobs) -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-bold">📋 Recent <span style="color: var(--orange);">Job Postings</span></h2><p class="text-muted">See what employers are hiring for</p></div>
        <?php if(isLoggedIn() && isRole('job_provider')): ?>
            <a href="post_job.php" class="btn btn-green rounded-pill"><i class="bi bi-plus-circle"></i> Post New Job</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>Job Title</th><th>Company</th><th>Location</th><th>Posted</th><th>Applications</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php if($hasMyJobs): ?>
                    <?php while($job = $myJobs->fetch()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($job['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($job['company']); ?></td>
                        <td><?php echo htmlspecialchars($job['location']); ?></td>
                        <td><?php echo date('d M Y', strtotime($job['created_at'])); ?></td>
                        <td><a href="applicants.php?job_id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-info rounded-pill"><?php echo $job['app_count']; ?> applicants</a></td>
                        <td><a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-warning rounded-pill"><i class="bi bi-pencil"></i></a></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <?php while($job = $sampleJobs->fetch()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($job['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($job['company']); ?></td>
                        <td><?php echo htmlspecialchars($job['location']); ?></td>
                        <td><?php echo date('d M Y', strtotime($job['created_at'])); ?></td>
                        <td><span class="badge bg-secondary">Login to view</span></td>
                        <td><a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-orange rounded-pill">View</a></td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if(!$hasMyJobs): ?>
        <div class="text-center mt-4">
            <a href="register.php?role=job_provider" class="btn btn-green rounded-pill px-4">Register to Post Jobs</a>
        </div>
    <?php endif; ?>
</section>

<!-- Resources for Employers -->
<section class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-card p-4">
                <i class="bi bi-file-text fs-2" style="color: var(--orange);"></i>
                <h5 class="mt-2">Job Posting Tips</h5>
                <p class="small text-muted">Learn how to write effective job descriptions that attract top talent.</p>
                <a href="blog_post.php?id=1" class="text-decoration-none">Read More →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4">
                <i class="bi bi-people fs-2" style="color: var(--green);"></i>
                <h5 class="mt-2">Interview Guides</h5>
                <p class="small text-muted">Best practices for conducting interviews and evaluating candidates.</p>
                <a href="blog_post.php?id=2" class="text-decoration-none">Read More →</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card p-4">
                <i class="bi bi-headset fs-2" style="color: var(--orange);"></i>
                <h5 class="mt-2">Employer Support</h5>
                <p class="small text-muted">24/7 assistance for all your hiring needs.</p>
                <a href="contact.php" class="text-decoration-none">Contact Support →</a>
            </div>
        </div>
    </div>
</section>


<?php include 'includes/footer.php'; ?>