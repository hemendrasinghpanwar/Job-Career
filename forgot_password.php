<?php
require_once 'config/database.php';
if(isLoggedIn()) redirect('dashboard.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if($user) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $pdo->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?")->execute([$token, $expires, $user['id']]);
        $reset_link = BASE_URL . "reset_password.php?token=" . $token;
        $subject = "Password Reset - MySBA";
        $message = "Hello {$user['name']},<br>Click the link below to reset your password:<br><a href='$reset_link'>$reset_link</a><br>This link expires in 1 hour.";
        sendEmail($email, $subject, $message);
        showAlert("Password reset link sent to your email.", "success");
        redirect('login.php');
    } else {
        $error = "Email not found";
    }
}
$pageTitle = 'Forgot Password';
include 'includes/header.php';
?>
<div class="container py-5" style="max-width:500px;">
    <div class="card shadow border-0 rounded-4 p-4">
        <h2 class="fw-bold text-center">Reset Password</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3"><label>Email Address</label><input type="email" name="email" class="form-control" required></div>
            <button type="submit" class="btn btn-orange w-100 rounded-pill">Send Reset Link</button>
            <p class="mt-3 text-center"><a href="login.php">Back to Login</a></p>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>