<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

// Handle add category
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $icon = trim($_POST['icon']);
    if(!empty($name)) {
        $pdo->prepare("INSERT INTO categories (name, icon) VALUES (?, ?)")->execute([$name, $icon]);
        showAlert("Category added successfully.", "success");
        redirect('categories.php');
    }
}

// Handle delete category
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    showAlert("Category deleted.", "success");
    redirect('categories.php');
}

// Fetch all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$pageTitle = 'Manage Categories';
include '../includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <!-- Narrow Sidebar (col-md-2) -->
        <div class="col-md-2 mb-4">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>

        <!-- Main Content (col-md-10) -->
        <div class="col-md-10">
            <!-- Description Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2"><i class="bi bi-tags me-2" style="color: var(--orange);"></i> Job Categories</h2>
                    <p class="text-muted">Manage job categories used across the portal. Categories help job seekers filter jobs by industry. Add new categories or delete unused ones.</p>
                </div>
            </div>

            <!-- Add Category Form -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle"></i> Add New Category</h5>
                    <form method="POST" class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="name" class="form-control" placeholder="Category Name (e.g., IT & Software)" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="icon" class="form-control" placeholder="Bootstrap icon (e.g., bi-code-slash)">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="add" class="btn btn-orange w-100 rounded-pill">Add Category</button>
                        </div>
                    </form>
                    <small class="text-muted mt-2 d-block">Icon example: <code>bi-truck</code>, <code>bi-briefcase</code>. Leave empty for default.</small>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-table"></i> Existing Categories</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr><th>ID</th><th>Name</th><th>Icon</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php if(empty($categories)): ?>
                                    <tr><td colspan="4" class="text-center">No categories found. Add your first category above.</td></tr>
                                <?php else: ?>
                                    <?php foreach($categories as $c): ?>
                                        <tr>
                                            <td><?php echo $c['id']; ?></td>
                                            <td><?php echo htmlspecialchars($c['name']); ?></td>
                                            <td><code><?php echo htmlspecialchars($c['icon']); ?></code></td>
                                            <td>
                                                <a href="?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Delete this category? It will not delete jobs, only the category label.')">
                                                    <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>