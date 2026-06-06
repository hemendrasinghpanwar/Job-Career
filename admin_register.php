<?php
require_once 'config/database.php';

if(isLoggedIn() && isAdmin()) redirect('admin/index.php');

$error = '';
$show_otp_form = false;

// Step 1: Process the registration form (send OTP)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_otp'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = preg_replace('/[^0-9]/', '', trim($_POST['phone']));
    
    if(empty($name)) $error = "Name is required";
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = "Invalid email";
    elseif(strlen($phone) != 10) $error = "Phone must be 10 digits";
    else {
        // Check if email or phone already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $phone]);
        if($stmt->fetch()) {
            $error = "Email or phone already registered.";
        } else {
            // Store data in session
            $_SESSION['new_admin_data'] = ['name' => $name, 'email' => $email, 'phone' => $phone];
            
            // Generate OTP
            $otp = sprintf("%06d", mt_rand(1, 999999));
            $expires_at = date('Y-m-d H:i:s', time() + 600);
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
            $stmt = $pdo->prepare("INSERT INTO admin_otp (phone, otp, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$phone, $otp, $expires_at]);
            
            $_SESSION['admin_otp_demo'] = $otp;
            $_SESSION['admin_phone_temp'] = $phone;
            $_SESSION['admin_otp_sent'] = true;
            $show_otp_form = true; // Show OTP verification form
        }
    }
}

// Step 2: Process OTP verification (if already sent)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify_otp'])) {
    $entered_otp = trim($_POST['otp']);
    $phone = $_SESSION['admin_phone_temp'] ?? '';
    $new_admin = $_SESSION['new_admin_data'] ?? [];
    
    if(empty($phone) || empty($new_admin)) {
        redirect('admin_register.php');
    }
    
    $stmt = $pdo->prepare("SELECT * FROM admin_otp WHERE phone = ? AND otp = ?");
    $stmt->execute([$phone, $entered_otp]);
    $record = $stmt->fetch();
    
    if($record) {
        $expires_at = strtotime($record['expires_at']);
        if(time() <= $expires_at) {
            // Create admin account
            $random_password = bin2hex(random_bytes(8));
            $hashed = password_hash($random_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, avatar, is_active) VALUES (?, ?, ?, 'admin', ?, 'default-avatar.png', 1)");
            $stmt->execute([$new_admin['name'], $new_admin['email'], $hashed, $phone]);
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
            unset($_SESSION['admin_otp_sent'], $_SESSION['admin_phone_temp'], $_SESSION['admin_otp_demo'], $_SESSION['new_admin_data']);
            showAlert("Admin created!<br>Email: {$new_admin['email']}<br>Password: $random_password<br>Please save this password.", "success");
            redirect('admin_login.php');
        } else {
            $error = "OTP expired. Request a new one.";
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
        }
    } else {
        $error = "Invalid OTP. Please try again.";
    }
}

$pageTitle = 'Register New Admin';
include 'includes/header.php';
?>

<div class="container my-5" style="max-width:550px;">
    <div class="card shadow border-0 rounded-4 p-4">
        <div class="text-center">
            <i class="bi bi-shield-lock fs-1" style="color:var(--orange);"></i>
            <h2 class="fw-bold mt-2">Create Admin Account</h2>
        </div>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if(!$show_otp_form): ?>
            <!-- Initial form: ask for name, email, phone -->
            <form method="POST">
                <div class="mb-3"><label>Full Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label>Phone (10 digits)</label><input type="tel" name="phone" class="form-control" placeholder="9876543210" maxlength="10" pattern="[0-9]{10}" required></div>
                <button type="submit" name="send_otp" class="btn btn-orange w-100 rounded-pill">Send OTP</button>
            </form>
        <?php else: ?>
            <!-- OTP verification form -->
            <div class="mt-3">
                <p class="text-muted">Enter the 6-digit code sent to <strong><?php echo htmlspecialchars($_SESSION['admin_phone_temp']); ?></strong></p>
                <?php if(isset($_SESSION['admin_otp_demo'])): ?>
                    <div class="alert alert-info">Demo OTP: <?php echo $_SESSION['admin_otp_demo']; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3"><input type="text" name="otp" class="form-control text-center" placeholder="123456" maxlength="6" required autofocus></div>
                    <button type="submit" name="verify_otp" class="btn btn-success w-100 rounded-pill">Verify & Create Admin</button>
                </form>
                <div class="text-center mt-3">
                    <a href="admin_register.php" class="btn btn-link">← Start over</a>
                </div>
            </div>
        <?php endif; ?>
        <div class="mt-3 text-center"><a href="admin_login.php">Back to Login</a></div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>