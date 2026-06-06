<?php
require_once 'config/database.php';
if(!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if(!$user) {
    showAlert("User not found.", "danger");
    redirect('logout.php');
}

// Build avatar URL with file existence check
$avatar = 'https://placehold.co/120x120/F66B28/white?text=' . urlencode(substr($user['name'], 0, 1));
if (!empty($user['avatar']) && $user['avatar'] != 'default-avatar.png') {
    $avatar_path = __DIR__ . '/assets/uploads/avatars/' . $user['avatar'];
    if (file_exists($avatar_path)) {
        $avatar = BASE_URL . 'assets/uploads/avatars/' . $user['avatar'];
    }
}

$pageTitle = 'My Profile';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Left Column: Profile Details -->
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-4 border-0">
                    <h2 class="fw-bold mb-0">My Profile</h2>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <img src="<?php echo $avatar; ?>" class="rounded-circle border border-3 border-orange" width="120" height="120" style="object-fit: cover;">
                        <h4 class="mt-3"><?php echo htmlspecialchars($user['name']); ?></h4>
                        <span class="badge bg-secondary"><?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?></span>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Email</label>
                            <p class="fw-semibold"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Phone</label>
                            <p class="fw-semibold"><?php echo $user['phone'] ?: 'Not provided'; ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Location</label>
                            <p class="fw-semibold"><?php echo $user['location'] ?: 'Not provided'; ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted">Member Since</label>
                            <p class="fw-semibold"><?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
                        </div>
                        <?php if(!empty($user['bio'])): ?>
                            <div class="col-12 mb-3">
                                <label class="text-muted">Bio</label>
                                <p><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
                            </div>
                        <?php else: ?>
                            <div class="col-12 mb-3">
                                <label class="text-muted">Bio</label>
                                <p class="text-muted fst-italic">Not provided yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-3 mt-3 flex-wrap">
                        <a href="edit_profile.php" class="btn btn-orange rounded-pill"><i class="bi bi-pencil"></i> Edit Profile</a>
                        <a href="change_password.php" class="btn btn-outline-orange rounded-pill"><i class="bi bi-key"></i> Change Password</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Account Card (Logout) -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5><i class="bi bi-box-arrow-right"></i> Account</h5>
                <hr>
                <a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-danger w-100 rounded-pill" onclick="return confirm('Are you sure you want to logout?');">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
                <div class="text-center mt-2">
                    <small class="text-muted">Logged in as <?php echo htmlspecialchars($_SESSION['user_name']); ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>