<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

// Toggle user active status (GET request – safe)
if(isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    showAlert("User status toggled.", "success");
    redirect('users.php');
}

// Delete user (POST request)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_user'])) {
    $id = (int)$_POST['user_id'];
    if($id == $_SESSION['user_id']) {
        showAlert("You cannot delete your own account.", "danger");
    } else {
        // Delete related records
        $pdo->prepare("DELETE FROM applications WHERE seeker_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM saved_jobs WHERE user_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM jobs WHERE posted_by = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
        showAlert("User deleted successfully.", "success");
    }
    redirect('users.php');
}

// Fetch all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Manage Users';
include '../includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <div class="col-md-2 mb-4">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2"><i class="bi bi-people me-2" style="color: var(--orange);"></i> Manage Users</h2>
                    <p class="text-muted">View, edit, activate/deactivate, or delete user accounts. Use the toggle button to change status.</p>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold">Users</h1>
                <a href="add_user.php" class="btn btn-orange rounded-pill"><i class="bi bi-person-plus"></i> Add New</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Member ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php if(empty($users)): ?>
                            <tr><td colspan="8" class="text-center">No users found. <a href="add_user.php">Add your first user</a></td></tr>
                        <?php else: ?>
                            <?php foreach($users as $user): ?>
                                <form method="POST" style="display: inline;"> <!-- DELETE form per row -->
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo $user['member_id'] ?? '-'; ?></td>
                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['phone'] ?? ''); ?></td>
                                        <td><?php echo ucfirst($user['role']); ?></td>
                                        <td><?php echo $user['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'; ?></td>
                                        <td>
                                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <a href="?toggle=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-secondary" title="Toggle Status" onclick="return confirm('Change user status?')"><i class="bi bi-arrow-repeat"></i></a>
                                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                                                <button type="submit" name="delete_user" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this user permanently? All their jobs and applications will be removed.')"><i class="bi bi-trash"></i></button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </form>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>