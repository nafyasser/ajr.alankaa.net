<?php
/**
 * Al-Anqa Foundation — Site Configuration
 * --------------------------------------------------------------------------
 * Edit the database credentials below to match the MySQL database and user
 * you created in DirectAdmin / cPanel. Everything else can stay as-is.
 *
 * IMPORTANT: After uploading to a live server, set DEBUG_MODE to false.
 */

// ----------------------------------------------------------------------------
// 1. DATABASE CREDENTIALS  (edit these for your hosting)
// ----------------------------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'alankaa_db');      // <-- your database name
define('DB_USER', 'alankaa_user');    // <-- your database user
define('DB_PASS', 'change_me');       // <-- your database password
define('DB_CHARSET', 'utf8mb4');

// ----------------------------------------------------------------------------
// 2. SITE CONSTANTS
// ----------------------------------------------------------------------------
define('SITE_NAME_EN', 'Al-Anqa Foundation');
define('SITE_NAME_AR', 'مؤسسة العنقاء');

/*
 * BASE_URL is the path the site lives under, relative to the web root.
 * - If you upload the contents of "alanqa/" directly into public_html/,
 *   set this to ''  (empty string).
 * - If you upload into public_html/test/, set this to '/test'.
 * No trailing slash.
 */
define('BASE_URL', '');

// Default language: 'en' or 'ar'
define('DEFAULT_LANG', 'en');

// ----------------------------------------------------------------------------
// 3. ENVIRONMENT
// ----------------------------------------------------------------------------
// Set to false on the live production server.
define('DEBUG_MODE', true);

// File-upload limits (admin image uploads)
define('UPLOAD_MAX_BYTES', 5 * 1024 * 1024); // 5 MB
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');

// ----------------------------------------------------------------------------
// 4. ERROR REPORTING (driven by DEBUG_MODE)
// ----------------------------------------------------------------------------
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Timezone (Damascus)
date_default_timezone_set('Asia/Damascus');
