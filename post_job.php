<?php
require_once 'config/database.php';

// If not logged in, redirect to login
if(!isLoggedIn()) {
    showAlert("Please login as Job Provider to post jobs.", "warning");
    redirect('login.php');
}

// If logged in as job seeker, show switch message instead of form
if(isRole('job_seeker')) {
    $pageTitle = 'Switch to Job Provider';
    include 'includes/header.php';
    ?>
    <div class="container my-5" style="max-width: 600px;">
        <div class="card shadow border-0 rounded-4 text-center p-5">
            <i class="bi bi-exclamation-triangle-fill fs-1" style="color: var(--orange);"></i>
            <h3 class="fw-bold mt-3">You are logged in as a Job Seeker</h3>
            <p class="text-muted">To post a job, you need a Job Provider account.</p>
            <div class="mt-4">
                <a href="<?php echo BASE_URL; ?>logout.php?redirect=register&role=job_provider" class="btn btn-orange rounded-pill px-4">
                    <i class="bi bi-arrow-repeat"></i> Switch to Job Provider
                </a>
                <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-outline-secondary rounded-pill px-4 mt-2 mt-sm-0">
                    <i class="bi bi-house"></i> Go to Home
                </a>
            </div>
            <p class="small text-muted mt-4">Clicking "Switch" will log you out. You can then register as a Job Provider.</p>
        </div>
    </div>
    <?php
    include 'includes/footer.php';
    exit;
}

// --- Job Provider: Handle form submission ---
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
    
    $errors = [];
    if(empty($title)) $errors[] = "Job title is required";
    if(empty($company)) $errors[] = "Company name is required";
    if(empty($location)) $errors[] = "Location is required";
    if(empty($description)) $errors[] = "Job description is required";
    
    if(empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO jobs (title, company, location, category_id, job_type, experience_level, salary_min, salary_max, description, requirements, benefits, posted_by, expires_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $result = $stmt->execute([$title, $company, $location, $category_id, $job_type, $experience_level, $salary_min, $salary_max, $description, $requirements, $benefits, $_SESSION['user_id'], $expires_at]);
        
        if($result) {
            showAlert("Job posted successfully!", "success");
            redirect('my_jobs.php');
        } else {
            $error_message = "Failed to post job. Please try again.";
        }
    }
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$pageTitle = 'Post a New Job';
include 'includes/header.php';
?>

<div class="container my-5" style="max-width: 900px;">
    <div class="card shadow border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-4">
            <h2 class="fw-bold mb-0"><i class="bi bi-plus-circle"></i> Post a New Job</h2>
            <p class="text-muted mb-0">Fill in the details below to attract the best candidates</p>
        </div>
        <div class="card-body p-4">
            <?php if(!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach($errors as $err): ?>
                            <li><?php echo $err; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if(isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Job Title *</label>
                        <input type="text" name="title" class="form-control rounded-pill" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Company Name *</label>
                        <input type="text" name="company" class="form-control rounded-pill" value="<?php echo isset($_POST['company']) ? htmlspecialchars($_POST['company']) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Location *</label>
                        <input type="text" name="location" class="form-control rounded-pill" placeholder="e.g., Mumbai, Remote, Delhi NCR" value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category_id" class="form-select rounded-pill">
                            <option value="">Select Category</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Job Type</label>
                        <select name="job_type" class="form-select rounded-pill">
                            <option value="full-time" <?php echo (isset($_POST['job_type']) && $_POST['job_type'] == 'full-time') ? 'selected' : ''; ?>>Full-Time</option>
                            <option value="part-time" <?php echo (isset($_POST['job_type']) && $_POST['job_type'] == 'part-time') ? 'selected' : ''; ?>>Part-Time</option>
                            <option value="contract" <?php echo (isset($_POST['job_type']) && $_POST['job_type'] == 'contract') ? 'selected' : ''; ?>>Contract</option>
                            <option value="internship" <?php echo (isset($_POST['job_type']) && $_POST['job_type'] == 'internship') ? 'selected' : ''; ?>>Internship</option>
                            <option value="remote" <?php echo (isset($_POST['job_type']) && $_POST['job_type'] == 'remote') ? 'selected' : ''; ?>>Remote</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Experience Level</label>
                        <select name="experience_level" class="form-select rounded-pill">
                            <option value="entry" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'entry') ? 'selected' : ''; ?>>Entry Level</option>
                            <option value="mid" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'mid') ? 'selected' : ''; ?>>Mid Level</option>
                            <option value="senior" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'senior') ? 'selected' : ''; ?>>Senior Level</option>
                            <option value="executive" <?php echo (isset($_POST['experience_level']) && $_POST['experience_level'] == 'executive') ? 'selected' : ''; ?>>Executive</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Expiry Date</label>
                        <input type="date" name="expires_at" class="form-control rounded-pill" value="<?php echo isset($_POST['expires_at']) ? $_POST['expires_at'] : ''; ?>">
                        <small class="text-muted">Leave empty for no expiry</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Min Salary (₹)</label>
                        <input type="number" name="salary_min" class="form-control rounded-pill" placeholder="e.g., 25000" value="<?php echo isset($_POST['salary_min']) ? $_POST['salary_min'] : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Max Salary (₹)</label>
                        <input type="number" name="salary_max" class="form-control rounded-pill" placeholder="e.g., 50000" value="<?php echo isset($_POST['salary_max']) ? $_POST['salary_max'] : ''; ?>">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Job Description *</label>
                        <textarea name="description" rows="5" class="form-control" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        <small class="text-muted">Describe the role, responsibilities, and what makes this opportunity unique.</small>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Requirements / Qualifications</label>
                        <textarea name="requirements" rows="4" class="form-control"><?php echo isset($_POST['requirements']) ? htmlspecialchars($_POST['requirements']) : ''; ?></textarea>
                        <small class="text-muted">List required skills, education, experience (one per line or bullet points).</small>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Benefits & Perks</label>
                        <textarea name="benefits" rows="3" class="form-control"><?php echo isset($_POST['benefits']) ? htmlspecialchars($_POST['benefits']) : ''; ?></textarea>
                        <small class="text-muted">Mention any benefits like health insurance, flexible hours, etc.</small>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-orange rounded-pill px-4"><i class="bi bi-send"></i> Publish Job</button>
                    <a href="my_jobs.php" class="btn btn-secondary rounded-pill px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>