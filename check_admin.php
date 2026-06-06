<?php
require_once 'config/database.php';
echo "<pre>";
echo "Logged in: " . (isLoggedIn() ? "Yes" : "No") . "\n";
echo "User role from session: " . ($_SESSION['user_role'] ?? 'NOT SET') . "\n";
echo "isAdmin(): " . (isAdmin() ? "True" : "False") . "\n";
echo "Session data: ";
print_r($_SESSION);
echo "</pre>";
?>