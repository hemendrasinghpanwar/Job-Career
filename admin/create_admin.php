<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

$message = '';
$error = '';
$step = $_GET['step'] ?? 'form'; // form, verify, success

// Step 1: Show form to enter new admin details
if($step == 'form' && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_otp'])) {
    $new_phone = preg_replace('/[^0-9]/', '', trim($_POST['phone']));
    $new_name = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    
    if(strlen($new_phone) != 10) {
        $error = "Phone number must be 10 digits.";
    } elseif(empty($new_name)) {
        $error = "Name is required.";
    } elseif(!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } else {
        // Check if phone or email already exists
        $check = $pdo->prepare("SELECT id FROM users WHERE phone = ? OR email = ?");
        $check->execute([$new_phone, $new_email]);
        if($check->fetch()) {
            $error = "A user with this phone or email already exists.";
        } else {
            // Store new admin data in session temporarily
            $_SESSION['new_admin_data'] = [
                'phone' => $new_phone,
                'name' => $new_name,
                'email' => $new_email
            ];
            // Generate and send OTP
            $otp = sprintf("%06d", mt_rand(1, 999999));
            $expires_at = date('Y-m-d H:i:s', time() + 600);
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$new_phone]);
            $stmt = $pdo->prepare("INSERT INTO admin_otp (phone, otp, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$new_phone, $otp, $expires_at]);
            $_SESSION['new_admin_otp_demo'] = $otp;
            $_SESSION['new_admin_phone_temp'] = $new_phone;
            // Redirect to verify step
            header("Location: create_admin.php?step=verify");
            exit;
        }
    }
}

// Step 2: Verify OTP and create admin
if($step == 'verify' && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify_otp'])) {
    $entered_otp = trim($_POST['otp']);
    $temp_phone = $_SESSION['new_admin_phone_temp'] ?? '';
    if(empty($temp_phone)) {
        $error = "Session expired. Please start over.";
        $step = 'form';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM admin_otp WHERE phone = ? AND otp = ? AND expires_at > NOW()");
        $stmt->execute([$temp_phone, $entered_otp]);
        if($stmt->fetch()) {
            // OTP valid – create new admin
            $new_data = $_SESSION['new_admin_data'];
            // Generate random secure password
            $random_password = bin2hex(random_bytes(6)); // 12 characters
            $hashed_password = password_hash($random_password, PASSWORD_DEFAULT);
            // Get next member ID
            $stmt = $pdo->query("SELECT MAX(member_id) FROM users");
            $next_member_id = ($stmt->fetchColumn() ?: 0) + 1;
            // Insert new admin
            $insert = $pdo->prepare("INSERT INTO users (member_id, name, email, password, role, phone, avatar, is_active) VALUES (?, ?, ?, ?, 'admin', ?, 'default-avatar.png', 1)");
            $insert->execute([$next_member_id, $new_data['name'], $new_data['email'], $hashed_password, $new_data['phone']]);
            // Clean up OTP and session
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$temp_phone]);
            unset($_SESSION['new_admin_data'], $_SESSION['new_admin_otp_demo'], $_SESSION['new_admin_phone_temp']);
            // Store success message with password
            $message = "New admin created successfully!<br>
                        <strong>Name:</strong> {$new_data['name']}<br>
                        <strong>Email:</strong> {$new_data['email']}<br>
                        <strong>Phone:</strong> {$new_data['phone']}<br>
                        <strong>Password:</strong> <code>{$random_password}</code><br>
                        Please provide this password to the new admin. They should change it after first login.";
            $step = 'success';
        } else {
            $error = "Invalid or expired OTP. Please try again.";
        }
    }
}

$pageTitle = 'Create New Admin';
include '../includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-4 text-center border-0">
                    <i class="bi bi-person-plus fs-1" style="color: var(--orange);"></i>
                    <h2 class="fw-bold mt-2">Create New Admin</h2>
                    <p class="text-muted">Add a new administrator to the portal</p>
                </div>
                <div class="card-body p-4">
                    <?php if($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                        <div class="text-center mt-3">
                            <a href="create_admin.php" class="btn btn-orange rounded-pill">Create Another</a>
                            <a href="index.php" class="btn btn-secondary rounded-pill">Back to Dashboard</a>
                        </div>
                    <?php elseif($step == 'verify'): ?>
                        <div class="alert alert-info">
                            <strong>📱 OTP Verification</strong><br>
                            We've sent a 6-digit OTP to <strong><?php echo htmlspecialchars($_SESSION['new_admin_phone_temp']); ?></strong>.
                            <?php if(isset($_SESSION['new_admin_otp_demo'])): ?>
                                <div class="mt-2">Demo OTP: <span class="fw-bold fs-5"><?php echo $_SESSION['new_admin_otp_demo']; ?></span></div>
                            <?php endif; ?>
                        </div>
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Enter OTP</label>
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
                            <a href="create_admin.php" class="btn btn-outline-secondary rounded-pill">Cancel</a>
                        </div>
                    <?php else: ?>
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name *</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-pill" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address *</label>
                                <input type="email" name="email" class="form-control form-control-lg rounded-pill" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number *</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">+91</span>
                                    <input type="tel" name="phone" class="form-control form-control-lg" placeholder="9876543210" maxlength="10" pattern="[0-9]{10}" required>
                                </div>
                                <small class="text-muted">The new admin will use this phone for OTP login.</small>
                            </div>
                            <button type="submit" name="send_otp" class="btn btn-orange rounded-pill px-4">
                                <i class="bi bi-send"></i> Send OTP & Create
                            </button>
                            <a href="index.php" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>