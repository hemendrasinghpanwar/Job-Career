<?php
require_once 'config/database.php';
$pageTitle = 'Job Seeker Portal - Find Your Dream Job';
include 'includes/header.php';

// Get statistics for seeker dashboard
$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs WHERE is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE())")->fetchColumn();
$topCategories = $pdo->query("SELECT c.name, c.icon, COUNT(j.id) as job_count FROM categories c LEFT JOIN jobs j ON c.id = j.category_id AND j.is_active = 1 GROUP BY c.id ORDER BY job_count DESC LIMIT 6")->fetchAll();

// Get recent jobs
$recentJobs = $pdo->prepare("SELECT j.*, c.name as category_name FROM jobs j LEFT JOIN categories c ON j.category_id = c.id WHERE j.is_active = 1 AND (j.expires_at IS NULL OR j.expires_at >= CURDATE()) ORDER BY j.created_at DESC LIMIT 9");
$recentJobs->execute();
?>

<!-- Hero Section for Job Seekers -->
<section class="hero-section mt-5" style="background: linear-gradient(145deg, #ffffff 0%, #e8f5e9 100%);">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3"><i class="bi bi-person-badge mt-5"></i> For Job Seekers</div>
                <h1 class="hero-title mb-3">Find Your <span style="color: var(--orange);">Dream Job</span> Today</h1>
                <p class="text-secondary mb-4">Browse thousands of verified jobs, apply with one click, and track your applications. Connect directly with top employers.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#jobListings" class="btn btn-orange rounded-pill px-5 py-3"><i class="bi bi-search"></i> Browse Jobs</a>
                    <?php if(!isLoggedIn()): ?>
                        <a href="register.php?role=job_seeker" class="btn btn-outline-orange rounded-pill px-5 py-3"><i class="bi bi-person-plus"></i> Create Free Account</a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn btn-outline-orange rounded-pill px-5 py-3"><i class="bi bi-speedometer2"></i> Go to Dashboard</a>
                    <?php endif; ?>
                </div>
                <div class="row mt-5 g-3 text-center text-md-start">
                    <div class="col-4"><div class="stat-number"><?php echo number_format($totalJobs); ?></div><small>Live Jobs</small></div>
                    <div class="col-4"><div class="stat-number">1,500+</div><small>Companies Hiring</small></div>
                    <div class="col-4"><div class="stat-number">50k+</div><small>Successful Placements</small></div>
                </div>
            </div>
            <div class="col-lg-5 mt-5 text-center">
                <img src="assets/images/STUDENTS.jpg" alt="Job Seeker" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="container my-5">
    <div class="text-center mb-5">
        <h2 class="display-6 fw-bold">How It <span style="color: var(--orange);">Works</span></h2>
        <p class="text-secondary">Simple steps to start your career journey</p>
    </div>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="bi bi-person-plus fs-1" style="color: var(--orange);"></i></div>
                <h5>1. Create Account</h5>
                <p class="small text-muted">Sign up in 30 seconds</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="bi bi-file-text fs-1" style="color: var(--green);"></i></div>
                <h5>2. Build Profile</h5>
                <p class="small text-muted">Add your resume & skills</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="bi bi-search fs-1" style="color: var(--orange);"></i></div>
                <h5>3. Find Jobs</h5>
                <p class="small text-muted">Search & filter opportunities</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card text-center p-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"><i class="bi bi-send fs-1" style="color: var(--green);"></i></div>
                <h5>4. Apply & Get Hired</h5>
                <p class="small text-muted">Submit applications instantly</p>
            </div>
        </div>
    </div>
</section>

<!-- Top Categories -->
<section class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Popular <span style="color: var(--orange);">Job Categories</span></h2>
    </div>
    <div class="row g-4">
        <?php foreach($topCategories as $cat): ?>
        <div class="col-md-2 col-4">
            <div class="category-card text-center p-3" onclick="location.href='jobs.php?category=<?php echo isset($cat['id']) ? $cat['id'] : 0; ?>'">
                <div class="category-icon mx-auto"><i class="bi <?php echo $cat['icon']; ?>"></i></div>
                <h6 class="mt-2 mb-0 small"><?php echo htmlspecialchars($cat['name']); ?></h6>
                <small class="text-muted"><?php echo $cat['job_count']; ?> jobs</small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Job Listings Section -->
