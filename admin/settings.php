<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

// Process form submission (POST to same page)
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach($_POST as $key => $value) {
        $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?")->execute([$key, $value, $value]);
    }
    showAlert("Settings updated successfully.", "success");
    redirect('settings.php');
}

// Fetch current settings
$settings = [];
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
while($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$pageTitle = 'Site Settings';
include '../includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <div class="col-md-2 mb-4">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-4"><i class="bi bi-gear"></i> Site Settings</h2>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Site Name</label>
                                <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'MySBA'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tagline</label>
                                <input type="text" name="site_tagline" class="form-control" value="<?php echo htmlspecialchars($settings['site_tagline'] ?? 'Aatmanirbhar Job Portal'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Contact Email</label>
                                <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email'] ?? 'info@mysba.com'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Contact Phone</label>
                                <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? '+91-XXXXXXXXXX'); ?>">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold">Address</label>
                                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($settings['address'] ?? 'New Delhi, India'); ?></textarea>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Facebook URL</label>
                                <input type="url" name="facebook_url" class="form-control" value="<?php echo htmlspecialchars($settings['facebook_url'] ?? '#'); ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Twitter URL</label>
                                <input type="url" name="twitter_url" class="form-control" value="<?php echo htmlspecialchars($settings['twitter_url'] ?? '#'); ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="form-control" value="<?php echo htmlspecialchars($settings['linkedin_url'] ?? '#'); ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-semibold">Instagram URL</label>
                                <input type="url" name="instagram_url" class="form-control" value="<?php echo htmlspecialchars($settings['instagram_url'] ?? '#'); ?>">
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-orange rounded-pill px-4"><i class="bi bi-save"></i> Save Settings</button>
                            <a href="index.php" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>