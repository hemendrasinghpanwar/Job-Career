<?php
require_once 'config/database.php';
$pageTitle = 'Home';

// Get statistics
$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs WHERE is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE())")->fetchColumn();
$totalSeekers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'job_seeker'")->fetchColumn();
$totalProviders = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'job_provider'")->fetchColumn();
$totalApplications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();

// Get recent jobs
$recentJobs = $pdo->prepare("SELECT j.*, u.name as employer_name FROM jobs j JOIN users u ON j.posted_by = u.id WHERE j.is_active = 1 AND (j.expires_at IS NULL OR j.expires_at >= CURDATE()) ORDER BY j.created_at DESC LIMIT 6");
$recentJobs->execute();

// Get categories
$categories = $pdo->query("SELECT * FROM categories LIMIT 8")->fetchAll();

include 'includes/header.php';
?>
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-badge mb-3"><i class="bi bi-stars"></i> Aatmanirbhar Bharat Initiative</div>
                <h1 class="hero-title mb-3">Start your <span style="color: var(--orange);">Aatmanirbhar Journey</span> with MySBA Portal Now!</h1>
                <p class="text-secondary mb-4">Bridging opportunity & talent — fair pay, professional growth, meaningful employment across public & private sectors. Join India's fastest growing job community.</p>
                <div class="d-flex flex-wrap gap-3">
                    <?php if(!isLoggedIn()): ?>
                        <a href="jobs.php" class="btn btn-orange rounded-pill px-5 py-3"><i class="bi bi-briefcase"></i> Find Jobs</a>
                        <a href="post_job.php" class="btn btn-outline-orange rounded-pill px-5 py-3"><i class="bi bi-building"></i> Post a Job</a>
                    <?php elseif(isRole('job_seeker')): ?>
                        <a href="jobs.php" class="btn btn-orange rounded-pill px-5 py-3"><i class="bi bi-briefcase"></i> Find Jobs</a>
                        <!-- No "Post a Job" for job seekers -->
                    <?php elseif(isRole('job_provider')): ?>
                        <a href="post_job.php" class="btn btn-orange rounded-pill px-5 py-3"><i class="bi bi-building"></i> Post a Job</a>
                        <!-- No "Find Jobs" for providers -->
                    <?php else: ?>
                        <!-- fallback for admin etc. -->
                        <a href="jobs.php" class="btn btn-orange rounded-pill px-5 py-3">Find Jobs</a>
                        <a href="post_job.php" class="btn btn-outline-orange rounded-pill px-5 py-3">Post a Job</a>
                    <?php endif; ?>
                </div>
                <div class="row mt-5 g-3 text-center text-md-start">
                    <div class="col-3"><div class="stat-number"><?php echo number_format($totalJobs); ?></div><small>Live Jobs</small></div>
                    <div class="col-3"><div class="stat-number"><?php echo number_format($totalSeekers); ?></div><small>Job Seekers</small></div>
                    <div class="col-3"><div class="stat-number"><?php echo number_format($totalProviders); ?></div><small>Employers</small></div>
                    <div class="col-3"><div class="stat-number"><?php echo number_format($totalApplications); ?></div><small>Applications</small></div>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <img src="assets/images/post.jpg" alt="MySBA Illustration" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Portal Selection Section -->
<section class="container my-5">
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden text-center h-100">
                <div class="card-body p-5">
                    <i class="bi bi-person-badge fs-1" style="color: var(--orange);"></i>
                    <h2 class="fw-bold mt-3">For Job Seekers</h2>
                    <p class="text-muted">Find your dream job, apply online, and build your career with top companies.</p>
                    <a href="job_seeker.php" class="btn btn-orange rounded-pill px-4 mt-2">Explore Jobs <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden text-center h-100">
                <div class="card-body p-5">
                    <i class="bi bi-building fs-1" style="color: var(--green);"></i>
                    <h2 class="fw-bold mt-3">For Job Providers</h2>
                    <p class="text-muted">Post jobs, find qualified candidates, and grow your team efficiently.</p>
                    <a href="job_provider.php" class="btn btn-green rounded-pill px-4 mt-2">Post a Job <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Working Reveal Section with Inline Styles & JS -->
