<?php
/**
 * Application Configuration File
 * Copy this file to config.php and update with your actual credentials
 */

define('APP_NAME', 'BYUKUSENGE CLAUDINE - Author Portfolio & Bookstore');
define('APP_URL', 'http://localhost');
define('APP_ENV', 'development'); // development, production

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'byukusenge_bookstore');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// DGS-Pay Configuration
// API Endpoint
define('DGS_PAY_BASE_URL', 'https://pay.digitalservicescenter.rw/api-v2');

// Test Environment Credentials
define('DGS_PAY_TEST_ACCOUNT', 'YOUR_TEST_ACCOUNT_NUMBER');
define('DGS_PAY_TEST_SECRET', 'byuka@test@apikey');
define('DGS_PAY_TEST_WEBHOOK_SECRET', 'YOUR_TEST_WEBHOOK_SECRET');

// Live Environment Credentials
define('DGS_PAY_LIVE_ACCOUNT', 'YOUR_LIVE_ACCOUNT_NUMBER');
define('DGS_PAY_LIVE_SECRET', 'byuka@real@apikey');
define('DGS_PAY_LIVE_WEBHOOK_SECRET', 'YOUR_LIVE_WEBHOOK_SECRET');

// Current Environment (sandbox or live)
define('DGS_PAY_ENVIRONMENT', 'sandbox');

// DGS-Pay Encryption Key (Base64 encoded 256-bit key)
// You should receive this from DGS-Pay for card encryption
define('DGS_PAY_ENCRYPTION_KEY', 'YOUR_BASE64_ENCRYPTION_KEY');

// Callback/Webhook URL
define('DGS_PAY_CALLBACK_URL', APP_URL . '/webhook/payment-callback.php');

// Email Configuration (SMTP)
define('SMTP_HOST', 'mail.smartinfo.rw');
define('SMTP_PORT', 465);
define('SMTP_USERNAME', 'info@smartinfo.rw');
define('SMTP_PASSWORD', 'Smart!nfo@11133x');
define('SMTP_FROM_EMAIL', 'info@smartinfo.rw');
define('SMTP_FROM_NAME', 'BYUKUSENGE CLAUDINE');
define('SMTP_ENCRYPTION', 'ssl'); // ssl or tls

// BulkSMS Configuration
define('BULKSMS_API_URL', 'https://bulksms.digitalservicescenter.rw/api/v2/sms/send');
define('BULKSMS_API_KEY', 'sSMjW7M6oSpTTdjRprmvMNRwSjTICqGx');
define('BULKSMS_USERNAME', 'claudineb');
define('BULKSMS_PASSWORD', 'YOUR_BULKSMS_PASSWORD');
define('BULKSMS_SENDER', 'BYUKUSENGE');
define('BULKSMS_DLR_URL', APP_URL . '/webhook/sms-dlr.php');

// File Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../../public/uploads/');
define('MAX_UPLOAD_SIZE', 10485760); // 10MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOCUMENT_TYPES', ['application/pdf']);

// Security Configuration
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('CSRF_TOKEN_LENGTH', 32);
define('PASSWORD_MIN_LENGTH', 8);

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Currency
define('DEFAULT_CURRENCY', 'RWF');
define('CURRENCY_SYMBOL', 'RWF');

// Timezone
date_default_timezone_set('Africa/Kigali');

// Error Reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../../logs/error.log');
}

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
if (APP_ENV === 'production') {
    ini_set('session.cookie_secure', 1);
}
