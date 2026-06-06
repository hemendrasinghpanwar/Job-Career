<?php
require_once 'config/database.php';
$categories = $pdo->query("SELECT c.*, COUNT(j.id) as job_count FROM categories c LEFT JOIN jobs j ON c.id = j.category_id AND j.is_active = 1 GROUP BY c.id ORDER BY c.name")->fetchAll();
$pageTitle = 'Job Categories';
include 'includes/header.php';
?>
<div class="container my-5">
    <h1 class="fw-bold text-center mb-4">Browse Jobs by <span style="color:var(--orange);">Category</span></h1>
    <div class="row g-4">
        <?php foreach($categories as $cat): ?>
        <div class="col-md-3 col-6">
            <div class="category-card" onclick="location.href='jobs.php?category=<?php echo $cat['id']; ?>'">
                <div class="category-icon"><i class="bi <?php echo $cat['icon']; ?>"></i></div>
                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($cat['name']); ?></h6>
                <small class="text-muted"><?php echo $cat['job_count']; ?> jobs</small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>