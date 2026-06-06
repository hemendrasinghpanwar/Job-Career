<?php
require_once 'config/database.php';

// If already logged in, redirect to appropriate dashboard
if(isLoggedIn()) {
    if(isAdmin()) {
        redirect('admin/index.php');
    } elseif(isRole('job_seeker')) {
        redirect('jobs.php');
    } elseif(isRole('job_provider')) {
        redirect('my_jobs.php');
    } else {
        redirect('dashboard.php');
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if($user && password_verify($password, $user['password'])) {
        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);
        
        // Clear any old session data
        $_SESSION = array();
        
        // Set fresh session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        
        // Optional: debug role (remove after fixing)
        // error_log("Logged in user role: " . $user['role']);
        
        // Role-based redirect
        if($user['role'] == 'admin') {
            showAlert("Welcome to Admin Panel, " . $user['name'] . "!", "success");
            redirect('admin/index.php');
        } elseif($user['role'] == 'job_seeker') {
            showAlert("Welcome back, " . $user['name'] . "! Browse and apply for jobs.", "success");
            redirect('jobs.php');
        } elseif($user['role'] == 'job_provider') {
            showAlert("Welcome back, " . $user['name'] . "! Manage your job postings.", "success");
            redirect('my_jobs.php');
        } else {
            // Fallback for any other role (should not happen)
            showAlert("Welcome, " . $user['name'] . "!", "success");
            redirect('dashboard.php');
        }
    } else {
        $error = "Invalid email or password";
    }
}

$pageTitle = 'Login';
include 'includes/header.php';
?>
<div class="container py-5" style="max-width: 500px;">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-4 text-center border-0">
            <h2 class="fw-bold mb-0">Welcome Back</h2>
            <p class="text-muted">Login to your account</p>
        </div>
        <div class="card-body p-4">
            <?php if(isset($error)) echo "<div class='alert alert-danger'>" . htmlspecialchars($error) . "</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-pill" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-pill" required>
                </div>
                <button type="submit" class="btn btn-orange w-100 py-3 rounded-pill fw-bold">Login <i class="bi bi-box-arrow-in-right"></i></button>
            </form>
            <div class="text-center mt-4">
                <p class="mb-0">Don't have an account? <a href="register.php" class="text-decoration-none fw-semibold" style="color: var(--orange);">Sign up now</a></p>
                <a href="forgot_password.php" class="text-muted small text-decoration-none">Forgot password?</a>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>