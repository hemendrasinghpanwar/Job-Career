<?php
require_once 'config/database.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$job_type = isset($_GET['job_type']) ? trim($_GET['job_type']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;
$query = "SELECT j.*, u.name as employer_name, c.name as category_name FROM jobs j JOIN users u ON j.posted_by = u.id LEFT JOIN categories c ON j.category_id = c.id WHERE j.is_active = 1 AND (j.expires_at IS NULL OR j.expires_at >= CURDATE())";
$count_query = "SELECT COUNT(*) FROM jobs j WHERE j.is_active = 1 AND (j.expires_at IS NULL OR j.expires_at >= CURDATE())";
$params = [];
if($search) { $query .= " AND (j.title LIKE ? OR j.company LIKE ? OR j.location LIKE ?)"; $count_query .= " AND (j.title LIKE ? OR j.company LIKE ? OR j.location LIKE ?)"; $p = "%$search%"; $params = array_merge($params, [$p,$p,$p]); }
if($category) { $query .= " AND j.category_id = ?"; $count_query .= " AND j.category_id = ?"; $params[] = $category; }
if($location) { $query .= " AND j.location LIKE ?"; $count_query .= " AND j.location LIKE ?"; $params[] = "%$location%"; }
if($job_type) { $query .= " AND j.job_type = ?"; $count_query .= " AND j.job_type = ?"; $params[] = $job_type; }
$query .= " ORDER BY j.created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query); $stmt->execute($params); $jobs = $stmt->fetchAll();
$count_stmt = $pdo->prepare($count_query); $count_stmt->execute($params); $total = $count_stmt->fetchColumn(); $total_pages = ceil($total / $limit);
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pageTitle = 'Browse Jobs';
include 'includes/header.php';
?>
<div class="container my-5">
    <div class="text-center mb-4"><h1 class="fw-bold">Browse <span style="color:var(--orange);">Jobs</span></h1><p class="text-secondary">Find your dream job from thousands of opportunities</p></div>
    <div class="card shadow-sm border-0 rounded-4 mb-5"><div class="card-body p-4">
        <form method="GET" action="jobs.php" class="row g-3">
            <div class="col-md-4"><div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input type="text" name="search" class="form-control border-start-0" placeholder="Job title, company..." value="<?php echo htmlspecialchars($search); ?>"></div></div>
            <div class="col-md-3"><select name="category" class="form-select"><option value="0">All Categories</option><?php foreach($categories as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo $category==$c['id']?'selected':''; ?>><?php echo $c['name']; ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><input type="text" name="location" class="form-control" placeholder="Location" value="<?php echo htmlspecialchars($location); ?>"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-orange w-100 rounded-pill">Search</button></div>
        </form>
    </div></div>
    <?php if(empty($jobs)): ?>
    <div class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><h3 class="mt-3">No jobs found</h3><a href="jobs.php" class="btn btn-outline-orange rounded-pill">Clear Filters</a></div>
    <?php else: ?>
    <div class="row g-4"><?php foreach($jobs as $job): ?>
        <div class="col-md-6 col-lg-4"><div class="job-card p-4"><div class="d-flex justify-content-between align-items-start mb-3"><div class="company-logo-placeholder"><i class="bi bi-building"></i></div><span class="badge bg-light text-dark"><?php echo str_replace('-',' ',$job['job_type']); ?></span></div>
        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($job['title']); ?></h5><div class="text-muted small mb-2"><i class="bi bi-building"></i> <?php echo htmlspecialchars($job['company']); ?> • <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?></div>
        <div class="mb-2"><span class="badge bg-success bg-opacity-10 text-success">💰 <?php echo formatSalary($job['salary_min'], $job['salary_max']); ?></span></div>
        <p class="small text-muted mb-3"><?php echo htmlspecialchars(substr($job['description'],0,100)).'...'; ?></p>
        <div class="d-flex justify-content-between align-items-center"><small class="text-muted"><i class="bi bi-clock"></i> Posted <?php echo timeAgo($job['created_at']); ?></small><a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-orange rounded-pill">View & Apply</a></div>
        </div></div>
    <?php endforeach; ?></div>
    <?php if($total_pages > 1): ?>
    <nav class="mt-5"><ul class="pagination justify-content-center"><?php for($i=1;$i<=$total_pages;$i++): ?><li class="page-item <?php echo $page==$i?'active':''; ?>"><a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&location=<?php echo urlencode($location); ?>&job_type=<?php echo $job_type; ?>"><?php echo $i; ?></a></li><?php endfor; ?></ul></nav>
    <?php endif; endif; ?>
</div>
<?php include 'includes/footer.php'; ?>