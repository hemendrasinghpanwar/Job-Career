<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isRole('job_provider')) redirect('login.php');

$app_id = (int)$_POST['app_id'];
$job_id = (int)$_POST['job_id'];
$status = $_POST['status'];

$pdo->prepare("UPDATE applications SET status = ? WHERE id = ?")->execute([$status, $app_id]);
showAlert("Application status updated.", "success");
redirect("applicants.php?job_id=" . $job_id);
?>