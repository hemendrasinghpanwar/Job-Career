<?php
require_once 'config/database.php';
if(!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if(!password_verify($current, $user['password'])) {
        $error = "Current password is incorrect";
    } elseif(strlen($new) < 6) {
        $error = "New password must be at least 6 characters";
    } elseif($new !== $confirm) {
        $error = "Passwords do not match";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $user_id]);
        showAlert("Password changed successfully!", "success");
        redirect('profile.php');
    }
}

$pageTitle = 'Change Password';
include 'includes/header.php';
?>

<div class="container my-5" style="max-width: 500px;">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-white py-4">
            <h2 class="fw-bold mb-0">Change Password</h2>
        </div>
        <div class="card-body p-4">
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Password</label>
                    <input type="password" name="current_password" class="form-control rounded-pill" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">New Password</label>
                    <input type="password" name="new_password" class="form-control rounded-pill" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control rounded-pill" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-orange rounded-pill px-4">Update Password</button>
                    <a href="profile.php" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>