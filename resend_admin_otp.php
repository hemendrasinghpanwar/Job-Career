<?php
require_once 'config/database.php';

if(!isset($_SESSION['admin_otp_sent']) || !isset($_SESSION['admin_phone_temp'])) {
    redirect('admin_register.php');
}

$phone = $_SESSION['admin_phone_temp'];
$otp = sprintf("%06d", mt_rand(1, 999999));
$expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));
$pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
$stmt = $pdo->prepare("INSERT INTO admin_otp (phone, otp, expires_at) VALUES (?, ?, ?)");
$stmt->execute([$phone, $otp, $expires_at]);
$_SESSION['admin_otp_demo'] = $otp;
showAlert("New OTP sent.", "success");
redirect('admin_verify_otp.php');
?>