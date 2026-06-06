<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) {
    showAlert("Access denied. Admins only.", "danger");
    redirect('../admin_login.php');
}

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(!$job_id) redirect('jobs.php');

$stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->execute([$job_id]);
$job = $stmt->fetch();
if(!$job) {
    showAlert("Job not found.", "danger");
    redirect('jobs.php');
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $company = trim($_POST['company']);
    $location = trim($_POST['location']);
    $category_id = (int)$_POST['category_id'];
    $job_type = $_POST['job_type'];
    $experience_level = $_POST['experience_level'];
    $salary_min = !empty($_POST['salary_min']) ? (int)$_POST['salary_min'] : null;
    $salary_max = !empty($_POST['salary_max']) ? (int)$_POST['salary_max'] : null;
    $description = trim($_POST['description']);
    $requirements = trim($_POST['requirements']);
    $benefits = trim($_POST['benefits']);
    $expires_at = !empty($_POST['expires_at']) ? $_POST['expires_at'] : null;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if(empty($title)) $error = "Title is required";
    elseif(empty($company)) $error = "Company is required";
    elseif(empty($location)) $error = "Location is required";
    else {
        $update = $pdo->prepare("UPDATE jobs SET title=?, company=?, location=?, category_id=?, job_type=?, experience_level=?, salary_min=?, salary_max=?, description=?, requirements=?, benefits=?, expires_at=?, is_active=? WHERE id=?");
        $update->execute([$title, $company, $location, $category_id, $job_type, $experience_level, $salary_min, $salary_max, $description, $requirements, $benefits, $expires_at, $is_active, $job_id]);
        $success = "Job updated successfully!";
        // Refresh job data
        $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
        $stmt->execute([$job_id]);
        $job = $stmt->fetch();
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$pageTitle = 'Edit Job';
include '../includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <div class="col-md-2 mb-4">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h2 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Edit Job</h2>
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label>Job Title *</label><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($job['title']); ?>" required></div>
                        <div class="col-md-6 mb-3"><label>Company *</label><input type="text" name="company" class="form-control" value="<?php echo htmlspecialchars($job['company']); ?>" required></div>
                        <div class="col-md-6 mb-3"><label>Location *</label><input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($job['location']); ?>" required></div>
                        <div class="col-md-6 mb-3"><label>Category</label><select name="category_id" class="form-select"><option value="">Select</option><?php foreach($categories as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo $job['category_id']==$c['id']?'selected':''; ?>><?php echo $c['name']; ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4 mb-3"><label>Job Type</label><select name="job_type" class="form-select"><?php $types=['full-time','part-time','contract','internship','remote']; foreach($types as $t): ?><option <?php echo $job['job_type']==$t?'selected':''; ?>><?php echo ucfirst($t); ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4 mb-3"><label>Experience Level</label><select name="experience_level" class="form-select"><?php $levels=['entry','mid','senior','executive']; foreach($levels as $l): ?><option <?php echo $job['experience_level']==$l?'selected':''; ?>><?php echo ucfirst($l); ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4 mb-3"><label>Expiry Date</label><input type="date" name="expires_at" class="form-control" value="<?php echo $job['expires_at']; ?>"></div>
                        <div class="col-md-6 mb-3"><label>Min Salary (₹)</label><input type="number" name="salary_min" class="form-control" value="<?php echo $job['salary_min']; ?>"></div>
                        <div class="col-md-6 mb-3"><label>Max Salary (₹)</label><input type="number" name="salary_max" class="form-control" value="<?php echo $job['salary_max']; ?>"></div>
                        <div class="col-12 mb-3"><label>Description</label><textarea name="description" rows="5" class="form-control" required><?php echo htmlspecialchars($job['description']); ?></textarea></div>
                        <div class="col-12 mb-3"><label>Requirements</label><textarea name="requirements" rows="4" class="form-control"><?php echo htmlspecialchars($job['requirements']); ?></textarea></div>
                        <div class="col-12 mb-3"><label>Benefits</label><textarea name="benefits" rows="3" class="form-control"><?php echo htmlspecialchars($job['benefits']); ?></textarea></div>
                        <div class="col-12 mb-3"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" <?php echo $job['is_active']?'checked':''; ?>><label class="form-check-label">Active (visible to job seekers)</label></div></div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-orange rounded-pill px-4"><i class="bi bi-save"></i> Save Changes</button>
                        <a href="jobs.php" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>