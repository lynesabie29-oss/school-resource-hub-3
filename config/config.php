<?php
/**
 * Site configuration
 * Edit DB credentials to match your XAMPP setup.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'school_resource_hub');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Site
define('SITE_NAME', 'School Resource Hub');
define('SITE_URL', 'http://localhost/lyne/school-resource-hub');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
define('MAX_UPLOAD_BYTES', 25 * 1024 * 1024); // 25 MB
define('ALLOWED_EXT', ['pdf','doc','docx','ppt','pptx','zip','rar','jpg','jpeg','png']);

// Session hardening
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');

date_default_timezone_set('UTC');
mb_internal_encoding('UTF-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
