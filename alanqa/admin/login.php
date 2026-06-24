<?php
/**
 * Admin login — standalone centered card. No admin header (no auth yet).
 */
require_once __DIR__ . '/../includes/db.php';

if (is_admin()) {
    redirect('admin/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Please enter your username and password.';
        } else {
            $stmt = q('SELECT * FROM admins WHERE username = ? LIMIT 1', [$username]);
            $row = $stmt->fetch();
            if ($row && password_verify($password, $row['password'])) {
                // Store admin row WITHOUT the password hash.
                unset($row['password']);
                $_SESSION['admin'] = $row;
                session_regenerate_id(true);
                $_SESSION['admin'] = $row; // re-set after regenerate
                q('UPDATE admins SET last_login = NOW() WHERE id = ?', [$row['id']]);
                redirect('admin/index.php');
            } else {
                $error = 'Invalid username or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Sign in · Admin · Al-Anqa</title>
  <link rel="stylesheet" href="<?= esc(asset('css/admin.css')) ?>">
</head>
<body class="admin-body">
  <div class="admin-auth">
    <div class="admin-auth__card">
      <div class="admin-auth__logo">ع</div>
      <h1>Admin Sign In</h1>
      <p class="sub">Al-Anqa Foundation control panel</p>

      <?php if ($error !== ''): ?>
        <div class="admin-auth__error"><?= esc($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= esc(BASE_URL) ?>/admin/login.php">
        <?= csrf_field() ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username"
               value="<?= esc($_POST['username'] ?? '') ?>" autofocus required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>

        <button type="submit" class="admin-btn admin-btn--primary">Sign In</button>
      </form>
    </div>
  </div>
</body>
</html>
