<?php
/**
 * Family-portal sub-navigation strip. Rendered just under the page banner on
 * every logged-in portal page. Expects $PORTAL_ACTIVE to hold the active key.
 *
 * Usage (after the page-banner, before the page section):
 *   $PORTAL_ACTIVE = 'dashboard'; require __DIR__ . '/_nav.php';
 */
if (!isset($PORTAL_ACTIVE)) {
    $PORTAL_ACTIVE = '';
}
$rtl = is_rtl();
$items = [
    'dashboard'    => ['user/dashboard.php',    $rtl ? 'الرئيسية'        : 'Dashboard'],
    'appointments' => ['user/appointments.php', $rtl ? 'المواعيد'         : 'Appointments'],
    'reports'      => ['user/reports.php',      $rtl ? 'التقارير'         : 'Reports'],
    'profile'      => ['user/profile.php',      $rtl ? 'الملف والأطفال'   : 'Profile & children'],
];
?>
<div class="filters" style="margin: 28px 0 0;">
    <?php foreach ($items as $key => [$path, $label]): ?>
        <a href="<?= url($path) ?>" class="filter-btn<?= $PORTAL_ACTIVE === $key ? ' is-active' : '' ?>"><?= esc($label) ?></a>
    <?php endforeach; ?>
    <a href="<?= url('user/logout.php') ?>" class="filter-btn" style="margin-inline-start:auto;"><?= $rtl ? 'تسجيل الخروج' : 'Sign out' ?></a>
</div>
