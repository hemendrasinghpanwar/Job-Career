<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    
    if(empty($name)) $error = "Name required";
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = "Invalid email";
    elseif(strlen($password) < 6) $error = "Password min 6 characters";
    elseif($password !== $confirm) $error = "Passwords do not match";
    elseif(!in_array($role, ['job_seeker','job_provider'])) $error = "Invalid role";
    else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if($check->fetch()) {
            $error = "Email already registered";
        } else {
            $member = $pdo->query("SELECT MAX(member_id) FROM users")->fetchColumn() + 1;
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (member_id, name, email, password, role, phone, location, avatar, is_active) VALUES (?,?,?,?,?,?,?, 'default-avatar.png', 1)");
            if($stmt->execute([$member, $name, $email, $hashed, $role, $phone, $location])) {
                $success = "User created successfully!";
                $_POST = [];
            } else {
                $error = "Failed to create user.";
            }
        }
    }
}

$pageTitle = 'Add New User';
include '../includes/header.php';
?>
<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <div class="col-md-2 mb-4"><?php include '../includes/admin_sidebar.php'; ?></div>
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h2 class="fw-bold mb-4"><i class="bi bi-person-plus"></i> Add New User</h2>
                <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
                <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label>Full Name *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Email *</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Password *</label><input type="password" name="password" class="form-control" required><small>Min 6 chars</small></div>
                        <div class="col-md-6 mb-3"><label>Confirm Password *</label><input type="password" name="confirm_password" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Role *</label><select name="role" class="form-select"><option value="job_seeker">Job Seeker</option><option value="job_provider">Job Provider</option></select></div>
                        <div class="col-md-6 mb-3"><label>Phone</label><input type="tel" name="phone" class="form-control"></div>
                        <div class="col-12 mb-3"><label>Location</label><input type="text" name="location" class="form-control"></div>
                    </div>
                    <button type="submit" class="btn btn-orange rounded-pill">Create User</button>
                    <a href="users.php" class="btn btn-secondary rounded-pill">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>