<?php
http_response_code(404);
$pageTitle = 'Page Not Found';
include 'includes/header.php';
?>
<div class="container my-5 text-center py-5">
    <i class="bi bi-emoji-frown fs-1" style="font-size:5rem; color:var(--orange);"></i>
    <h1 class="display-4 fw-bold mt-3">404</h1>
    <h3 class="mb-3">Oops! Page not found</h3>
    <p class="text-muted">The page you are looking for might have been removed or is temporarily unavailable.</p>
    <a href="<?php echo BASE_URL; ?>" class="btn btn-orange rounded-pill px-4"><i class="bi bi-house"></i> Back to Home</a>
</div>
<?php include 'includes/footer.php'; ?>