<?php
require_once 'config/database.php';

if(!isset($_SESSION['admin_otp_sent']) || !isset($_SESSION['admin_phone_temp']) || !isset($_SESSION['new_admin_data'])) {
    redirect('admin_register.php');
}

$phone = $_SESSION['admin_phone_temp'];
$new_admin = $_SESSION['new_admin_data'];
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = trim($_POST['otp']);
    
    // Fetch the OTP record
    $stmt = $pdo->prepare("SELECT * FROM admin_otp WHERE phone = ? AND otp = ?");
    $stmt->execute([$phone, $entered_otp]);
    $record = $stmt->fetch();
    
    if($record) {
        $expires_at = strtotime($record['expires_at']);
        if(time() <= $expires_at) {
            // OTP valid – create new admin (no check for existing admin)
            $random_password = bin2hex(random_bytes(8));
            $hashed = password_hash($random_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, avatar, is_active) VALUES (?, ?, ?, 'admin', ?, 'default-avatar.png', 1)");
            $stmt->execute([$new_admin['name'], $new_admin['email'], $hashed, $phone]);
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
            unset($_SESSION['admin_otp_sent'], $_SESSION['admin_phone_temp'], $_SESSION['admin_otp_demo'], $_SESSION['new_admin_data']);
            showAlert("Admin created!<br>Email: {$new_admin['email']}<br>Password: $random_password", "success");
            redirect('admin_login.php');
        } else {
            $error = "OTP expired. Request a new one.";
            $pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
        }
    } else {
        $error = "Invalid OTP. Please try again.";
    }
}

$pageTitle = 'Verify OTP for Admin Registration';
include 'includes/header.php';
?>
<div class="container my-5" style="max-width:500px;">
    <div class="card shadow border-0 rounded-4 p-4">
        <div class="text-center"><i class="bi bi-patch-check fs-1" style="color:var(--green);"></i><h2 class="fw-bold mt-2">Verify OTP</h2></div>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if(isset($_SESSION['admin_otp_demo'])): ?>
            <div class="alert alert-info">Demo OTP: <?php echo $_SESSION['admin_otp_demo']; ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="otp" class="form-control form-control-lg text-center rounded-pill" placeholder="------" maxlength="6" required autofocus>
            <button type="submit" class="btn btn-orange w-100 rounded-pill mt-3">Verify & Create Admin</button>
        </form>
        <div class="text-center mt-3"><a href="admin_register.php">← Back</a> | <a href="resend_admin_otp.php">Resend OTP</a></div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>