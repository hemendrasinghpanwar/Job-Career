<?php
require_once 'config/database.php';
$companies = $pdo->query("SELECT DISTINCT company, COUNT(*) as job_count FROM jobs WHERE is_active = 1 GROUP BY company ORDER BY job_count DESC LIMIT 50")->fetchAll();
$pageTitle = 'Top Companies';
include 'includes/header.php';
?>
<div class="container my-5">
    <h1 class="fw-bold text-center mb-4">Top <span style="color:var(--orange);">Companies</span> Hiring</h1>
    <div class="row g-4">
        <?php foreach($companies as $c): ?>
        <div class="col-md-3 col-6">
            <div class="dashboard-card text-center" onclick="location.href='jobs.php?search=<?php echo urlencode($c['company']); ?>'" style="cursor:pointer;">
                <i class="bi bi-building fs-1" style="color:var(--orange);"></i>
                <h6 class="mt-2 fw-bold"><?php echo htmlspecialchars($c['company']); ?></h6>
                <small class="text-muted"><?php echo $c['job_count']; ?> open positions</small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>