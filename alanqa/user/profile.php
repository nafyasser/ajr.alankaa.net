<?php
/**
 * Family portal — profile + children management.
 *  (a) edit the family profile (parent_name, phone, address)
 *  (b) list / add / delete children belonging to this family
 */
require_once __DIR__ . '/../includes/db.php';
require_family();

$rtl    = is_rtl();
$family = family_user();
$fid    = (int)$family['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if (!verify_csrf()) {
        flash('error', $rtl ? 'انتهت صلاحية الجلسة، يرجى المحاولة مرة أخرى.' : 'Your session expired — please try again.');
        redirect('user/profile.php');
    }

    if ($action === 'update_profile') {
        $parentName = trim($_POST['parent_name'] ?? '');
        $phone      = trim($_POST['phone'] ?? '');
        $address    = trim($_POST['address'] ?? '');

        if ($parentName === '') {
            flash('error', $rtl ? 'الاسم مطلوب.' : 'Your name is required.');
        } else {
            q(
                'UPDATE families SET parent_name = ?, phone = ?, address = ? WHERE id = ?',
                [$parentName, $phone !== '' ? $phone : null, $address !== '' ? $address : null, $fid]
            );
            // Refresh the session copy.
            $fresh = q('SELECT * FROM families WHERE id = ?', [$fid])->fetch();
            if ($fresh) {
                unset($fresh['password']);
                $_SESSION['family'] = $fresh;
            }
            flash('success', $rtl ? 'تم تحديث ملفّك بنجاح.' : 'Your profile has been updated.');
        }
        redirect('user/profile.php');
    }

    if ($action === 'add_child') {
        $name      = trim($_POST['name'] ?? '');
        $birthdate = trim($_POST['birthdate'] ?? '');
        $gender    = $_POST['gender'] ?? '';
        $diagnosis = trim($_POST['diagnosis'] ?? '');
        $notes     = trim($_POST['notes'] ?? '');

        if (!in_array($gender, ['male', 'female', 'other'], true)) {
            $gender = null;
        }
        if ($name === '') {
            flash('error', $rtl ? 'اسم الطفل مطلوب.' : 'The child\'s name is required.');
        } else {
            q(
                'INSERT INTO children (family_id, name, birthdate, gender, diagnosis, notes)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [
                    $fid,
                    $name,
                    $birthdate !== '' ? $birthdate : null,
                    $gender,
                    $diagnosis !== '' ? $diagnosis : null,
                    $notes !== '' ? $notes : null,
                ]
            );
            flash('success', $rtl ? 'تمت إضافة الطفل بنجاح.' : 'Child added successfully.');
        }
        redirect('user/profile.php');
    }

    if ($action === 'delete_child') {
        $childId = (int)($_POST['child_id'] ?? 0);
        // Scope the delete to this family so a forged id cannot touch others.
        q('DELETE FROM children WHERE id = ? AND family_id = ?', [$childId, $fid]);
        flash('success', $rtl ? 'تم حذف الطفل.' : 'Child removed.');
        redirect('user/profile.php');
    }

    redirect('user/profile.php');
}

$children = q('SELECT * FROM children WHERE family_id = ? ORDER BY created_at ASC', [$fid])->fetchAll();

$genderLabel = static function (?string $g) use ($rtl): string {
    return match ($g) {
        'male'   => $rtl ? 'ذكر'  : 'Male',
        'female' => $rtl ? 'أنثى' : 'Female',
        'other'  => $rtl ? 'آخر'  : 'Other',
        default  => '—',
    };
};