<section class="container my-5" id="workingRevealSection">
    <div class="text-center mb-5">
        <span class="hero-badge bg-white shadow-sm"><i class="bi bi-star-fill"></i> Featured Jobs</span>
        <h2 class="display-6 fw-bold mt-2">Trending <span style="color: #F66B28;">Opportunities</span></h2>
        <p class="text-secondary">Most applied jobs this week</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="job-card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="company-logo-placeholder"><i class="bi bi-building"></i></div>
                    <span class="badge bg-light text-dark">Full-Time</span>
                </div>
                <h5 class="fw-bold mb-2">Delivery Executive</h5>
                <div class="text-muted small mb-2"><i class="bi bi-building"></i> SpeedX Logistics • <i class="bi bi-geo-alt"></i> Delhi NCR</div>
                <div class="mb-2"><span class="badge bg-success bg-opacity-10 text-success">💰 ₹18k - ₹25k</span></div>
                <p class="small text-muted mb-3">Valid driving license, own bike preferred. Immediate joining.</p>
                <a href="jobs.php" class="btn btn-sm btn-orange rounded-pill">Apply Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="job-card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="company-logo-placeholder"><i class="bi bi-headset"></i></div>
                    <span class="badge bg-light text-dark">Remote</span>
                </div>
                <h5 class="fw-bold mb-2">Customer Support</h5>
                <div class="text-muted small mb-2"><i class="bi bi-building"></i> TeleSupport India • <i class="bi bi-geo-alt"></i> Remote</div>
                <div class="mb-2"><span class="badge bg-success bg-opacity-10 text-success">💰 ₹20k - ₹28k</span></div>
                <p class="small text-muted mb-3">Excellent communication skills, night shifts available.</p>
                <a href="jobs.php" class="btn btn-sm btn-orange rounded-pill">Apply Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="job-card p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="company-logo-placeholder"><i class="bi bi-briefcase"></i></div>
                    <span class="badge bg-light text-dark">Sales</span>
                </div>
                <h5 class="fw-bold mb-2">Sales Executive</h5>
                <div class="text-muted small mb-2"><i class="bi bi-building"></i> HDFC Bank • <i class="bi bi-geo-alt"></i> Mumbai</div>
                <div class="mb-2"><span class="badge bg-success bg-opacity-10 text-success">💰 ₹25k - ₹35k</span></div>
                <p class="small text-muted mb-3">Field sales experience preferred. Incentives available.</p>
                <a href="jobs.php" class="btn btn-sm btn-orange rounded-pill">Apply Now</a>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="jobs.php" class="btn btn-outline-orange rounded-pill">View All Jobs <i class="bi bi-arrow-right"></i></a>
    </div>
</section>

<!-- Simple Scroll Reveal CSS & JS (inline, works immediately) -->
<style>
    .reveal-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }
    .reveal-on-scroll.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<script>
    // Wait for DOM to load
    document.addEventListener('DOMContentLoaded', function() {
        // Add class to the section we want to animate
        const section = document.getElementById('workingRevealSection');
        if(section) {
            section.classList.add('reveal-on-scroll');
            
            // Check if element is visible on load
            function checkVisibility() {
                const rect = section.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                if(rect.top < windowHeight - 100) {
                    section.classList.add('visible');
                }
            }
            
            // Check on scroll
            window.addEventListener('scroll', checkVisibility);
            checkVisibility(); // initial check
        }
    });
</script>

<!-- Categories Section -->
<section class="container my-5">
    <div class="text-center mb-4">
        <span class="hero-badge bg-white shadow-sm"><i class="bi bi-grid-3x3-gap-fill"></i> Explore by Category</span>
        <h2 class="display-6 fw-bold mt-2">Popular <span style="color: var(--orange);">Job Categories</span></h2>
    </div>
    <div class="row g-4">
        <?php foreach($categories as $category): ?>
        <div class="col-md-3 col-6">
            <div class="category-card" onclick="location.href='jobs.php?category=<?php echo $category['id']; ?>'">
                <div class="category-icon"><i class="bi <?php echo $category['icon']; ?>"></i></div>
                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($category['name']); ?></h6>
                <small class="text-muted"><?php echo rand(100, 5000); ?>+ openings</small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
        <a href="categories.php" class="btn btn-outline-orange rounded-pill">View All Categories <i class="bi bi-arrow-right"></i></a>
    </div>
</section>

<!-- Recent Jobs Section -->
<section class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h2 class="fw-bold mb-0"> Recent <span style="color: var(--orange);">Job Openings</span></h2><p class="text-secondary">Latest opportunities from top companies</p></div>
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

<!-- Features Section -->
<section class="container my-5">
    <div class="text-center mb-5">
        <span class="hero-badge bg-white shadow-sm">✨ How will the portal help?</span>
        <h2 class="display-6 fw-bold mt-2">Empowering <span style="color: var(--orange);">Tools</span> for Everyone</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-3"><div class="dashboard-card text-center"><i class="bi bi-megaphone-fill fs-1" style="color: var(--orange);"></i><h5 class="mt-3">Publish job openings</h5><p class="text-muted small">Share your open positions with the world</p></div></div>
        <div class="col-md-3"><div class="dashboard-card text-center"><i class="bi bi-people-fill fs-1" style="color: var(--green);"></i><h5 class="mt-3">Connect with talent</h5><p class="text-muted small">Find the right candidates for your team</p></div></div>
        <div class="col-md-3"><div class="dashboard-card text-center"><i class="bi bi-gear-fill fs-1" style="color: var(--orange);"></i><h5 class="mt-3">Integrated HR-Cap</h5><p class="text-muted small">Access tools to streamline hiring</p></div></div>
        <div class="col-md-3"><div class="dashboard-card text-center"><i class="bi bi-globe2 fs-1" style="color: var(--green);"></i><h5 class="mt-3">Largest HR Network</h5><p class="text-muted small">Join the biggest community of HR pros</p></div></div>
    </div>
</section>

<!-- CTA Banner -->
<section class="container my-5">
    <div class="bg-gradient rounded-4 p-4 p-lg-5 text-white text-center" style="background: linear-gradient(115deg, #A6495B 0%, #3DAB37 100%);">
        <div class="row align-items-center">
            <div class="col-md-8 text-md-start"><h2 class="fw-bold">Ready to transform your career?</h2><p class="mb-0 opacity-75">Join <?php echo number_format($totalSeekers + $totalProviders); ?>+ active users on MySBA portal</p></div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0"><a href="register.php" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-dark"><i class="bi bi-arrow-right-circle"></i> Get Started</a></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>