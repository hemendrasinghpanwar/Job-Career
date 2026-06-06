<?php
require_once 'config/database.php';
header('Content-Type: application/json');

if(!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$location = isset($_POST['location']) ? trim($_POST['location']) : '';
$bio = isset($_POST['bio']) ? trim($_POST['bio']) : '';

if(empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Name cannot be empty']);
    exit;
}

$stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, location = ?, bio = ? WHERE id = ?");
$stmt->execute([$name, $phone, $location, $bio, $user_id]);

$_SESSION['user_name'] = $name;

echo json_encode(['success' => true, 'message' => 'Profile updated']);
?>