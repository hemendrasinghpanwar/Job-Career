<?php
require_once 'config/database.php';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?,?,?,?)");
    $stmt->execute([$name, $email, $subject, $message]);
    showAlert("Thank you for contacting us. We will get back to you soon.", "success");
    redirect('contact.php');
}
$pageTitle = 'Contact Us';
include 'includes/header.php';
?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="card shadow border-0 rounded-4 p-4">
                <h2 class="fw-bold text-center mb-4">Contact <span style="color:var(--orange);">Us</span></h2>
                <form method="POST">
                    <div class="mb-3"><label>Your Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label>Email Address</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label>Subject</label><input type="text" name="subject" class="form-control" required></div>
                    <div class="mb-3"><label>Message</label><textarea name="message" rows="5" class="form-control" required></textarea></div>
                    <button type="submit" class="btn btn-orange w-100 rounded-pill">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>