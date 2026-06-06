<?php
require_once 'config/database.php';

if(isLoggedIn() && isAdmin()) redirect('admin_dashboard.php');

$pageTitle = 'Admin Login';
include 'includes/header.php';
?>

<div class="container my-5" style="max-width: 500px;">
    <div class="card shadow border-0 rounded-4 p-4">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock fs-1" style="color: var(--orange);"></i>
            <h2 class="fw-bold mt-2">Admin Login</h2>
            <p class="text-muted">Enter your registered phone number</p>
        </div>

        <?php if(isset($_SESSION['admin_phone_error'])): ?>
            <div class="alert alert-danger"><?php echo $_SESSION['admin_phone_error']; unset($_SESSION['admin_phone_error']); ?></div>
        <?php endif; ?>

        <form method="POST" action="send_admin_otp.php">
            <div class="mb-3">
                <label class="form-label fw-semibold">Phone Number</label>
                <div class="input-group">
                    <span class="input-group-text bg-white">+91</span>
                    <input type="tel" name="phone" class="form-control form-control-lg rounded-pill" 
                           placeholder="9876543210" pattern="[0-9]{10}" required>
                </div>
            </div>
            <button type="submit" class="btn btn-orange w-100 rounded-pill py-2">
                <i class="bi bi-envelope-paper"></i> Send OTP
            </button>
        </form>
        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none">← Back to User Login</a>
        </div>
    </div>
</div>


<?php include 'includes/footer.php'; ?>