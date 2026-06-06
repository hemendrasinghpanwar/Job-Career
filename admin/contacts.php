<?php
require_once '../config/database.php';
if(!isLoggedIn() || !isAdmin()) redirect('../admin_login.php');

// Mark all unread messages as read
$pdo->prepare("UPDATE contacts SET is_read = 1 WHERE is_read = 0")->execute();

$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Contact Messages';
include '../includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 my-4">
    <div class="row">
        <!-- Narrow Sidebar -->
        <div class="col-md-2 mb-4">
            <?php include '../includes/admin_sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">
            <!-- Description Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2"><i class="bi bi-envelope me-2" style="color: var(--orange);"></i> Contact Messages</h2>
                    <p class="text-muted">View messages sent through the contact form. All messages are automatically marked as read once viewed. You can reply directly to the user's email address.</p>
                </div>
            </div>

            <!-- Messages Table -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-table"></i> All Messages</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Received</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($contacts)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No contact messages yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($contacts as $c): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($c['name']); ?></td>
                                            <td>
                                                <a href="mailto:<?php echo htmlspecialchars($c['email']); ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($c['email']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars($c['subject']); ?></td>
                                            <td><?php echo nl2br(htmlspecialchars($c['message'])); ?></td>
                                            <td><?php echo date('d M Y, h:i A', strtotime($c['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>