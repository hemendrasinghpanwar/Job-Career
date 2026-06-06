<?php
require_once 'config/database.php';
if(!isLoggedIn()) redirect('login.php');

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if(!$user) redirect('logout.php');

// Build current avatar URL with file existence check
$current_avatar = 'https://placehold.co/120x120/F66B28/white?text=' . urlencode(substr($user['name'], 0, 1));
if (!empty($user['avatar']) && $user['avatar'] != 'default-avatar.png') {
    $avatar_path = __DIR__ . '/assets/uploads/avatars/' . $user['avatar'];
    if (file_exists($avatar_path)) {
        $current_avatar = BASE_URL . 'assets/uploads/avatars/' . $user['avatar'];
    }
}

$pageTitle = 'Edit Profile';
include 'includes/header.php';
?>

<div class="container my-5" style="max-width:700px;">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-white py-4">
            <h2 class="fw-bold mb-0">Edit Profile</h2>
        </div>
        <div class="card-body p-4">
            <div id="uploadMessage"></div>
            
            <!-- Avatar section with one-click upload -->
            <div class="text-center mb-4">
                <img src="<?php echo $current_avatar; ?>" id="avatarPreview" class="rounded-circle border border-3 border-orange mb-2" width="120" height="120" style="object-fit: cover;">
                <div class="mt-2">
                    <label class="btn btn-orange btn-sm rounded-pill">
                        <i class="bi bi-cloud-upload"></i> One‑Click Upload
                        <input type="file" id="avatarUpload" accept="image/*" style="display:none;">
                    </label>
                    <?php if(!empty($user['avatar']) && $user['avatar'] != 'default-avatar.png' && file_exists(__DIR__ . '/assets/uploads/avatars/' . $user['avatar'])): ?>
                        <button id="removeAvatarBtn" class="btn btn-outline-danger btn-sm rounded-pill"><i class="bi bi-trash"></i> Remove</button>
                    <?php endif; ?>
                </div>
                <div id="uploadProgress" class="mt-2" style="display:none;">
                    <div class="spinner-border spinner-border-sm text-orange" role="status"></div> Uploading...
                </div>
            </div>
            
            <!-- Profile text form (submitted via AJAX) -->
            <form id="profileForm">
                <div class="mb-3"><label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="name" id="fullName" class="form-control rounded-pill" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Email (cannot change)</label>
                    <input type="email" class="form-control rounded-pill" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Phone Number</label>
                    <input type="tel" name="phone" id="phone" class="form-control rounded-pill" value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Location</label>
                    <input type="text" name="location" id="location" class="form-control rounded-pill" value="<?php echo htmlspecialchars($user['location']); ?>">
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Bio / About You</label>
                    <textarea name="bio" id="bio" rows="4" class="form-control"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="btn btn-orange rounded-pill px-4">Save Profile</button>
                <a href="profile.php" class="btn btn-secondary rounded-pill px-4">Cancel</a>
            </form>
        </div>
    </div>
</div>

<script>
    // One-click avatar upload (AJAX)
    const fileInput = document.getElementById('avatarUpload');
    const preview = document.getElementById('avatarPreview');
    const progressDiv = document.getElementById('uploadProgress');
    const messageDiv = document.getElementById('uploadMessage');
    const removeBtn = document.getElementById('removeAvatarBtn');
    
    document.querySelector('label.btn-orange').addEventListener('click', function(e) {
        fileInput.click();
    });
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if(!file) return;
        const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if(!allowed.includes(file.type)) {
            showMessage('Only JPG, PNG, GIF, WEBP allowed', 'danger');
            return;
        }
        // preview
        const reader = new FileReader();
        reader.onload = function(ev) { preview.src = ev.target.result; };
        reader.readAsDataURL(file);
        
        progressDiv.style.display = 'block';
        const formData = new FormData();
        formData.append('avatar', file);
        
        fetch('upload_avatar.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            progressDiv.style.display = 'none';
            if(data.success) {
                showMessage('Profile picture updated!', 'success');
                preview.src = data.image_url + '?t=' + new Date().getTime();
                if(!removeBtn && document.querySelector('.btn-outline-danger') === null) {
                    const container = document.querySelector('.mt-2');
                    const newBtn = document.createElement('button');
                    newBtn.id = 'removeAvatarBtn';
                    newBtn.className = 'btn btn-outline-danger btn-sm rounded-pill';
                    newBtn.innerHTML = '<i class="bi bi-trash"></i> Remove';
                    container.appendChild(newBtn);
                    location.reload(); // reload to show remove button
                }
            } else {
                showMessage(data.message || 'Upload failed', 'danger');
                preview.src = '<?php echo addslashes($current_avatar); ?>';
            }
        })
        .catch(() => {
            progressDiv.style.display = 'none';
            showMessage('Network error', 'danger');
            preview.src = '<?php echo addslashes($current_avatar); ?>';
        });
    });
    
    if(removeBtn) {
        removeBtn.addEventListener('click', function() {
            if(confirm('Remove your profile picture?')) {
                fetch('delete_avatar.php', { method: 'POST' })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        preview.src = 'https://placehold.co/120x120/F66B28/white?text=<?php echo urlencode(substr($user['name'],0,1)); ?>';
                        removeBtn.remove();
                        showMessage('Profile picture removed', 'success');
                    } else {
                        showMessage('Failed to remove', 'danger');
                    }
                });
            }
        });
    }
    
    // Submit text fields via AJAX
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('update_profile.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                showMessage(data.message, 'success');
                // update navbar name
                const newName = document.getElementById('fullName').value;
                const navBtn = document.querySelector('.dropdown-toggle');
                if(navBtn) navBtn.innerHTML = '<i class="bi bi-person-circle"></i> ' + newName;
            } else {
                showMessage(data.message, 'danger');
            }
        })
        .catch(() => showMessage('Network error', 'danger'));
    });
    
    function showMessage(msg, type) {
        messageDiv.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show">${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
        setTimeout(() => { messageDiv.innerHTML = ''; }, 3000);
    }
</script>

<?php include 'includes/footer.php'; ?>