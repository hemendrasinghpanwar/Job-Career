<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isRole('job_provider')) redirect('login.php');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT id FROM jobs WHERE id = ? AND posted_by = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
if($stmt->fetch()) {
    $pdo->prepare("DELETE FROM jobs WHERE id = ?")->execute([$id]);
    showAlert("Job deleted successfully", "success");
} else {
    showAlert("Job not found", "danger");
}
redirect('my_jobs.php');
?>