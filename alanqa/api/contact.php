<?php
/**
 * Al-Anqa Foundation — Contact form handler.
 * Inserts a row into `messages` and redirects back to the contact page.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
require_csrf();

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$subject  = trim($_POST['subject'] ?? '');
$category = trim($_POST['category'] ?? '');
$message  = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    flash('error', t('flash_required'));
    redirect('pages/contact.php');
}

q(
    "INSERT INTO messages (name, email, phone, subject, category, message)
     VALUES (?, ?, ?, ?, ?, ?)",
    [$name, $email, $phone, $subject, $category, $message]
);

flash('success', t('flash_contact_ok'));
redirect('pages/contact.php');
