<footer class="footer-dark pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <!-- Useful Links -->
            <div class="col-md-4">
                <h5 class="fw-bold text-white mb-3">Useful Links</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>services.php" class="text-white-50 text-decoration-none">> Services/Product Offer</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>terms.php" class="text-white-50 text-decoration-none">> Terms & Conditions</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>privacy.php" class="text-white-50 text-decoration-none">> Privacy Policy</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>shipping.php" class="text-white-50 text-decoration-none">> Shipping/Delivery Policy</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>refund.php" class="text-white-50 text-decoration-none">> Refund & Cancellation Policy</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>contact.php" class="text-white-50 text-decoration-none">> Customer Support</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>contact.php" class="text-white-50 text-decoration-none">> Contact</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>login.php" class="text-white-50 text-decoration-none">> Members Login</a></li>
                </ul>
            </div>
            <!-- Our Services -->
            <div class="col-md-4">
                <h5 class="fw-bold text-white mb-3">Our Services</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>events.php" class="text-white-50 text-decoration-none">> Events</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>services.php" class="text-white-50 text-decoration-none">> Services</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>courses.php" class="text-white-50 text-decoration-none">> Courses</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>project_report.php" class="text-white-50 text-decoration-none">> Project Report</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>membership.php" class="text-white-50 text-decoration-none">> Membership</a></li>
                </ul>
            </div>
            <!-- Contact Us -->
            <div class="col-md-4">
                <h5 class="fw-bold text-white mb-3">Contact Us</h5>
                <address class="small text-white-50 mb-0">
                    <p class="mb-2"><i class="bi bi-geo-alt-fill me-2"></i> 
                        <?php echo getSiteSetting('address', $pdo) ?: 'Dharmakshetra, Shiv Shakti Mandir, Babu Genu Marg, Sector 8, Rama Krishna Puram, New Delhi, Delhi 110022'; ?>
                    </p>
                    <p class="mb-2"><i class="bi bi-telephone-fill me-2"></i> 
                        Phone: <?php echo getSiteSetting('contact_phone', $pdo) ?: '+91 80031 98250'; ?>
                    </p>
                    <p class="mb-0"><i class="bi bi-envelope-fill me-2"></i> 
                        Email: <?php echo getSiteSetting('contact_email', $pdo) ?: 'info@mysba.co.in'; ?>
                    </p>
                </address>
            </div>
        </div>
        <hr class="opacity-25 my-4">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <small>© <?php echo date('Y'); ?> MySBA | All rights reserved</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="d-flex justify-content-center justify-content-md-end gap-3">
                    <a href="<?php echo getSiteSetting('facebook_url', $pdo) ?: '#'; ?>" class="text-white-50"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="<?php echo getSiteSetting('twitter_url', $pdo) ?: '#'; ?>" class="text-white-50"><i class="bi bi-twitter-x fs-5"></i></a>
                    <a href="<?php echo getSiteSetting('linkedin_url', $pdo) ?: '#'; ?>" class="text-white-50"><i class="bi bi-linkedin fs-5"></i></a>
                    <a href="<?php echo getSiteSetting('instagram_url', $pdo) ?: '#'; ?>" class="text-white-50"><i class="bi bi-instagram fs-5"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>