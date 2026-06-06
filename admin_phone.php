<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('admin_login.php');
}

$admin_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Get current admin details
$stmt = $pdo->prepare("SELECT name, email, phone FROM users WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();
$current_phone = $admin['phone'] ?? 'Not set';

// Step 1: Update phone number (send OTP)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_phone'])) {
    $new_phone = preg_replace('/[^0-9]/', '', trim($_POST['phone']));
    if(strlen($new_phone) != 10) {
        $error = "Phone number must be exactly 10 digits.";
    } else {
        // Store new phone in session temporarily
        $_SESSION['temp_admin_phone'] = $new_phone;
        // Generate OTP
        $otp = sprintf("%06d", mt_rand(1, 999999));
        $expires_at = date('Y-m-d H:i:s', time() + 600);
        $pdo->prepare("DELETE FROM admin_otp WHERE phone = ? OR phone = ?")->execute([$new_phone, $current_phone]);
        $stmt = $pdo->prepare("INSERT INTO admin_otp (phone, otp, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$new_phone, $otp, $expires_at]);
        $_SESSION['admin_otp_demo'] = $otp; // Demo – remove in production
        
        // In real scenario: send SMS via API
        // send_sms($new_phone, "Your MySBA admin verification OTP: $otp");
        
        $message = "OTP sent to $new_phone. Please verify below.";
        $_SESSION['verify_phone'] = $new_phone;
        $_SESSION['awaiting_verification'] = true;
    }
}

// Step 2: Verify OTP and save phone
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify_otp'])) {
    $entered_otp = trim($_POST['otp']);
    $temp_phone = $_SESSION['temp_admin_phone'] ?? '';
    if(empty($temp_phone)) {
        $error = "No pending phone update. Please try again.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM admin_otp WHERE phone = ? AND otp = ? AND expires_at > NOW()");
        $stmt->execute([$temp_phone, $entered_otp]);
        if($stmt->fetch()) {
            // Update admin phone
            $pdo->prepare("UPDATE users SET phone = ? WHERE id = ?")->execute([$temp_phone, $admin_id]);
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$temp_phone]);
            unset($_SESSION['temp_admin_phone'], $_SESSION['awaiting_verification'], $_SESSION['admin_otp_demo']);
            showAlert("Phone number updated successfully!", "success");
            redirect('admin_phone.php');
        } else {
            $error = "Invalid or expired OTP. Please try again.";
        }
    }
}

// Cancel verification
if(isset($_GET['cancel'])) {
    unset($_SESSION['temp_admin_phone'], $_SESSION['awaiting_verification'], $_SESSION['admin_otp_demo']);
    redirect('admin_phone.php');
}

$pageTitle = 'Admin Phone Setup';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar with admin menu (reuse admin sidebar) -->
        <div class="col-md-3 mb-4">
            <?php include 'includes/admin_sidebar.php'; ?>
        </div>
        
        <!-- Main content -->
        <div class="col-md-9">
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <h2 class="fw-bold mb-0"><i class="bi bi-telephone"></i> Admin Phone Setup</h2>
                    <p class="text-muted">Manage your admin contact number for OTP login and notifications</p>
                </div>
                <div class="card-body p-4">
                    <!-- Current phone display -->
                    <div class="alert alert-info bg-light border-0 rounded-4 d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-info-circle-fill me-2" style="color: var(--orange);"></i>
                            <strong>Current Registered Phone:</strong> 
                            <span class="fw-bold"><?php echo htmlspecialchars($current_phone); ?></span>
                        </div>
                    </div>

                    <?php if($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <!-- Form to update phone -->
                    <?php if(!isset($_SESSION['awaiting_verification'])): ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">New Phone Number (10 digits)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">+91</span>
                                    <input type="tel" name="phone" class="form-control form-control-lg rounded-end" placeholder="9876543210" maxlength="10" pattern="[0-9]{10}" required>
                                </div>
                                <small class="text-muted">Enter the new phone number to receive OTP verification.</small>
                            </div>
                            <button type="submit" name="update_phone" class="btn btn-orange rounded-pill px-4">
                                <i class="bi bi-send"></i> Send OTP
                            </button>
                        </form>
                    <?php else: ?>
                        <!-- OTP verification form -->
                        <div class="mt-4 p-4 bg-light rounded-4">
                            <h5><i class="bi bi-shield-lock"></i> Verify New Phone Number</h5>
                            <p class="small text-muted">We've sent a 6-digit OTP to <strong><?php echo htmlspecialchars($_SESSION['temp_admin_phone']); ?></strong>.</p>
                            
                            <!-- Demo OTP display – remove in production -->
                            <?php if(isset($_SESSION['admin_otp_demo'])): ?>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> <strong>DEMO MODE:</strong> Your OTP is <span class="fw-bold fs-5"><?php echo $_SESSION['admin_otp_demo']; ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Enter OTP</label>
                                    <div class="row g-2">
                                        <div class="col-8">
                                            <input type="text" name="otp" class="form-control form-control-lg" placeholder="123456" maxlength="6" pattern="[0-9]{6}" required>
                                        </div>
                                        <div class="col-4">
                                            <button type="submit" name="verify_otp" class="btn btn-success w-100 rounded-pill">Verify</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                            <div class="mt-3">
                                <a href="?cancel=1" class="btn btn-outline-secondary rounded-pill"><i class="bi bi-x-circle"></i> Cancel</a>
                                <a href="admin_phone.php" class="btn btn-link">Back to phone setup</a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <hr class="my-4">
                    
                    <!-- Useful Options -->
                    <h5 class="fw-bold"><i class="bi bi-gear"></i> Useful Options</h5>
                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <div class="dashboard-card text-center p-3">
                                <i class="bi bi-shield-lock fs-2" style="color: var(--orange);"></i>
                                <h6 class="mt-2">Admin Dashboard</h6>
                                <a href="admin/index.php" class="btn btn-sm btn-outline-orange rounded-pill">Go →</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-card text-center p-3">
                                <i class="bi bi-people fs-2" style="color: var(--green);"></i>
                                <h6 class="mt-2">Manage Users</h6>
                                <a href="admin/users.php" class="btn btn-sm btn-outline-orange rounded-pill">Manage →</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-card text-center p-3">
                                <i class="bi bi-box-arrow-right fs-2" style="color: var(--orange);"></i>
                                <h6 class="mt-2">Logout</h6>
                                <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Logout?')">Logout →</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 p-3 bg-light rounded-3">
                        <h6><i class="bi bi-info-circle"></i> Note:</h6>
                        <ul class="small mb-0">
                            <li>Your phone number is used for admin login via OTP (two‑factor authentication).</li>
                            <li>You can change your phone number anytime – OTP will be sent to the new number.</li>
                            <li>Make sure your mobile number is active to receive OTPs.</li>
                            <li>In production, replace the demo OTP with a real SMS API (Twilio, MSG91).</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>