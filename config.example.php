<?php
/**
 * Copy this file to config.php and set your database and mail credentials.
 * Database: XAMPP / MariaDB.
 */
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'form_db');

/**
 * Mail (Gmail SMTP). Use a Google App Password: https://myaccount.google.com/apppasswords
 */
define('MAIL_ENABLED', true);
define('MAIL_FROM_EMAIL', 'your@gmail.com');
define('MAIL_FROM_NAME', 'Form');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your@gmail.com');
define('SMTP_PASS', '');  // 16-character App Password (no spaces)

define('SITE_URL', 'http://localhost/form');

function getDb(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
