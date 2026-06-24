<?php
/**
 * Al-Anqa Foundation — Newsletter subscription handler.
 * Subscribes an email to `newsletter`; distinguishes new vs. duplicate.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
require_csrf();

$email = trim($_POST['email'] ?? '');
$name  = trim($_POST['name'] ?? '');

$back = $_SERVER['HTTP_REFERER'] ?? url('index.php');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('error', t('flash_required'));
    header('Location: ' . $back);
    exit;
}

$existing = q("SELECT id FROM newsletter WHERE email = ?", [$email])->fetch();

if ($existing) {
    flash('error', t('flash_news_dup'));
} else {
    q(
        "INSERT INTO newsletter (email, name) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE active = 1",
        [$email, $name]
    );
    flash('success', t('flash_news_ok'));
}

header('Location: ' . $back);
exit;
