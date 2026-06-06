<?php
require_once 'config/database.php';

$email = isset($_GET['email']) ? urldecode($_GET['email']) : '';
$token = isset($_GET['token']) ? $_GET['token'] : '';

if(!$email || !$token) {
    die("Invalid confirmation link.");
}

$stmt = $pdo->prepare("SELECT id FROM job_alerts WHERE email = ? AND verification_token = ? AND verified = 0");
$stmt->execute([$email, $token]);
$alert = $stmt->fetch();

if($alert) {
    $pdo->prepare("UPDATE job_alerts SET verified = 1, verification_token = NULL WHERE email = ?")->execute([$email]);
    showAlert("Your job alert subscription is now confirmed! You will receive notifications.", "success");
} else {
    showAlert("Invalid or already confirmed link.", "danger");
}
redirect('index.php');
?>