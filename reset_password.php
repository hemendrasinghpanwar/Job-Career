<?php
require_once 'config/database.php';
if(isLoggedIn()) redirect('dashboard.php');
$token = isset($_GET['token']) ? $_GET['token'] : '';
$stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();
if(!$user) { showAlert("Invalid or expired reset link", "danger"); redirect('login.php'); }

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if(strlen($password) < 6) $error = "Password too short";
    elseif($password !== $confirm) $error = "Passwords do not match";
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?")->execute([$hash, $user['id']]);
        showAlert("Password reset successful. Please login.", "success");
        redirect('login.php');
    }
}
$pageTitle = 'Reset Password';
include 'includes/header.php';
?>
<div class="container py-5" style="max-width:500px;">
    <div class="card shadow border-0 rounded-4 p-4">
        <h2 class="fw-bold text-center">Set New Password</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3"><label>New Password</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label>Confirm Password</label><input type="password" name="confirm_password" class="form-control" required></div>
            <button type="submit" class="btn btn-orange w-100 rounded-pill">Reset Password</button>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>