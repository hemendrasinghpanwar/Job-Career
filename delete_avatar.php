<?php
require_once 'config/database.php';
header('Content-Type: application/json');

if(!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$avatar = $stmt->fetchColumn();

if($avatar && $avatar != 'default-avatar.png') {
    @unlink(__DIR__ . '/assets/uploads/avatars/' . $avatar);
}
$pdo->prepare("UPDATE users SET avatar = 'default-avatar.png' WHERE id = ?")->execute([$user_id]);
echo json_encode(['success' => true]);
?>