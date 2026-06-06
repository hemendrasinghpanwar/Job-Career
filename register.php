<?php
require_once 'config/database.php';

// If already logged in, redirect to dashboard
if(isLoggedIn()) redirect('dashboard.php');

// Get next available member ID
$stmt = $pdo->query("SELECT MAX(member_id) FROM users");
$next_member_id = ($stmt->fetchColumn() ?: 0) + 1;

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    
    // Validation
    if(empty($name)) $errors[] = "Name is required";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if(strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if($password !== $confirm) $errors[] = "Passwords do not match";
    if(!in_array($role, ['job_seeker', 'job_provider'])) $errors[] = "Invalid role selected";
    
    // Check if email already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if($check->fetch()) $errors[] = "Email already registered. Please login.";
    
    // Optional: check if phone already exists
    if(!empty($phone)) {
        $checkPhone = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
        $checkPhone->execute([$phone]);
        if($checkPhone->fetch()) $errors[] = "Phone number already registered.";
    }
    
    if(empty($errors)) {
        // Hash the password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (member_id, name, email, password, role, phone, location) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if($stmt->execute([$next_member_id, $name, $email, $hashed, $role, $phone, $location])) {
            showAlert("Registration successful! Please login.", "success");
            redirect('login.php');
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}

$pageTitle = 'Register';
include 'includes/header.php';
?>

<div class="container py-5" style="max-width: 550px;">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-4 text-center border-0">
            <h2 class="fw-bold mb-0">Create Account</h2>
            <p class="text-muted">Join MySBA community today</p>
        </div>
        <div class="card-body p-4">
            <?php if(!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0"><?php foreach($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Full Name *</label>
                        <input type="text" name="name" class="form-control form-control-lg rounded-pill" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Email Address *</label>
                        <input type="email" name="email" class="form-control form-control-lg rounded-pill" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Password *</label>
                        <input type="password" name="password" class="form-control form-control-lg rounded-pill" required>
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Confirm Password *</label>
                        <input type="password" name="confirm_password" class="form-control form-control-lg rounded-pill" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">I am a *</label>
                        <select name="role" class="form-select form-select-lg rounded-pill" required>
                            <option value="job_seeker">Job Seeker (Looking for jobs)</option>
                            <option value="job_provider">Job Provider (Hiring)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="tel" name="phone" class="form-control form-control-lg rounded-pill" placeholder="9876543210">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Location</label>
                        <input type="text" name="location" class="form-control form-control-lg rounded-pill" placeholder="e.g., Mumbai, Delhi NCR">
                    </div>
                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-orange w-100 py-3 rounded-pill fw-bold">Create Account <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </form>
            <div class="text-center mt-4">
                <p class="mb-0">Already have an account? <a href="login.php" class="text-decoration-none fw-semibold" style="color: var(--orange);">Login here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>