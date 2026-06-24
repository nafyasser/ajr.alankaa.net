<?php
/**
 * Admin panel — shared header / layout chrome.
 * English-only UI. Requires an authenticated admin.
 */
require_once __DIR__ . '/../../includes/db.php';
require_admin();

$ADMIN_NAV = $ADMIN_NAV ?? '';
$PAGE_TITLE = $PAGE_TITLE ?? 'Dashboard';
$admin = admin_user();

/* Navigation definition: key => [label, file, svg-path-d] */
$nav_items = [
    'dashboard'  => ['Dashboard',  'index.php',      '<path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>'],
    'stories'    => ['Stories',    'stories.php',    '<path d="M4 4h16v16H4z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M7 8h10M7 12h10M7 16h6" stroke="currentColor" stroke-width="2" fill="none"/>'],
    'programs'   => ['Programs',   'programs.php',   '<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'projects'   => ['Projects',   'projects.php',   '<path d="M3 7h18v13H3z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M3 7l3-4h12l3 4" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'donations'  => ['Donations',  'donations.php',  '<path d="M12 21s-7-4.6-7-10a4 4 0 017-2.6A4 4 0 0119 11c0 5.4-7 10-7 10z" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'bookings'   => ['Bookings',   'bookings.php',   '<path d="M7 3v4M17 3v4M3 9h18M5 5h14v16H5z" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'volunteers' => ['Volunteers', 'volunteers.php', '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'messages'   => ['Messages',   'messages.php',   '<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'newsletter' => ['Newsletter', 'newsletter.php', '<path d="M4 4h16v16H4z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 6l8 6 8-6" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'families'   => ['Families',   'families.php',   '<path d="M9 11a3 3 0 100-6 3 3 0 000 6zM3 20a6 6 0 0112 0M17 11a3 3 0 100-6M15 20a6 6 0 016-6" fill="none" stroke="currentColor" stroke-width="2"/>'],
    'settings'   => ['Settings',   'settings.php',   '<circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06A1.65 1.65 0 009 4.6a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" fill="none" stroke="currentColor" stroke-width="2"/>'],
];

$flash_ok  = get_flash('success');
$flash_err = get_flash('error');
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= esc($PAGE_TITLE) ?> · Admin · Al-Anqa</title>
  <link rel="stylesheet" href="<?= esc(asset('css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-layout">

  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar__brand">
      <div class="admin-sidebar__logo">ع</div>
      <div class="admin-sidebar__title">Al-Anqa<small>Admin Panel</small></div>
    </div>
    <nav class="admin-nav">
      <?php foreach ($nav_items as $key => $item): ?>
        <a href="<?= esc(BASE_URL) ?>/admin/<?= esc($item[1]) ?>"
           class="<?= $ADMIN_NAV === $key ? 'is-active' : '' ?>">
          <svg class="ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><?= $item[2] ?></svg>
          <span><?= esc($item[0]) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar__foot">
      <a href="<?= esc(BASE_URL) ?>/admin/logout.php">
        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        <span>Logout</span>
      </a>
    </div>
  </aside>
  <div class="admin-backdrop" id="adminBackdrop"></div>

  <div class="admin-main">
    <header class="admin-topbar">
      <button class="admin-topbar__toggle" id="adminToggle" aria-label="Toggle menu">☰</button>
      <h1 class="admin-topbar__title"><?= esc($PAGE_TITLE) ?></h1>
      <div class="admin-topbar__spacer"></div>
      <div class="admin-topbar__user">
        Signed in as <strong><?= esc($admin['name'] ?? $admin['username'] ?? 'Admin') ?></strong>
      </div>
    </header>

    <div class="admin-content">
      <?php if ($flash_ok !== null): ?>
        <div class="admin-flash admin-flash--success"><?= esc($flash_ok) ?></div>
      <?php endif; ?>
      <?php if ($flash_err !== null): ?>
        <div class="admin-flash admin-flash--error"><?= esc($flash_err) ?></div>
      <?php endif; ?>
