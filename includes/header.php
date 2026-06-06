<?php
$pageTitle = isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME;
$base = rtrim(BASE_URL, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/effects.css">
    <style>
        :root { --orange: #F66B28; --green: #3DAB37; --dark: #222222; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#fff; color:var(--dark); padding-top:76px; }
        .navbar-modern { background:rgba(255,255,255,0.96); backdrop-filter:blur(10px); box-shadow:0 2px 15px rgba(0,0,0,0.05); padding:0.8rem 0; }
        .navbar-brand { font-weight:800; font-size:1.8rem; background:linear-gradient(135deg,var(--dark),var(--orange)); -webkit-background-clip:text; background-clip:text; color:transparent; }
        .logo-img { height:40px; border-radius:8px; }
        .nav-link { font-weight:600; color:var(--dark)!important; margin:0 8px; }
        .nav-link:hover { color:var(--orange)!important; transform:translateY(-2px); }
        .btn-orange { background:linear-gradient(95deg,var(--orange),#F88A4C); border:none; color:white; font-weight:600; padding:8px 28px; border-radius:40px; transition:0.3s; }
        .btn-orange:hover { transform:translateY(-2px); background:linear-gradient(95deg,#e55a1a,var(--orange)); }
        .btn-outline-orange { border:1.5px solid var(--orange); background:transparent; border-radius:40px; padding:8px 28px; font-weight:600; color:var(--orange); }
        .btn-outline-orange:hover { background:var(--orange); color:white; }
        .job-card { background:white; border-radius:24px; border:1px solid #edf2f7; transition:0.3s; height:100%; }
        .job-card:hover { transform:translateY(-6px); border-color:var(--orange); }
        .dashboard-card { background:white; border-radius:20px; padding:1.5rem; border:1px solid #edf2f7; height:100%; }
        .footer-dark { background:#0a1924; color:#cbd5e1; }
        @media (max-width:768px) { body { padding-top:68px; } }
    </style>
</head>
<body>
    <?php
$pageTitle = isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME;
$base = rtrim(BASE_URL, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- your existing head content -->
</head>
<body>

<!-- ========== ADVANCED ANIMATED LOADER ========== -->
<div id="pageLoader">
    <div class="loader-content">
        <div class="loader-ring"></div>
        <div class="loader-icons">
            <i class="bi bi-briefcase delay-1"></i>
            <i class="bi bi-person-badge delay-2"></i>
            <i class="bi bi-building delay-3"></i>
            <i class="bi bi-graph-up delay-4"></i>
        </div>
        <div class="loader-text">Loading your future...</div>
        <div class="loader-progress">
            <div class="loader-progress-bar" id="loaderProgressBar"></div>
        </div>
        <div class="loader-subtext">MySBA – Job & Ceerer Portal</div>
    </div>
</div>

<style>
    /* Advanced Loader Styles */
    #pageLoader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #ffffff 0%, #fef7f0 100%);
        z-index: 10000;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: opacity 0.5s ease, visibility 0.5s;
        backdrop-filter: blur(2px);
    }
    .loader-content {
        text-align: center;
        padding: 2rem;
        border-radius: 30px;
        background: rgba(255,255,255,0.8);
        animation: fadeInScale 0.4s ease-out;
    }
    @keyframes fadeInScale {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    .loader-ring {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        border: 6px solid #e9ecef;
        border-top-color: #F66B28;
        border-right-color: #3DAB37;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .loader-icons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
    }
    .loader-icons i {
        font-size: 2rem;
        color: #F66B28;
        animation: bounceIcon 1s infinite ease-in-out;
        display: inline-block;
    }
    .loader-icons i.delay-1 { animation-delay: 0s; }
    .loader-icons i.delay-2 { animation-delay: 0.2s; }
    .loader-icons i.delay-3 { animation-delay: 0.4s; }
    .loader-icons i.delay-4 { animation-delay: 0.6s; }
    @keyframes bounceIcon {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }
    .loader-text {
        font-size: 1.3rem;
        font-weight: 600;
        color: #222;
        margin-bottom: 15px;
        letter-spacing: -0.3px;
    }
    .loader-progress {
        width: 250px;
        height: 6px;
        background: #e9ecef;
        border-radius: 10px;
        overflow: hidden;
        margin: 10px auto;
    }
    .loader-progress-bar {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #F66B28, #3DAB37);
        border-radius: 10px;
        animation: progress 2.5s ease-out forwards;
    }
    @keyframes progress {
        0% { width: 0%; }
        30% { width: 45%; }
        70% { width: 85%; }
        100% { width: 100%; }
    }
    .loader-subtext {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 10px;
    }
    /* Fade out and hide */
    .loader-hidden {
        opacity: 0;
        visibility: hidden;
    }
    @media (max-width: 576px) {
        .loader-icons i { font-size: 1.5rem; }
        .loader-text { font-size: 1rem; }
        .loader-ring { width: 60px; height: 60px; }
    }
</style>

<script>
    (function() {
        const loader = document.getElementById('pageLoader');
        if (!loader) return;

        let pageLoaded = false;
        let minTimeReached = false;
        const MIN_DISPLAY_MS = 2500; // 2.5 seconds

        // Hide loader after both conditions are met
        function hideLoader() {
            if (pageLoaded && minTimeReached) {
                loader.classList.add('loader-hidden');
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }
        }

        // Minimum time reached
        setTimeout(() => {
            minTimeReached = true;
            hideLoader();
        }, MIN_DISPLAY_MS);

        // Page fully loaded
        window.addEventListener('load', () => {
            pageLoaded = true;
            hideLoader();
        });

        // Fallback: hide after 4 seconds in case of any issue
        setTimeout(() => {
            if (loader.style.display !== 'none') {
                loader.classList.add('loader-hidden');
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }
        }, 4000);
    })();
</script>
<!-- ========== END LOADER ========== -->
<nav class="navbar navbar-expand-lg navbar-modern fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $base; ?>/">
            <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="MySBA Logo" class="logo-img me-2">
        </a>
        <!-- Toggle button - fixed attributes -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/jobs.php">Jobs</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/categories.php">Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/companies.php">Companies</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>/contact.php">Contact</a></li>
            </ul>
            <div class="d-flex gap-2">
                <?php if(isLoggedIn()): ?>
                <div class="dropdown">
                    <button class="btn btn-outline-orange rounded-pill dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?php echo $base; ?>/dashboard.php">Dashboard</a></li>
                        <li><a class="dropdown-item" href="<?php echo $base; ?>/profile.php">Profile</a></li>
                        <?php if(isRole('job_provider')): ?>
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/post_job.php">Post Job</a></li>
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/my_jobs.php">My Jobs</a></li>
                        <?php elseif(isRole('job_seeker')): ?>
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/my_applications.php">My Applications</a></li>
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/saved_jobs.php">Saved Jobs</a></li>
                        <?php endif; ?>
                        <?php if(isAdmin()): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo $base; ?>/admin/">Admin Panel</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?php echo $base; ?>/logout.php">Logout</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?php echo $base; ?>/login.php" class="btn btn-outline-orange rounded-pill">Login</a>
                <a href="<?php echo $base; ?>/register.php" class="btn btn-orange rounded-pill">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div class="container mt-3"><?php displayAlert(); ?></div>


<!-- Bootstrap JS (must be after the HTML) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- Optional custom JS -->
<script>
    // Ensure any Bootstrap components are initialized (dropdowns, toggles)
    document.addEventListener('DOMContentLoaded', function() {
        // Enable all dropdowns
        var dropdownElements = document.querySelectorAll('.dropdown-toggle');
        dropdownElements.forEach(function(el) {
            new bootstrap.Dropdown(el);
        });
    });
</script>
</body>
</html>