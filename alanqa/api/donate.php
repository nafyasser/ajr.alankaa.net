<?php
/**
 * Al-Anqa Foundation — Donation pledge handler.
 * Inserts into `donations`; optionally subscribes the donor to the newsletter.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
require_csrf();

$donor_name    = trim($_POST['donor_name'] ?? '');
$donor_email   = trim($_POST['donor_email'] ?? '');
$donor_phone   = trim($_POST['donor_phone'] ?? '');
$amount        = (float)($_POST['amount'] ?? 0);
$donation_type = trim($_POST['donation_type'] ?? '');
$directed_to   = trim($_POST['directed_to'] ?? '');
$donor_type    = trim($_POST['donor_type'] ?? '');
$message       = trim($_POST['message'] ?? '');
$anonymous     = isset($_POST['anonymous']) ? 1 : 0;
$newsletter    = isset($_POST['newsletter']) ? 1 : 0;

if ($donor_name === '' || $donor_email === '' || $donor_phone === '') {
    flash('error', t('flash_required'));
    redirect('pages/donate.php');
}

q(
    "INSERT INTO donations
        (donor_name, donor_email, donor_phone, amount, currency, donation_type,
         directed_to, donor_type, message, anonymous, newsletter, status)
     VALUES (?, ?, ?, ?, 'USD', ?, ?, ?, ?, ?, ?, 'pending')",
    [
        $donor_name, $donor_email, $donor_phone, $amount, $donation_type,
        $directed_to, $donor_type, $message, $anonymous, $newsletter,
    ]
);

if ($newsletter === 1 && $donor_email !== '') {
    q(
        "INSERT IGNORE INTO newsletter (email, name) VALUES (?, ?)",
        [$donor_email, $donor_name]
    );
}

flash('success', t('flash_donate_ok'));
redirect('pages/donate.php');
