<?php
/* ============================================================
   Ku Chí Tea Café — configuration
   Edit this file only. Everything else reads from here.
   ============================================================ */

// --- Database (XAMPP defaults) ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'kuchi_tea');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- reCAPTCHA (stops bots from spamming orders) ---
// Our own reCAPTCHA v2 "I'm not a robot" keys (registered at https://www.google.com/recaptcha/admin).
// (Google reCAPTCHA is used on localhost. On other addresses, e.g. the QR code, the site uses its own security question: see captcha_html() in includes/bootstrap.php.)
define('RECAPTCHA_SITE_KEY',   '6LfJeiwuAAAAAC76BtJBVltzlY7v5ywfcH42RosI');
define('RECAPTCHA_SECRET_KEY', '6LfJeiwuAAAAAPAz5EL-craJXUHe4KbsNXs-OKhl');

// 'google' = always show the real "I'm not a robot" reCAPTCHA (also on the QR code / phone).
//            The key must allow the address that is opened, otherwise Google shows
//            "ERROR for site owner: Invalid domain for site key" (fix it in the Google reCAPTCHA admin settings).
// 'auto'   = reCAPTCHA on localhost, and a simple built-in math question on other addresses (no Google error).
define('CAPTCHA_MODE', 'google');

// Show WHY reCAPTCHA failed inside the red message (set to false when everything works).
define('RECAPTCHA_DEBUG', false);

// --- Identity verification + face recognition for staff, admin and owner ---
// First sign-in:  email+password (+reCAPTCHA) -> ID upload -> OCR -> face registration -> face match -> details -> dashboard
// Next sign-ins:  email+password (+reCAPTCHA) -> face recognition -> dashboard
define('FACE_LOGIN_THRESHOLD', 0.50);   // later sign-ins: max face distance = same person (lower = stricter)
define('FACE_LOGIN_MAX_TRIES', 5);      // failed face tries before the person must enter the password again
define('FACE_LOGIN_PENDING_TTL', 600);  // seconds allowed between the password step and the end of the face step
define('IDV_FACE_THRESHOLD', 0.60);   // first-time verification: max distance between the live face and the ID photo (lower = stricter)
define('IDV_MIN_OCR_CONF',   35);     // minimum OCR confidence (0-100) to call an ID image readable
define('IDV_MAX_SCAN_TRIES', 5);      // ID upload attempts before the session is locked
define('IDV_MAX_FACE_TRIES', 5);      // face capture attempts before the session is locked

// --- Business rules ---
define('TIMEZONE', 'Asia/Manila');

// --- Social ---
// Paste the full link of the Ku Chí Tea Facebook page here (shown in the website footer)
define('FACEBOOK_URL', 'https://www.facebook.com/kuchiteaph/');

// --- URL of the project folder (auto-detected; set manually if links break) ---
if (!defined('BASE_URL')) {
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $dir  = realpath(__DIR__) ?: '';
    define('BASE_URL', rtrim(str_replace('\\', '/', substr($dir, strlen($root))), '/'));
}