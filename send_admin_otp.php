<?php
require_once 'config/database.php';

if($_SERVER['REQUEST_METHOD'] != 'POST') redirect('admin_login.php');

$phone = preg_replace('/[^0-9]/', '', trim($_POST['phone']));
if(strlen($phone) != 10) {
    $_SESSION['admin_phone_error'] = "Enter 10 digits";
    redirect('admin_login.php');
}

// Check admin exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ? AND role = 'admin' AND is_active = 1");
$stmt->execute([$phone]);
$admin = $stmt->fetch();
if(!$admin) {
    $_SESSION['admin_phone_error'] = "No admin account found with this phone.";
    redirect('admin_login.php');
}

// Generate OTP
$otp = sprintf("%06d", mt_rand(1, 999999));
$expires_at_unix = time() + 600; // 10 minutes

// Store OTP using Unix timestamp (converted to MySQL datetime)
$expires_at_mysql = date('Y-m-d H:i:s', $expires_at_unix);
$pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
$stmt = $pdo->prepare("INSERT INTO admin_otp (phone, otp, expires_at) VALUES (?, ?, ?)");
$stmt->execute([$phone, $otp, $expires_at_mysql]);

// Store in session
$_SESSION['admin_otp_sent'] = true;
$_SESSION['admin_phone_temp'] = $phone;
$_SESSION['admin_otp_demo'] = $otp; // demo display

// Optional: send SMS via MSG91 (replace with your API key)
// send_sms_msg91($phone, $otp);

redirect('admin_verify_otp.php');
?>