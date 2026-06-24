<?php
/**
 * Family portal — registration.
 * New accounts are created with verified=0 AND active=0; an administrator must
 * review and activate them before login is possible.
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/phoenix.php';

if (is_family()) {
    redirect('user/dashboard.php');
}

$rtl    = is_rtl();
$errors = [];
$vals   = ['parent_name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = $rtl ? 'انتهت صلاحية الجلسة، يرجى المحاولة مرة أخرى.' : 'Your session expired — please try again.';
    } else {
        $vals['parent_name'] = trim($_POST['parent_name'] ?? '');
        $vals['email']       = trim($_POST['email'] ?? '');
        $vals['phone']       = trim($_POST['phone'] ?? '');
        $password            = (string)($_POST['password'] ?? '');
        $confirm             = (string)($_POST['confirm_password'] ?? '');

        if ($vals['parent_name'] === '') {
            $errors[] = $rtl ? 'الاسم مطلوب.' : 'Your name is required.';
        }
        if ($vals['email'] === '' || !filter_var($vals['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = $rtl ? 'يرجى إدخال بريد إلكتروني صحيح.' : 'Please enter a valid email address.';
        }
        if (strlen($password) < 6) {
            $errors[] = $rtl ? 'يجب أن تتكوّن كلمة المرور من 6 أحرف على الأقل.' : 'Password must be at least 6 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = $rtl ? 'كلمتا المرور غير متطابقتين.' : 'The two passwords do not match.';
        }

        if (!$errors) {
            $exists = q('SELECT id FROM families WHERE email = ?', [$vals['email']])->fetch();
            if ($exists) {
                $errors[] = $rtl ? 'هذا البريد الإلكتروني مسجَّل بالفعل.' : 'That email address is already registered.';
            }
        }

        if (!$errors) {
            q(
                'INSERT INTO families (email, password, parent_name, phone, verified, active)
                 VALUES (?, ?, ?, ?, 0, 0)',
                [
                    $vals['email'],
                    password_hash($password, PASSWORD_DEFAULT),
                    $vals['parent_name'],
                    $vals['phone'] !== '' ? $vals['phone'] : null,
                ]
            );
            flash('success', $rtl
                ? 'تم إنشاء حسابك — سيقوم أحد المسؤولين بمراجعته وتفعيله قريبًا.'
                : 'Account created — an administrator will review and activate it shortly.');
            redirect('user/login.php');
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
    <title><?= $rtl ? 'إنشاء حساب' : 'Create an account' ?> · <?= esc(t('foundation_short')) ?></title>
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
            <p class="auth-card__sub"><?= $rtl ? 'أنشئ حسابًا لمتابعة رحلة طفلك معنا.' : 'Create an account to follow your child\'s journey with us.' ?></p>
        </div>

        <?php if ($errors): ?>
            <div class="flash flash--error">
                <?php foreach ($errors as $i => $err): ?>
                    <?= ($i ? '<br>' : '') . esc($err) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= url('user/register.php') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="parent_name"><?= $rtl ? 'اسم وليّ الأمر' : 'Parent / guardian name' ?> <span class="req">*</span></label>
                <input class="form-input" id="parent_name" name="parent_name" type="text" required value="<?= esc($vals['parent_name']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="email"><?= $rtl ? 'البريد الإلكتروني' : 'Email' ?> <span class="req">*</span></label>
                <input class="form-input" id="email" name="email" type="email" required value="<?= esc($vals['email']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="phone"><?= $rtl ? 'رقم الهاتف' : 'Phone' ?></label>
                <input class="form-input" id="phone" name="phone" type="tel" value="<?= esc($vals['phone']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="password"><?= $rtl ? 'كلمة المرور' : 'Password' ?> <span class="req">*</span>
                    <span class="form-hint"><?= $rtl ? '(6 أحرف على الأقل)' : '(at least 6 characters)' ?></span>
                </label>
                <input class="form-input" id="password" name="password" type="password" required minlength="6">
            </div>
            <div class="form-group">
                <label class="form-label" for="confirm_password"><?= $rtl ? 'تأكيد كلمة المرور' : 'Confirm password' ?> <span class="req">*</span></label>
                <input class="form-input" id="confirm_password" name="confirm_password" type="password" required minlength="6">
            </div>
            <button type="submit" class="btn btn--primary form-submit"><?= $rtl ? 'إنشاء الحساب' : 'Create account' ?></button>
        </form>

        <div class="auth-card__foot">
            <?= $rtl ? 'لديك حساب بالفعل؟' : 'Already have an account?' ?>
            <a href="<?= url('user/login.php') ?>"><?= $rtl ? 'تسجيل الدخول' : 'Sign in' ?></a>
        </div>
    </div>
</div>
</body>
</html>