<section id="jobListings" class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-bold">🔥 Latest <span style="color: var(--orange);">Job Openings</span></h2><p class="text-muted">New opportunities added daily</p></div>
        <a href="jobs.php" class="btn btn-outline-orange rounded-pill">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php while($job = $recentJobs->fetch()): ?>
        <div class="col-md-6 col-lg-4">
            <div class="job-card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="company-logo-placeholder"><i class="bi bi-building"></i></div>
                    <span class="badge bg-light text-dark"><?php echo str_replace('-', ' ', $job['job_type']); ?></span>
                </div>
                <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($job['title']); ?></h5>
                <div class="text-muted small mb-2"><i class="bi bi-building"></i> <?php echo htmlspecialchars($job['company']); ?> • <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?></div>
                <div class="mb-2"><span class="badge bg-success bg-opacity-10 text-success">💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?></span></div>
                <p class="small text-muted mb-3"><?php echo htmlspecialchars(substr($job['description'], 0, 100)) . '...'; ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted"><i class="bi bi-clock"></i> Posted <?php echo timeAgo($job['created_at']); ?></small>
                    <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-orange rounded-pill">Apply Now</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<div class="row g-0 my-5">
    <!-- Job Search Tips Column -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 tips-card">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-lightbulb-fill me-2" style="color: var(--orange);"></i> Job Search Tips</h4>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-check-circle-fill me-2 mt-1" style="color: var(--green); flex-shrink: 0;"></i>
                        <span>Keep your profile updated with latest skills and experience</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-clock-history me-2 mt-1" style="color: var(--orange); flex-shrink: 0;"></i>
                        <span>Apply within 24 hours of job posting for better chances</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-file-earmark-text me-2 mt-1" style="color: var(--green); flex-shrink: 0;"></i>
                        <span>Customize your resume for each job application</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-chat-dots me-2 mt-1" style="color: var(--orange); flex-shrink: 0;"></i>
                        <span>Follow up with employers after applying (within 5–7 days)</span>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="bi bi-graph-up me-2 mt-1" style="color: var(--green); flex-shrink: 0;"></i>
                        <span>Build your network on LinkedIn and mention your job search</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Job Alerts Column -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 alerts-card">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-bell-fill me-2" style="color: var(--orange);"></i> Get Job Alerts</h4>
                <p class="text-muted mb-3">Receive latest jobs directly in your inbox. Never miss an opportunity.</p>
                <form method="POST" action="job_alerts.php" class="mt-2">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-pill" placeholder="" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Preferred Category</label>
                            <select name="category" class="form-select rounded-pill">
                                <option value="">All Categories</option>
                                <?php
                                // Ensure $pdo is available (if this code is inside a PHP file that includes config)
                                if(isset($pdo)) {
                                    $categories = $pdo->query("SELECT id, name FROM categories ORDER BY name");
                                    foreach($categories as $cat) {
                                        echo '<option value="' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</option>';
                                    }
                                } else {
                                    // Fallback in case $pdo is not defined (should not happen on normal pages)
                                    echo '<option value="">Loading categories...</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold">Location</label>
                            <input type="text" name="location" class="form-control rounded-pill" placeholder="e.g., Mumbai, Remote">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Frequency</label>
                        <select name="frequency" class="form-select rounded-pill">
                            <option value="daily">Daily (every morning)</option>
                            <option value="weekly">Weekly (every Monday)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-orange w-100 rounded-pill">
                        <i class="bi bi-envelope-paper"></i> Subscribe to Alerts
                    </button>
                </form>
                <p class="small text-muted mt-3 mb-0">
                    <i class="bi bi-shield-check"></i> We respect your privacy. Unsubscribe anytime.
                </p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>