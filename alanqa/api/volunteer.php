<?php
/**
 * Al-Anqa Foundation — Volunteer application handler.
 * Inserts into `volunteers` and redirects back to the volunteer page.
 */
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
require_csrf();

$first_name      = trim($_POST['first_name'] ?? '');
$last_name       = trim($_POST['last_name'] ?? '');
$email           = trim($_POST['email'] ?? '');
$phone           = trim($_POST['phone'] ?? '');
$area            = trim($_POST['area'] ?? '');
$hours_per_week  = trim($_POST['hours_per_week'] ?? '');
$motivation      = trim($_POST['motivation'] ?? '');
$child_protection = isset($_POST['child_protection']);

if ($first_name === '' || $last_name === '' || $email === '' || $phone === ''
    || $motivation === '' || !$child_protection) {
    flash('error', t('flash_required'));
    redirect('pages/volunteer.php');
}

q(
    "INSERT INTO volunteers
        (first_name, last_name, email, phone, area, hours_per_week, motivation, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, 'new')",
    [$first_name, $last_name, $email, $phone, $area, $hours_per_week, $motivation]
);

flash('success', t('flash_volunteer_ok'));
redirect('pages/volunteer.php');
