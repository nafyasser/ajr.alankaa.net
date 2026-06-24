<?php
/**
 * Admin — Site settings + change admin password.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'settings';

$setting_keys = [
    'site_name_en' => 'Site name (English)',
    'site_name_ar' => 'Site name (Arabic)',
    'tagline_en'   => 'Tagline (English)',
    'tagline_ar'   => 'Tagline (Arabic)',
    'phone'        => 'Phone',
    'email'        => 'Email',
    'address_en'   => 'Address (English)',
    'address_ar'   => 'Address (Arabic)',
    'hours_en'     => 'Opening hours (English)',
    'hours_ar'     => 'Opening hours (Arabic)',
    'facebook'     => 'Facebook URL',
];
$ar_keys = ['site_name_ar', 'tagline_ar', 'address_ar', 'hours_ar'];

$pw_errors = [];

/* ---- Save site settings ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'settings') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request. Please try again.');
    } else {
        $stmt = db()->prepare('INSERT INTO settings (key_name, value) VALUES (:k, :v)
                               ON DUPLICATE KEY UPDATE value = VALUES(value)');
        foreach (array_keys($setting_keys) as $k) {
            $stmt->execute([':k' => $k, ':v' => trim($_POST[$k] ?? '')]);
        }
        flash('success', 'Settings saved.');
    }
    redirect('admin/settings.php');
}

/* ---- Change password ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'password') {
    if (!verify_csrf()) {
        $pw_errors[] = 'Invalid request. Please try again.';
    } else {
        $current = (string)($_POST['current_password'] ?? '');
        $new     = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');
        $admin   = admin_user();

        $row = q('SELECT password FROM admins WHERE id = ? LIMIT 1', [$admin['id']])->fetch();
        if (!$row || !password_verify($current, $row['password'])) {
            $pw_errors[] = 'Your current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $pw_errors[] = 'New password must be at least 6 characters.';
        } elseif ($new !== $confirm) {
            $pw_errors[] = 'New password and confirmation do not match.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            q('UPDATE admins SET password = ? WHERE id = ?', [$hash, $admin['id']]);
            flash('success', 'Password changed successfully.');
            redirect('admin/settings.php');
        }
    }
}

/* ---- Load current values ---- */
$values = [];
foreach (db()->query('SELECT key_name, value FROM settings') as $r) {
    $values[$r['key_name']] = $r['value'];
}

$PAGE_TITLE = 'Settings';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div><h1>Settings</h1><p>Site-wide contact details and identity.</p></div>
</div>

<div class="admin-card">
  <div class="admin-card__head"><h2>Site settings</h2></div>
  <form class="admin-form" method="post" action="<?= esc(BASE_URL) ?>/admin/settings.php">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="settings">
    <?php foreach ($setting_keys as $k => $label): $isAr = in_array($k, $ar_keys, true); ?>
      <div class="admin-form__group">
        <label><?= esc($label) ?></label>
        <input type="text" name="<?= esc($k) ?>" value="<?= esc($values[$k] ?? '') ?>"<?= $isAr ? ' dir="rtl"' : '' ?>>
      </div>
    <?php endforeach; ?>
    <div class="admin-form__actions">
      <button type="submit" class="admin-btn admin-btn--primary">Save settings</button>
    </div>
  </form>
</div>

<div class="admin-card">
  <div class="admin-card__head"><h2>Change admin password</h2></div>
  <?php if ($pw_errors): ?>
    <div class="admin-flash admin-flash--error"><?= esc(implode(' ', $pw_errors)) ?></div>
  <?php endif; ?>
  <form class="admin-form" method="post" action="<?= esc(BASE_URL) ?>/admin/settings.php">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="password">
    <div class="admin-form__group" style="max-width:420px">
      <label>Current password <span class="req">*</span></label>
      <input type="password" name="current_password" autocomplete="current-password" required>
    </div>
    <div class="row2" style="max-width:420px">
      <div class="admin-form__group">
        <label>New password <span class="req">*</span></label>
        <input type="password" name="new_password" autocomplete="new-password" required>
      </div>
      <div class="admin-form__group">
        <label>Confirm new <span class="req">*</span></label>
        <input type="password" name="confirm_password" autocomplete="new-password" required>
      </div>
    </div>
    <div class="admin-form__actions">
      <button type="submit" class="admin-btn admin-btn--primary">Update password</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
