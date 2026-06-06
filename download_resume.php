<?php
require_once 'config/database.php';

// Only logged-in job providers can access
if(!isLoggedIn() || !isRole('job_provider')) {
    showAlert("Access denied.", "danger");
    redirect('login.php');
}

$file_path = isset($_GET['file']) ? $_GET['file'] : '';
$app_id = isset($_GET['app_id']) ? (int)$_GET['app_id'] : 0;

if(empty($file_path) || !$app_id) {
    die("Invalid request.");
}

// Verify that this application belongs to a job posted by this provider
$stmt = $pdo->prepare("
    SELECT a.resume_path, j.posted_by 
    FROM applications a 
    JOIN jobs j ON a.job_id = j.id 
    WHERE a.id = ? AND j.posted_by = ?
");
$stmt->execute([$app_id, $_SESSION['user_id']]);
$app = $stmt->fetch();

if(!$app || $app['resume_path'] !== $file_path) {
    die("You are not authorized to view this resume.");
}

$full_path = __DIR__ . '/' . $file_path;
if(!file_exists($full_path)) {
    die("File not found.");
}

// Get file extension and set correct MIME type
$ext = strtolower(pathinfo($full_path, PATHINFO_EXTENSION));
$mime_types = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];
$content_type = $mime_types[$ext] ?? 'application/octet-stream';

header('Content-Type: ' . $content_type);
header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
header('Content-Length: ' . filesize($full_path));
readfile($full_path);
exit;
?>