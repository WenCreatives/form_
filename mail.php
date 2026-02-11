<?php
/**
 * Send emails via Gmail SMTP. No Composer required.
 * Set SMTP_PASS in config.php (use a Google App Password).
 */
require_once __DIR__ . '/smtp.php';

function sendWelcomeEmail(string $toEmail, string $toName): bool {
    if (!MAIL_ENABLED || SMTP_PASS === '') {
        return false;
    }
    $subject = 'Welcome – your account was created';
    $body = "Hi " . $toName . ",\n\nYour account has been created successfully. You can now log in at:\n" . SITE_URL . "/index.php\n\nBest regards";
    $smtp = new SmtpMailer(SMTP_HOST, (int) SMTP_PORT, SMTP_USER, SMTP_PASS);
    return $smtp->send(MAIL_FROM_EMAIL, MAIL_FROM_NAME, $toEmail, $toName, $subject, $body);
}

function sendResetPasswordEmail(string $toEmail, string $toName, string $token): bool {
    if (!MAIL_ENABLED || SMTP_PASS === '') {
        return false;
    }
    $link = SITE_URL . '/reset-password.php?token=' . urlencode($token);
    $subject = 'Reset your password';
    $body = "Hi " . $toName . ",\n\nYou requested a password reset. Click the link below (valid for 1 hour):\n\n" . $link . "\n\nIf you didn't request this, you can ignore this email.\n\nBest regards";
    $smtp = new SmtpMailer(SMTP_HOST, (int) SMTP_PORT, SMTP_USER, SMTP_PASS);
    return $smtp->send(MAIL_FROM_EMAIL, MAIL_FROM_NAME, $toEmail, $toName, $subject, $body);
}
