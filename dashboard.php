<?php
require_once 'config/database.php';
if(!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Avatar URL
$avatar_url = 'https://placehold.co/80x80/F66B28/white?text=' . urlencode(substr($user['name'], 0, 1));
if(!empty($user['avatar']) && $user['avatar'] != 'default-avatar.png') {
    $avatar_url = BASE_URL . 'assets/uploads/avatars/' . $user['avatar'];
}

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-3 my-md-4">
    <div class="row g-3">
        <!-- Full width welcome card (reduced padding) -->
        <div class="col-12">
            <div class="p-3 p-md-4 text-white rounded-4" style="background: linear-gradient(135deg, var(--orange), var(--green));">
                <div class="d-flex align-items-center flex-wrap gap-3">
                    <img src="<?php echo $avatar_url; ?>" class="rounded-circle border border-3 border-white" width="60" height="60" style="object-fit: cover;">
                    <div>
                        <h3 class="fw-bold mb-0">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h3>
                        <p class="mb-0 opacity-75"><?php echo ucfirst(str_replace('_', ' ', $user_role)); ?> Account</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards - tighter row with smaller gaps -->
        <div class="col-12">
            <div class="row g-2 g-md-3">
                <?php if($user_role == 'job_seeker'): 
                    $applications = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE seeker_id = ?");
                    $applications->execute([$user_id]);
                    $saved = $pdo->prepare("SELECT COUNT(*) FROM saved_jobs WHERE user_id = ?");
                    $saved->execute([$user_id]);
                ?>
                    <div class="col-6 col-md-4">
                        <div class="card text-center p-2 p-md-3 border-0 rounded-4 shadow-sm" style="background: linear-gradient(145deg, #FFF5E8, #FFE4CC);">
                            <i class="bi bi-send fs-1" style="color: var(--orange);"></i>
                            <h2 class="fw-bold mt-1 mb-0"><?php echo $applications->fetchColumn(); ?></h2>
                            <p class="text-muted small mb-0">Applications</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card text-center p-2 p-md-3 border-0 rounded-4 shadow-sm" style="background: linear-gradient(145deg, #E8F5E9, #D0E8D0);">
                            <i class="bi bi-bookmark fs-1" style="color: var(--green);"></i>
                            <h2 class="fw-bold mt-1 mb-0"><?php echo $saved->fetchColumn(); ?></h2>
                            <p class="text-muted small mb-0">Saved Jobs</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card text-center p-2 p-md-3 border-0 rounded-4 shadow-sm" style="background: linear-gradient(145deg, #FFF5E8, #FFE4CC);">
                            <i class="bi bi-eye fs-1" style="color: var(--orange);"></i>
                            <h2 class="fw-bold mt-1 mb-0"><?php echo rand(50, 500); ?></h2>
                            <p class="text-muted small mb-0">Profile Views</p>
                        </div>
                    </div>
                <?php elseif($user_role == 'job_provider'): 
                    $jobs = $pdo->prepare("SELECT COUNT(*) FROM jobs WHERE posted_by = ?");
                    $jobs->execute([$user_id]);
                    $applications = $pdo->prepare("SELECT COUNT(*) FROM applications a JOIN jobs j ON a.job_id = j.id WHERE j.posted_by = ?");
                    $applications->execute([$user_id]);
                ?>
                    <div class="col-6 col-md-4">
                        <div class="card text-center p-2 p-md-3 border-0 rounded-4 shadow-sm" style="background: linear-gradient(145deg, #FFF5E8, #FFE4CC);">
                            <i class="bi bi-briefcase fs-1" style="color: var(--orange);"></i>
                            <h2 class="fw-bold mt-1 mb-0"><?php echo $jobs->fetchColumn(); ?></h2>
                            <p class="text-muted small mb-0">Active Jobs</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card text-center p-2 p-md-3 border-0 rounded-4 shadow-sm" style="background: linear-gradient(145deg, #E8F5E9, #D0E8D0);">
                            <i class="bi bi-people fs-1" style="color: var(--green);"></i>
                            <h2 class="fw-bold mt-1 mb-0"><?php echo $applications->fetchColumn(); ?></h2>
                            <p class="text-muted small mb-0">Applicants</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card text-center p-2 p-md-3 border-0 rounded-4 shadow-sm" style="background: linear-gradient(145deg, #FFF5E8, #FFE4CC);">
                            <i class="bi bi-graph-up fs-1" style="color: var(--orange);"></i>
                            <h2 class="fw-bold mt-1 mb-0"><?php echo rand(100, 2000); ?></h2>
                            <p class="text-muted small mb-0">Total Views</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions Cards – compact grid -->
        <div class="col-12 mt-2">
            <h4 class="fw-bold mb-3">Quick Actions</h4>
            <div class="row g-2 g-md-3">
                <?php if($user_role == 'job_seeker'): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card text-center p-3 p-md-4 h-100 border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #FFF8F0, #FEF0E0);">
                            <i class="bi bi-search fs-1" style="color: var(--orange);"></i>
                            <h5 class="mt-2">Find Jobs</h5>
                            <p class="small text-muted">Browse and apply</p>
                            <a href="jobs.php" class="btn btn-orange rounded-pill btn-sm mt-2">Browse Jobs</a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card text-center p-3 p-md-4 h-100 border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #F0F9F0, #E0F0E0);">
                            <i class="bi bi-send fs-1" style="color: var(--green);"></i>
                            <h5 class="mt-2">My Applications</h5>
                            <p class="small text-muted">Track status</p>
                            <a href="my_applications.php" class="btn btn-green rounded-pill btn-sm mt-2">View</a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card text-center p-3 p-md-4 h-100 border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #FFF8F0, #FEF0E0);">
                            <i class="bi bi-bookmark fs-1" style="color: var(--orange);"></i>
                            <h5 class="mt-2">Saved Jobs</h5>
                            <p class="small text-muted">Your saved list</p>
                            <a href="saved_jobs.php" class="btn btn-orange rounded-pill btn-sm mt-2">View</a>
                        </div>
                    </div>
                <?php elseif($user_role == 'job_provider'): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card text-center p-3 p-md-4 h-100 border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #FFF8F0, #FEF0E0);">
                            <i class="bi bi-plus-circle fs-1" style="color: var(--orange);"></i>
                            <h5 class="mt-2">Post a Job</h5>
                            <p class="small text-muted">Create new listing</p>
                            <a href="post_job.php" class="btn btn-orange rounded-pill btn-sm mt-2">Post Now</a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card text-center p-3 p-md-4 h-100 border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #F0F9F0, #E0F0E0);">
                            <i class="bi bi-briefcase fs-1" style="color: var(--green);"></i>
                            <h5 class="mt-2">My Jobs</h5>
                            <p class="small text-muted">Manage postings</p>
                            <a href="my_jobs.php" class="btn btn-green rounded-pill btn-sm mt-2">Manage</a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card text-center p-3 p-md-4 h-100 border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #FFF8F0, #FEF0E0);">
                            <i class="bi bi-people fs-1" style="color: var(--orange);"></i>
                            <h5 class="mt-2">Applicants</h5>
                            <p class="small text-muted">Review candidates</p>
                            <a href="applicants.php" class="btn btn-orange rounded-pill btn-sm mt-2">View</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>