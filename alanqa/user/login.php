<?php
/**
 * Family portal — login.
 * Accounts with active=0 are rejected with a clear "pending approval" message.
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/phoenix.php';

if (is_family()) {
    redirect('user/dashboard.php');
}

$rtl    = is_rtl();
$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = $rtl ? 'انتهت صلاحية الجلسة، يرجى المحاولة مرة أخرى.' : 'Your session expired — please try again.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $errors[] = $rtl ? 'يرجى إدخال البريد الإلكتروني وكلمة المرور.' : 'Please enter your email and password.';
        } else {
            $family = q('SELECT * FROM families WHERE email = ?', [$email])->fetch();
            if (!$family || !password_verify($password, $family['password'])) {
                $errors[] = $rtl ? 'البريد الإلكتروني أو كلمة المرور غير صحيحة.' : 'Incorrect email or password.';
            } elseif ((int)$family['active'] !== 1) {
                $errors[] = $rtl
                    ? 'حسابك قيد المراجعة بانتظار موافقة المسؤول. سنُعلمك فور تفعيله.'
                    : 'Your account is awaiting approval. We will notify you once it is activated.';
            } else {
                unset($family['password']);
                $_SESSION['family'] = $family;
                q('UPDATE families SET last_login = NOW() WHERE id = ?', [$family['id']]);
                redirect('user/dashboard.php');
            }
        }
    }
}

$lang = current_lang();
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>" dir="<?= dir_attr() ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $rtl ? 'تسجيل الدخول' : 'Sign in' ?> · <?= esc(t('foundation_short')) ?></title>
    <link rel="icon" type="image/png" href="<?= asset('images/favicon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT@9..144,300..800,0..100&family=Inter:wght@300;400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="lang-<?= esc($lang) ?>" data-lang="<?= esc($lang) ?>">
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-card__head">
            <a class="auth-card__logo" href="<?= url('index.php') ?>" aria-label="<?= esc(t('foundation_short')) ?>"><?= brand_logo('logo') ?></a>
            <h1 class="auth-card__title"><?= $rtl ? 'بوابة الأسر' : 'Family Portal' ?></h1>
            <p class="auth-card__sub"><?= $rtl ? 'سجّل دخولك لمتابعة مواعيد طفلك وتقاريره.' : 'Sign in to follow your child\'s appointments and reports.' ?></p>
        </div>

        <?= render_flash() ?>

        <?php if ($errors): ?>
            <div class="flash flash--error">
                <?php foreach ($errors as $i => $err): ?>
                    <?= ($i ? '<br>' : '') . esc($err) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= url('user/login.php') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="email"><?= $rtl ? 'البريد الإلكتروني' : 'Email' ?> <span class="req">*</span></label>
                <input class="form-input" id="email" name="email" type="email" required value="<?= esc($email) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="password"><?= $rtl ? 'كلمة المرور' : 'Password' ?> <span class="req">*</span></label>
                <input class="form-input" id="password" name="password" type="password" required>
            </div>
            <button type="submit" class="btn btn--primary form-submit"><?= $rtl ? 'تسجيل الدخول' : 'Sign in' ?></button>
        </form>

        <div class="auth-card__foot">
            <?= $rtl ? 'ليس لديك حساب بعد؟' : 'Don\'t have an account yet?' ?>
            <a href="<?= url('user/register.php') ?>"><?= $rtl ? 'إنشاء حساب' : 'Create one' ?></a>
        </div>
    </div>
</div>
</body>
</html>