$PAGE_TITLE = $rtl ? 'الملف الشخصي' : 'Profile';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container page-banner__inner">
        <div class="page-banner__tag"><?= $rtl ? 'بوابة الأسر' : 'Family Portal' ?></div>
        <h1 class="page-banner__title"><?= $rtl ? 'ملفّي' : 'My' ?> <em><?= $rtl ? 'وأطفالي' : 'profile' ?></em></h1>
        <p class="page-banner__desc"><?= $rtl
            ? 'حدّث بيانات التواصل الخاصة بك، وأدِر معلومات أطفالك المسجّلين.'
            : 'Update your contact details and manage your registered children.' ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php $PORTAL_ACTIVE = 'profile'; require __DIR__ . '/_nav.php'; ?>

        <div class="card-grid card-grid--2" style="margin-top:40px; align-items:start;">
            <!-- (a) Profile -->
            <div class="form-card">
                <h2 class="info-card__title" style="margin-bottom:6px;"><?= $rtl ? 'بيانات وليّ الأمر' : 'Your details' ?></h2>
                <p class="info-card__desc" style="margin-bottom:24px;"><?= $rtl
                    ? 'يُستخدَم بريدك الإلكتروني لتسجيل الدخول ولا يمكن تغييره من هنا.'
                    : 'Your email is used to sign in and can\'t be changed here.' ?></p>
                <p class="form-hint" style="margin-bottom:22px;"><?= $rtl ? 'البريد الإلكتروني: ' : 'Email: ' ?><strong dir="ltr"><?= esc($family['email']) ?></strong></p>

                <form method="post" action="<?= url('user/profile.php') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form-group">
                        <label class="form-label" for="parent_name"><?= $rtl ? 'اسم وليّ الأمر' : 'Parent / guardian name' ?> <span class="req">*</span></label>
                        <input class="form-input" id="parent_name" name="parent_name" type="text" required value="<?= esc($family['parent_name']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone"><?= $rtl ? 'رقم الهاتف' : 'Phone' ?></label>
                        <input class="form-input" id="phone" name="phone" type="tel" value="<?= esc($family['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="address"><?= $rtl ? 'العنوان' : 'Address' ?></label>
                        <input class="form-input" id="address" name="address" type="text" value="<?= esc($family['address'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn btn--primary form-submit"><?= $rtl ? 'حفظ التغييرات' : 'Save changes' ?></button>
                </form>
            </div>

            <!-- (b) Add a child -->
            <div class="form-card">
                <h2 class="info-card__title" style="margin-bottom:6px;"><?= $rtl ? 'إضافة طفل' : 'Add a child' ?></h2>
                <p class="info-card__desc" style="margin-bottom:24px;"><?= $rtl
                    ? 'سجّل طفلًا جديدًا لربط مواعيده وتقاريره بحسابك.'
                    : 'Register a new child to link their appointments and reports to your account.' ?></p>

                <form method="post" action="<?= url('user/profile.php') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add_child">
                    <div class="form-group">
                        <label class="form-label" for="name"><?= $rtl ? 'اسم الطفل' : 'Child\'s name' ?> <span class="req">*</span></label>
                        <input class="form-input" id="name" name="name" type="text" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="birthdate"><?= $rtl ? 'تاريخ الميلاد' : 'Birthdate' ?></label>
                            <input class="form-input" id="birthdate" name="birthdate" type="date">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="gender"><?= $rtl ? 'الجنس' : 'Gender' ?></label>
                            <select class="form-select" id="gender" name="gender">
                                <option value=""><?= $rtl ? 'غير محدّد' : 'Prefer not to say' ?></option>
                                <option value="male"><?= $rtl ? 'ذكر' : 'Male' ?></option>
                                <option value="female"><?= $rtl ? 'أنثى' : 'Female' ?></option>
                                <option value="other"><?= $rtl ? 'آخر' : 'Other' ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="diagnosis"><?= $rtl ? 'التشخيص' : 'Diagnosis' ?></label>
                        <input class="form-input" id="diagnosis" name="diagnosis" type="text">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="notes"><?= $rtl ? 'ملاحظات' : 'Notes' ?></label>
                        <textarea class="form-textarea" id="notes" name="notes" style="min-height:90px;"></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary form-submit"><?= $rtl ? 'إضافة الطفل' : 'Add child' ?></button>
                </form>
            </div>
        </div>

        <!-- Current children -->
        <h2 class="section__title" style="margin:56px 0 24px; font-size:1.6rem;"><?= $rtl ? 'أطفالي المسجّلون' : 'My registered children' ?></h2>
        <?php if (!$children): ?>
            <div class="form-card text-center">
                <p class="info-card__desc"><?= $rtl
                    ? 'لم تُضِف أيّ طفل بعد. استخدم النموذج أعلاه لإضافة طفلك الأول.'
                    : 'You haven\'t added any children yet. Use the form above to add your first child.' ?></p>
            </div>
        <?php else: ?>
            <div class="form-card" style="padding:0; overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; min-width:620px;">
                    <thead>
                        <tr style="text-align:<?= $rtl ? 'right' : 'left' ?>; border-bottom:1.5px solid var(--c-line);">
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'الاسم' : 'Name' ?></th>
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'تاريخ الميلاد' : 'Birthdate' ?></th>
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'الجنس' : 'Gender' ?></th>
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'التشخيص' : 'Diagnosis' ?></th>
                            <th style="padding:16px 20px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($children as $c): ?>
                            <tr style="border-bottom:1px solid var(--c-line);">
                                <td style="padding:16px 20px; color:var(--c-ink); font-weight:600;"><?= esc($c['name']) ?></td>
                                <td style="padding:16px 20px; color:var(--c-ink-soft);" dir="ltr"><?= esc($c['birthdate'] ? format_date($c['birthdate']) : '—') ?></td>
                                <td style="padding:16px 20px; color:var(--c-ink-soft);"><?= esc($genderLabel($c['gender'])) ?></td>
                                <td style="padding:16px 20px; color:var(--c-ink-soft);"><?= esc($c['diagnosis'] ?: '—') ?></td>
                                <td style="padding:16px 20px; text-align:<?= $rtl ? 'left' : 'right' ?>;">
                                    <form method="post" action="<?= url('user/profile.php') ?>" onsubmit="return confirm('<?= $rtl ? 'هل أنت متأكد من حذف هذا الطفل؟' : 'Remove this child?' ?>');" style="margin:0;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_child">
                                        <input type="hidden" name="child_id" value="<?= (int)$c['id'] ?>">
                                        <button type="submit" class="btn btn--ghost btn--sm"><?= $rtl ? 'حذف' : 'Remove' ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
