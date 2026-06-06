<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isRole('job_seeker')) redirect('login.php');
$apps = $pdo->prepare("SELECT a.*, j.title, j.company, j.location, j.job_type FROM applications a JOIN jobs j ON a.job_id = j.id WHERE a.seeker_id = ? ORDER BY a.applied_at DESC");
$apps->execute([$_SESSION['user_id']]);
$pageTitle = 'My Applications';
include 'includes/header.php';
?>
<div class="container my-5">
    <h1 class="fw-bold mb-4">My Applications</h1>
    <?php if($apps->rowCount() == 0): ?>
        <div class="alert alert-info">You haven't applied for any jobs yet.</div>
    <?php else: ?>
        <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Job Title</th><th>Company</th><th>Applied On</th><th>Status</th><th>Action</th></tr></thead><tbody>
        <?php while($app = $apps->fetch()): ?>
            <tr><td><?php echo htmlspecialchars($app['title']); ?></td><td><?php echo htmlspecialchars($app['company']); ?></td><td><?php echo date('d M Y', strtotime($app['applied_at'])); ?></td><td><?php echo getApplicationStatusBadge($app['status']); ?></td><td><a href="job_details.php?id=<?php echo $app['job_id']; ?>" class="btn btn-sm btn-outline-orange rounded-pill">View Job</a></td></tr>
        <?php endwhile; ?>
        </tbody></table></div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>