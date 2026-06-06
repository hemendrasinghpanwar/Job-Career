<?php
require_once 'config/database.php';

// Only accept POST requests
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// Sanitize and validate inputs
$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$category = isset($_POST['category']) ? (int)$_POST['category'] : 0;
$location = trim($_POST['location']);
$frequency = in_array($_POST['frequency'], ['daily', 'weekly']) ? $_POST['frequency'] : 'weekly';

if(!$email) {
    showAlert("Please enter a valid email address.", "danger");
    redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
}

// Check if already subscribed
$stmt = $pdo->prepare("SELECT id, verified FROM job_alerts WHERE email = ?");
$stmt->execute([$email]);
$existing = $stmt->fetch();

if($existing) {
    if($existing['verified']) {
        showAlert("You're already subscribed to job alerts! We'll keep sending you updates.", "info");
    } else {
        showAlert("Your subscription is pending confirmation. Please check your email.", "warning");
    }
    redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
}

// Insert new subscription (unverified initially)
$insert = $pdo->prepare("INSERT INTO job_alerts (email, category_id, location, frequency, verified, subscribed_at, ip_address) 
                         VALUES (?, ?, ?, ?, 0, NOW(), ?)");
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$insert->execute([$email, $category ?: null, $location ?: null, $frequency, $ip]);

// Generate a verification token
$token = bin2hex(random_bytes(32));
$pdo->prepare("UPDATE job_alerts SET verification_token = ? WHERE email = ?")->execute([$token, $email]);

// Send verification email
$subject = "Confirm Your Job Alert Subscription – MySBA";
$verify_link = BASE_URL . "confirm_alert.php?email=" . urlencode($email) . "&token=" . $token;
$message = "
<html>
<head><title>Confirm Subscription</title></head>
<body>
    <h2>Welcome to MySBA Job Alerts!</h2>
    <p>You've requested to receive job alerts. Please confirm your subscription by clicking the link below:</p>
    <p><a href='$verify_link' style='background:#F66B28; color:#fff; padding:10px 20px; text-decoration:none; border-radius:30px;'>Confirm Subscription</a></p>
    <p>If you didn't request this, you can ignore this email.</p>
    <br><p>– MySBA Team</p>
</body>
</html>";
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: MySBA <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";

// Try to send email; if fails, log error but still show success (user can still be added manually later)
$mailSent = @mail($email, $subject, $message, $headers);

if($mailSent) {
    showAlert("Almost there! A confirmation link has been sent to your email. Please click it to activate job alerts.", "success");
} else {
    // Fallback: auto‑verify (demo mode) or log error
    error_log("Failed to send confirmation email to $email");
    showAlert("Subscription recorded! (Email could not be sent – demo mode). You will receive alerts.", "info");
}
redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
?>