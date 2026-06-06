<div class="dashboard-card p-2 p-md-3 sticky-top" style="top: 90px;">
    <h5 class="fw-bold mb-3"><i class="bi bi-grid"></i> Admin Menu</h5>
    <ul class="nav flex-column nav-pills">
        <li class="nav-item mb-2">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active bg-orange text-white' : 'text-dark'; ?>" href="index.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active bg-orange text-white' : 'text-dark'; ?>" href="users.php">
                <i class="bi bi-people"></i> Users
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="add_user.php">
                <i class="bi bi-person-plus"></i> Add User
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'jobs.php' ? 'active bg-orange text-white' : 'text-dark'; ?>" href="jobs.php">
                <i class="bi bi-briefcase"></i> Jobs
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active bg-orange text-white' : 'text-dark'; ?>" href="categories.php">
                <i class="bi bi-tags"></i> Categories
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active bg-orange text-white' : 'text-dark'; ?>" href="contacts.php">
                <i class="bi bi-envelope"></i> Contacts
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active bg-orange text-white' : 'text-dark'; ?>" href="settings.php">
                <i class="bi bi-gear"></i> Settings
            </a>
        </li>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="../admin_register.php">
                <i class="bi bi-person-badge"></i> Create Admin
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="../profile.php">
                <i class="bi bi-person-circle"></i> My Profile
            </a>
        </li>
        <li class="nav-item mt-2">
            <a class="nav-link text-danger" href="../logout.php" onclick="return confirm('Logout?')">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </li>
    </ul>
</div>