<?php
require_once 'config/database.php';

if($_SERVER['REQUEST_METHOD'] != 'POST') redirect('admin_register.php');

$phone = preg_replace('/[^0-9]/', '', trim($_POST['phone']));
if(strlen($phone) != 10) {
    $_SESSION['admin_phone_error'] = "Enter 10 digits";
    redirect('admin_register.php');
}

// No check for existing admin – registration always allows new phone
$otp = sprintf("%06d", mt_rand(1, 999999));
$expires_at = date('Y-m-d H:i:s', time() + 600);
$pdo->prepare("DELETE FROM admin_otp WHERE phone = ?")->execute([$phone]);
$stmt = $pdo->prepare("INSERT INTO admin_otp (phone, otp, expires_at) VALUES (?, ?, ?)");
$stmt->execute([$phone, $otp, $expires_at]);

$_SESSION['admin_otp_sent'] = true;
$_SESSION['admin_phone_temp'] = $phone;
$_SESSION['admin_otp_demo'] = $otp;

redirect('admin_register_verify.php');
?>