<?php
/**
 * Al-Anqa Foundation — Visit / assessment booking handler.
 * Inserts into `bookings` and redirects back to the booking wizard page.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
require_csrf();

$service        = trim($_POST['service'] ?? '');
$preferred_date = trim($_POST['preferred_date'] ?? '');
$preferred_time = trim($_POST['preferred_time'] ?? '');
$specialist     = trim($_POST['specialist_pref'] ?? '');
$child_name     = trim($_POST['child_name'] ?? '');
$child_age      = trim($_POST['child_age'] ?? '');
$relationship   = trim($_POST['relationship'] ?? '');
$parent_name    = trim($_POST['parent_name'] ?? '');
$parent_phone   = trim($_POST['parent_phone'] ?? '');
$parent_email   = trim($_POST['parent_email'] ?? '');
$notes          = trim($_POST['notes'] ?? '');

if ($parent_name === '' || $parent_phone === '' || $child_name === '' || $child_age === '') {
    flash('error', t('flash_required'));
    redirect('pages/book.php');
}

$preferred_date = $preferred_date !== '' ? $preferred_date : null;

q(
    "INSERT INTO bookings
        (service, preferred_date, preferred_time, specialist_pref, child_name,
         child_age, relationship, parent_name, parent_phone, parent_email, notes, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'new')",
    [
        $service, $preferred_date, $preferred_time, $specialist, $child_name,
        $child_age, $relationship, $parent_name, $parent_phone, $parent_email, $notes,
    ]
);

flash('success', t('flash_book_ok'));
redirect('pages/book.php');
