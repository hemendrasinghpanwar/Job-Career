<?php
require_once 'config/database.php';
header('Content-Type: application/json');

if(!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_FILES['avatar'])) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded']);
    exit;
}

$file = $_FILES['avatar'];
$allowed = ['jpg','jpeg','png','gif','webp'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if(!in_array($ext, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid image type']);
    exit;
}

$stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$old_avatar = $stmt->fetchColumn();

$new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
$upload_dir = __DIR__ . '/assets/uploads/avatars/';
if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

$upload_path = $upload_dir . $new_filename;
if(move_uploaded_file($file['tmp_name'], $upload_path)) {
    if($old_avatar && $old_avatar != 'default-avatar.png') {
        @unlink($upload_dir . $old_avatar);
    }
    $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?")->execute([$new_filename, $user_id]);
    $image_url = BASE_URL . 'assets/uploads/avatars/' . $new_filename;
    echo json_encode(['success' => true, 'image_url' => $image_url]);
} else {
    echo json_encode(['success' => false, 'message' => 'Move failed']);
}
?>