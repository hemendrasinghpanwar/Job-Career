<?php
// ============================================
// MySBA Portal - Helper Functions
// ============================================

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == $role;
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

function redirect($url) {
    header("Location: " . BASE_URL . ltrim($url, '/'));
    exit;
}

function showAlert($message, $type = 'success') {
    $_SESSION['alert'] = ['message' => $message, 'type' => $type];
}

function displayAlert() {
    if(isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        echo "<div class='alert alert-{$alert['type']} alert-dismissible fade show' role='alert'>{$alert['message']}<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        unset($_SESSION['alert']);
    }
}

function timeAgo($timestamp) {
    $diff = time() - strtotime($timestamp);
    if($diff < 60) return $diff . ' seconds ago';
    if($diff < 3600) return floor($diff/60) . ' minutes ago';
    if($diff < 86400) return floor($diff/3600) . ' hours ago';
    if($diff < 2592000) return floor($diff/86400) . ' days ago';
    return date('d M Y', strtotime($timestamp));
}

function formatSalary($min, $max) {
    if($min && $max) return "₹" . number_format($min) . " - ₹" . number_format($max);
    if($min) return "₹" . number_format($min) . "+";
    if($max) return "Up to ₹" . number_format($max);
    return "Negotiable";
}

function getCategoryName($category_id, $pdo) {
    if(!$category_id) return 'General';
    $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $result = $stmt->fetch();
    return $result ? $result['name'] : 'General';
}

function getJobStatusBadge($expires_at, $is_active) {
    if(!$is_active) return '<span class="badge bg-secondary">Inactive</span>';
    if($expires_at && strtotime($expires_at) < time()) return '<span class="badge bg-danger">Expired</span>';
    return '<span class="badge bg-success">Active</span>';
}

function getApplicationStatusBadge($status) {
    $badges = [
        'pending' => 'warning',
        'reviewed' => 'info',
        'shortlisted' => 'primary',
        'rejected' => 'danger',
        'hired' => 'success'
    ];
    $color = $badges[$status] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . ucfirst($status) . '</span>';
}

// ============================================
// Site Settings Helper (ONLY ONCE)
// ============================================
function getSiteSetting($key, $pdo) {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : '';
}

// ============================================
// Email sender (basic)
// ============================================
function sendEmail($to, $subject, $message) {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_NAME . " <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";
    return mail($to, $subject, $message, $headers);
}

// ============================================
// Provider role check (shows switch message)
// ============================================
function requireProviderRole() {
    global $pdo, $base;
    if(!isLoggedIn()) redirect('login.php');
    if(isRole('job_seeker')) {
        include 'includes/header.php';
        ?>
        <div class="container my-5" style="max-width: 600px;">
            <div class="card shadow border-0 rounded-4 text-center p-5">
                <i class="bi bi-exclamation-triangle-fill fs-1" style="color: var(--orange);"></i>
                <h3 class="fw-bold mt-3">Provider Access Only</h3>
                <p class="text-muted">This page is for Job Providers only.</p>
                <a href="<?php echo BASE_URL; ?>logout.php?redirect=register&role=job_provider" class="btn btn-orange rounded-pill px-4">Switch to Job Provider</a>
            </div>
        </div>
        <?php
        include 'includes/footer.php';
        exit;
    }
}

// Get the next available member ID for new users
function getNextMemberId($pdo) {
    $stmt = $pdo->query("SELECT MAX(member_id) FROM users");
    $max = $stmt->fetchColumn();
    return $max ? $max + 1 : 1;
}

// Get the next available job number for new job posts
function getNextJobNumber($pdo) {
    $stmt = $pdo->query("SELECT MAX(job_number) FROM jobs");
    $max = $stmt->fetchColumn();
    return $max ? $max + 1 : 1;
}
?>