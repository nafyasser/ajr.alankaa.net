<?php
/**
 * Family portal — dashboard. Welcome + live counts + cards to each section.
 */
require_once __DIR__ . '/../includes/db.php';
require_family();

$rtl    = is_rtl();
$family = family_user();
$fid    = (int)$family['id'];
$today  = date('Y-m-d');

// Live counts.
$childCount = (int) q('SELECT COUNT(*) FROM children WHERE family_id = ?', [$fid])->fetchColumn();

$upcomingCount = (int) q(
    "SELECT COUNT(*) FROM bookings
     WHERE family_id = ? AND status IN ('new','contacted','confirmed')
       AND preferred_date IS NOT NULL AND preferred_date >= ?",
    [$fid, $today]
)->fetchColumn();

$reportCount = (int) q(
    'SELECT COUNT(*) FROM reports r
       JOIN children c ON c.id = r.child_id
      WHERE c.family_id = ? AND r.visible_to_family = 1',
    [$fid]
)->fetchColumn();

$PAGE_TITLE = $rtl ? 'بوابة الأسر' : 'Family Portal';
$PAGE_DESC  = $rtl ? 'متابعة رحلة طفلك مع مؤسسة العنقاء.' : 'Follow your child\'s journey with Al-Anqa.';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container page-banner__inner">
        <div class="page-banner__tag"><?= $rtl ? 'بوابة الأسر' : 'Family Portal' ?></div>
        <h1 class="page-banner__title"><?= $rtl ? 'أهلًا بك، ' : 'Welcome, ' ?><em><?= esc($family['parent_name']) ?></em></h1>
        <p class="page-banner__desc"><?= $rtl
            ? 'من هنا يمكنك متابعة أطفالك، ومواعيدهم القادمة، والتقارير التي يشاركها فريقنا معك.'
            : 'From here you can follow your children, their upcoming appointments and the reports our team shares with you.' ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php $PORTAL_ACTIVE = 'dashboard'; require __DIR__ . '/_nav.php'; ?>

        <div class="card-grid card-grid--3" style="margin-top:40px;">
            <a class="info-card" href="<?= url('user/profile.php') ?>">
                <div class="info-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M21 21v-2a4 4 0 0 0-3-3.87"/></svg>
                </div>
                <div class="info-card__num"><?= $childCount ?></div>
                <h3 class="info-card__title"><?= $rtl ? 'أطفالي' : 'My children' ?></h3>
                <p class="info-card__desc"><?= $rtl
                    ? 'إدارة بيانات أطفالك المسجّلين وإضافة طفل جديد.'
                    : 'Manage your registered children and add a new child.' ?></p>
            </a>

            <a class="info-card" href="<?= url('user/appointments.php') ?>">
                <div class="info-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                </div>
                <div class="info-card__num"><?= $upcomingCount ?></div>
                <h3 class="info-card__title"><?= $rtl ? 'المواعيد القادمة' : 'Upcoming appointments' ?></h3>
                <p class="info-card__desc"><?= $rtl
                    ? 'اطّلع على مواعيد جلسات طفلك القادمة وحالتها.'
                    : 'View your child\'s upcoming session appointments and their status.' ?></p>
            </a>

            <a class="info-card" href="<?= url('user/reports.php') ?>">
                <div class="info-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                </div>
                <div class="info-card__num"><?= $reportCount ?></div>
                <h3 class="info-card__title"><?= $rtl ? 'أحدث التقارير' : 'Latest reports' ?></h3>
                <p class="info-card__desc"><?= $rtl
                    ? 'تقارير الجلسات التي شاركها معك فريق الأخصائيين.'
                    : 'Session reports shared with you by our specialist team.' ?></p>
            </a>
        </div>

        <div class="section__cta">
            <a href="<?= url('pages/book.php') ?>" class="btn btn--flame"><?= $rtl ? 'حجز موعد جديد' : 'Book a new appointment' ?> <span class="btn__arrow">&rarr;</span></a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
