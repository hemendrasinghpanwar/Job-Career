<?php
require_once 'config/database.php';

if(!isset($_SESSION['admin_otp_sent']) || !isset($_SESSION['admin_phone_temp'])) {
    redirect('admin_login.php');
}

$phone = $_SESSION['admin_phone_temp'];
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = trim($_POST['otp']);
    
    $stmt = $pdo->prepare("SELECT * FROM admin_otp WHERE phone = ? AND otp = ?");
    $stmt->execute([$phone, $entered_otp]);
    $record = $stmt->fetch();
    
    if($record) {
        $expires_at = strtotime($record['expires_at']);
        if(time() <= $expires_at) {
            // Valid OTP – log in the admin
            $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE phone = ? AND role = 'admin' AND is_active = 1");
            $stmt->execute([$phone]);
            $admin = $stmt->fetch();
            
            if($admin) {
                session_regenerate_id(true);
                $_SESSION = array();
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['user_name'] = $admin['name'];
                $_SESSION['user_role'] = $admin['role'];
                
                $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
                unset($_SESSION['admin_otp_sent'], $_SESSION['admin_phone_temp'], $_SESSION['admin_otp_demo']);
                
                showAlert("Welcome to Admin Dashboard, " . $admin['name'] . "!", "success");
                redirect('admin/index.php');
            } else {
                $error = "No admin account found with this phone number.";
            }
        } else {
            $error = "OTP has expired. Request a new one.";
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
        }
    } else {
        $error = "Invalid OTP. Please try again.";
    }
}

$pageTitle = 'Admin OTP Verification';
include 'includes/header.php';
?>
<div class="container my-5" style="max-width:500px;">
    <div class="card shadow border-0 rounded-4 p-4">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock fs-1" style="color:var(--orange);"></i>
            <h2 class="fw-bold mt-2">Verify OTP</h2>
            <p class="text-muted">Enter the 6-digit code sent to <?php echo htmlspecialchars($phone); ?></p>
        </div>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['admin_otp_demo'])): ?>
            <div class="alert alert-info text-center">
                <strong>Demo OTP:</strong> <?php echo $_SESSION['admin_otp_demo']; ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="otp" class="form-control form-control-lg text-center rounded-pill" placeholder="------" maxlength="6" required autofocus>
            <button type="submit" class="btn btn-orange w-100 rounded-pill mt-3">Verify & Login</button>
        </form>
        <div class="text-center mt-3">
            <a href="admin_login.php">← Back</a> | <a href="resend_admin_otp.php">Resend OTP</a>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>