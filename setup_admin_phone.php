<?php
require_once 'config/database.php';

// Debugging – remove after fixing (optional)
if(!isLoggedIn()) {
    showAlert("You are not logged in.", "danger");
    redirect('admin_login.php');
}

if(!isAdmin()) {
    showAlert("Access denied. You are logged in but your role is: " . ($_SESSION['user_role'] ?? 'none'), "danger");
    echo '<div class="container mt-3 text-center">
            <a href="logout.php" class="btn btn-danger">Logout and try again</a>
          </div>';
    include 'includes/footer.php';
    exit;
}

// Rest of your original code follows...
$admin_id = $_SESSION['user_id'];
$message = '';
$error = '';

// ... (keep the rest exactly as before)
?>