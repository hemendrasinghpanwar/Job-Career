<?php
require_once 'config/database.php';
header('Content-Type: application/json');

if(!isLoggedIn() || !isRole('job_seeker')) {
    echo json_encode(['success' => false, 'message' => 'Please login as job seeker']);
    exit;
}

$user_id = $_SESSION['user_id'];
$job_id = isset($_POST['job_id']) ? (int)$_POST['job_id'] : 0;

if(!$job_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid job']);
    exit;
}

// Check if already saved
$stmt = $pdo->prepare("SELECT id FROM saved_jobs WHERE user_id = ? AND job_id = ?");
$stmt->execute([$user_id, $job_id]);
$exists = $stmt->fetch();

if($exists) {
    // Unsave
    $pdo->prepare("DELETE FROM saved_jobs WHERE user_id = ? AND job_id = ?")->execute([$user_id, $job_id]);
    echo json_encode(['success' => true, 'action' => 'unsaved', 'message' => 'Job removed from saved']);
} else {
    // Save
    $pdo->prepare("INSERT INTO saved_jobs (user_id, job_id) VALUES (?, ?)")->execute([$user_id, $job_id]);
    echo json_encode(['success' => true, 'action' => 'saved', 'message' => 'Job saved']);
}
?>