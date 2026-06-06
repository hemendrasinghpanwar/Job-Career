<?php
require_once 'config/database.php';
$term = isset($_GET['term']) ? trim($_GET['term']) : '';
if(strlen($term) < 2) exit;
$stmt = $pdo->prepare("SELECT title, company FROM jobs WHERE title LIKE ? AND is_active = 1 LIMIT 10");
$stmt->execute(["%$term%"]);
$results = $stmt->fetchAll();
header('Content-Type: application/json');
echo json_encode($results);
?>