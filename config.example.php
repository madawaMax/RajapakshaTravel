<?php
/*
 * Copy this file to "config.php" and fill in your own local values.
 * config.php is git-ignored and should NEVER be committed.
 */

// ---- Database settings (XAMPP / MySQL) ----
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rajapaksha_travel');

// ---- Gmail SMTP settings (used for password reset emails) ----
// Generate an "App Password" from your Google Account -> Security -> 2-Step Verification -> App Passwords
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'your_email@gmail.com');
define('SMTP_PASSWORD', 'your_16_char_app_password');
define('SMTP_PORT', 465);
