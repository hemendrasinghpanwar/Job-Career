-- Create database
CREATE DATABASE IF NOT EXISTS mysba_portal;
USE mysba_portal;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('job_seeker', 'job_provider', 'admin') DEFAULT 'job_seeker',
    phone VARCHAR(20),
    avatar VARCHAR(255) DEFAULT 'default-avatar.png',
    bio TEXT,
    location VARCHAR(100),
    website VARCHAR(255),
    company_name VARCHAR(100),
    reset_token VARCHAR(255),
    reset_expires DATETIME,
    is_active TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Job categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    icon VARCHAR(50) DEFAULT 'bi-briefcase',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jobs table
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    company VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    category_id INT,
    job_type ENUM('full-time', 'part-time', 'contract', 'internship', 'remote') DEFAULT 'full-time',
    experience_level ENUM('entry', 'mid', 'senior', 'executive') DEFAULT 'entry',
    salary_min INT,
    salary_max INT,
    description TEXT NOT NULL,
    requirements TEXT,
    benefits TEXT,
    posted_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at DATE,
    is_active TINYINT DEFAULT 1,
    views INT DEFAULT 0,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_active_expires (is_active, expires_at),
    INDEX idx_search (title, company, location)
);

-- Job applications
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    seeker_id INT NOT NULL,
    cover_letter TEXT,
    resume_path VARCHAR(255),
    status ENUM('pending', 'reviewed', 'shortlisted', 'rejected', 'hired') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (seeker_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, seeker_id)
);

-- Saved jobs
CREATE TABLE saved_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_saved (user_id, job_id)
);

-- Contact messages
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Website settings
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default categories
INSERT INTO categories (name, icon) VALUES
('Delivery', 'bi-truck'),
('Driver', 'bi-car-front'),
('Warehouse', 'bi-box-seam'),
('Manufacturing', 'bi-building-factory'),
('Housekeeping', 'bi-brush'),
('Security', 'bi-shield-lock'),
('Customer Support', 'bi-headset'),
('Sales', 'bi-graph-up'),
('IT & Software', 'bi-code-slash'),
('Technician', 'bi-tools'),
('Healthcare', 'bi-heart-pulse'),
('Education', 'bi-book'),
('Hospitality', 'bi-cup-straw'),
('Retail', 'bi-cart'),
('Construction', 'bi-hammer');

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'MySBA'),
('site_tagline', 'Aatmanirbhar Job Portal'),
('contact_email', 'info@mysba.com'),
('contact_phone', '+91-XXXXXXXXXX'),
('address', 'New Delhi, India'),
('facebook_url', '#'),
('twitter_url', '#'),
('linkedin_url', '#'),
('instagram_url', '#');

-- Insert sample admin (password: admin123 - use password_hash in PHP or run below with actual hash)
-- The hash below is for 'admin123' (generated via password_hash)
INSERT INTO users (name, email, password, role, is_active) VALUES
('Admin User', 'admin@mysba.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

ALTER TABLE jobs 
ADD COLUMN experience_level ENUM('entry', 'mid', 'senior', 'executive') DEFAULT 'entry';

-- Drop and recreate admin_otp table
DROP TABLE IF EXISTS admin_otp;
CREATE TABLE admin_otp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20) NOT NULL,
    otp VARCHAR(10) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ensure admin has correct phone (replace 9876543210 with your actual number)
UPDATE users SET phone = '9876543210' WHERE role = 'admin';

-- If no admin exists, insert one (password: admin123)
INSERT IGNORE INTO users (name, email, password, role, phone, is_active) VALUES
('Super Admin', 'admin@mysba.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '9876543210', 1);