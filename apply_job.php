<?php
require_once 'config/database.php';
if(!isLoggedIn() || !isRole('job_seeker')) redirect('login.php');

$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(!$job_id) {
    showAlert("Invalid job.", "danger");
    redirect('jobs.php');
}

// Check if already applied
$existing = $pdo->prepare("SELECT id FROM applications WHERE job_id = ? AND seeker_id = ?");
$existing->execute([$job_id, $_SESSION['user_id']]);
if($existing->fetch()) {
    showAlert("You have already applied for this job.", "warning");
    redirect('jobs.php');
}

// Initialize variables
$cover_letter = trim($_POST['cover_letter'] ?? '');
$resume_path = null; // default

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle file upload
    if(isset($_FILES['resume']) && $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Check for upload errors
        if($_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE   => "The uploaded file exceeds the upload_max_filesize directive.",
                UPLOAD_ERR_FORM_SIZE  => "The uploaded file exceeds the MAX_FILE_SIZE directive.",
                UPLOAD_ERR_PARTIAL    => "The uploaded file was only partially uploaded.",
                UPLOAD_ERR_NO_FILE    => "No file was uploaded.",
                UPLOAD_ERR_NO_TMP_DIR => "Missing a temporary folder.",
                UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk.",
                UPLOAD_ERR_EXTENSION  => "A PHP extension stopped the file upload."
            ];
            $error_msg = $upload_errors[$_FILES['resume']['error']] ?? "Unknown upload error.";
            showAlert($error_msg, "danger");
            redirect('apply_job.php?id=' . $job_id);
            exit;
        }

        // Validate file type
        $allowed = ['pdf', 'doc', 'docx'];
        $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, $allowed)) {
            showAlert("Only PDF, DOC, or DOCX files are allowed.", "danger");
            redirect('apply_job.php?id=' . $job_id);
            exit;
        }

        // Create upload directory if it doesn't exist
        $upload_dir = __DIR__ . '/assets/uploads/resumes/';
        if(!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate unique filename
        $resume_name = time() . '_' . $_SESSION['user_id'] . '.' . $ext;
        $upload_path = $upload_dir . $resume_name;

        // Move the uploaded file
        if(move_uploaded_file($_FILES['resume']['tmp_name'], $upload_path)) {
            $resume_path = 'assets/uploads/resumes/' . $resume_name; // relative path for DB
        } else {
            showAlert("Failed to upload resume. Please check folder permissions.", "danger");
            redirect('apply_job.php?id=' . $job_id);
            exit;
        }
    }

    // Insert application
    $stmt = $pdo->prepare("INSERT INTO applications (job_id, seeker_id, cover_letter, resume_path) VALUES (?, ?, ?, ?)");
    $stmt->execute([$job_id, $_SESSION['user_id'], $cover_letter, $resume_path]);

    showAlert("Application submitted successfully!", "success");
    redirect('my_applications.php');
}

// Display the form if not POST (get request)
$pageTitle = 'Apply for Job';
include 'includes/header.php';
?>
<div class="container py-5" style="max-width:700px;">
    <div class="card shadow border-0 rounded-4 p-4">
        <h2 class="fw-bold">Submit Application</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Cover Letter</label>
                <textarea name="cover_letter" class="form-control" rows="5" required></textarea>
            </div>
            <div class="mb-3">
                <label>Upload Resume (PDF/DOC/DOCX)</label>
                <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                <small class="text-muted">Optional, but highly recommended.</small>
            </div>
            <button type="submit" class="btn btn-orange rounded-pill">Submit Application</button>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>