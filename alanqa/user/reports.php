<?php
/**
 * Family portal — session reports. Shows only reports for this family's
 * children that are flagged visible_to_family. Private notes are NEVER shown.
 */
require_once __DIR__ . '/../includes/db.php';
require_family();

$rtl    = is_rtl();
$family = family_user();
$fid    = (int)$family['id'];

// Collect this family's children ids.
$childIds = q('SELECT id FROM children WHERE family_id = ?', [$fid])->fetchAll(PDO::FETCH_COLUMN);

$reports = [];
if ($childIds) {
    $in     = implode(',', array_fill(0, count($childIds), '?'));
    $reports = q(
        "SELECT r.session_date, r.service_type, r.specialist, r.summary, r.next_steps, c.name AS child_name
           FROM reports r
           JOIN children c ON c.id = r.child_id
          WHERE r.child_id IN ($in) AND r.visible_to_family = 1
          ORDER BY r.session_date DESC, r.id DESC",
        $childIds
    )->fetchAll();
}

$PAGE_TITLE = $rtl ? 'التقارير' : 'Reports';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container page-banner__inner">
        <div class="page-banner__tag"><?= $rtl ? 'بوابة الأسر' : 'Family Portal' ?></div>
        <h1 class="page-banner__title"><?= $rtl ? 'تقارير' : 'Session' ?> <em><?= $rtl ? 'الجلسات' : 'reports' ?></em></h1>
        <p class="page-banner__desc"><?= $rtl
            ? 'ملخّصات الجلسات والخطوات القادمة التي يشاركها معك فريق الأخصائيين.'
            : 'Session summaries and next steps shared with you by our specialist team.' ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php $PORTAL_ACTIVE = 'reports'; require __DIR__ . '/_nav.php'; ?>

        <?php if (!$reports): ?>
            <div class="form-card text-center" style="margin-top:40px;">
                <h3 class="info-card__title"><?= $rtl ? 'لا توجد تقارير بعد' : 'No reports yet' ?></h3>
                <p class="info-card__desc"><?= $rtl
                    ? 'بمجرّد أن يشارك فريقنا تقرير جلسةٍ لطفلك، سيظهر هنا.'
                    : 'As soon as our team shares a session report for your child, it will appear here.' ?></p>
            </div>
        <?php else: ?>
            <div class="card-grid" style="margin-top:40px;">
                <?php foreach ($reports as $r): ?>
                    <article class="form-card">
                        <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:baseline; justify-content:space-between; margin-bottom:18px;">
                            <h3 class="info-card__title" style="margin:0;"><?= esc($r['child_name']) ?></h3>
                            <span class="info-card__num" style="margin:0;" dir="ltr"><?= esc($r['session_date'] ? format_date($r['session_date']) : '') ?></span>
                        </div>
                        <p class="form-hint" style="font-size:.9rem; margin-bottom:18px;">
                            <?php if ($r['service_type']): ?>
                                <strong style="color:var(--c-flame-dark);"><?= esc($r['service_type']) ?></strong>
                            <?php endif; ?>
                            <?php if ($r['specialist']): ?>
                                <?= $r['service_type'] ? ' · ' : '' ?><?= $rtl ? 'الأخصائي: ' : 'Specialist: ' ?><?= esc($r['specialist']) ?>
                            <?php endif; ?>
                        </p>
                        <?php if (trim((string)$r['summary']) !== ''): ?>
                            <h4 style="font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark); margin-bottom:6px;"><?= $rtl ? 'ملخّص الجلسة' : 'Summary' ?></h4>
                            <p class="info-card__desc" style="margin-bottom:18px;"><?= nl2br(esc($r['summary'])) ?></p>
                        <?php endif; ?>
                        <?php if (trim((string)$r['next_steps']) !== ''): ?>
                            <h4 style="font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark); margin-bottom:6px;"><?= $rtl ? 'الخطوات القادمة' : 'Next steps' ?></h4>
                            <p class="info-card__desc"><?= nl2br(esc($r['next_steps'])) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
