<?php
/**
 * Family portal — appointments. Lists bookings linked to this family.
 */
require_once __DIR__ . '/../includes/db.php';
require_family();

$rtl    = is_rtl();
$family = family_user();
$fid    = (int)$family['id'];

$bookings = q(
    'SELECT * FROM bookings WHERE family_id = ? ORDER BY preferred_date DESC, created_at DESC',
    [$fid]
)->fetchAll();

// Localized booking-status labels + a soft colour for each badge.
function booking_status_meta(string $status, bool $rtl): array
{
    $map = [
        'new'       => [$rtl ? 'جديد'    : 'New',       '#92400e', '#fef3c7'],
        'contacted' => [$rtl ? 'تم التواصل' : 'Contacted', '#1e40af', '#dbeafe'],
        'confirmed' => [$rtl ? 'مؤكَّد'   : 'Confirmed', '#14532d', '#dcfce7'],
        'completed' => [$rtl ? 'مكتمل'   : 'Completed', '#3730a3', '#e0e7ff'],
        'cancelled' => [$rtl ? 'ملغى'    : 'Cancelled', '#7f1d1d', '#fee2e2'],
    ];
    return $map[$status] ?? [ucfirst($status), '#404040', '#eee'];
}

$PAGE_TITLE = $rtl ? 'المواعيد' : 'Appointments';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
    <div class="container page-banner__inner">
        <div class="page-banner__tag"><?= $rtl ? 'بوابة الأسر' : 'Family Portal' ?></div>
        <h1 class="page-banner__title"><?= $rtl ? 'مواعيد' : 'Your' ?> <em><?= $rtl ? 'طفلك' : 'appointments' ?></em></h1>
        <p class="page-banner__desc"><?= $rtl
            ? 'جميع مواعيد الجلسات المرتبطة بحسابك وحالتها الحالية.'
            : 'All session appointments linked to your account and their current status.' ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php $PORTAL_ACTIVE = 'appointments'; require __DIR__ . '/_nav.php'; ?>

        <?php if (!$bookings): ?>
            <div class="form-card text-center" style="margin-top:40px;">
                <h3 class="info-card__title"><?= $rtl ? 'لا توجد مواعيد بعد' : 'No appointments yet' ?></h3>
                <p class="info-card__desc" style="margin-bottom:24px;"><?= $rtl
                    ? 'لم يُربَط أيّ موعد بحسابك حتى الآن. يمكنك حجز موعد جديد لطفلك في أي وقت.'
                    : 'No appointments are linked to your account yet. You can book a new session for your child anytime.' ?></p>
                <a href="<?= url('pages/book.php') ?>" class="btn btn--flame"><?= $rtl ? 'حجز موعد' : 'Book an appointment' ?> <span class="btn__arrow">&rarr;</span></a>
            </div>
        <?php else: ?>
            <div class="form-card" style="margin-top:40px; padding:0; overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; min-width:640px;">
                    <thead>
                        <tr style="text-align:<?= $rtl ? 'right' : 'left' ?>; border-bottom:1.5px solid var(--c-line);">
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'الخدمة' : 'Service' ?></th>
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'الطفل' : 'Child' ?></th>
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'التاريخ' : 'Date' ?></th>
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'الوقت' : 'Time' ?></th>
                            <th style="padding:16px 20px; font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--c-flame-dark);"><?= $rtl ? 'الحالة' : 'Status' ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                            <?php [$label, $fg, $bg] = booking_status_meta($b['status'], $rtl); ?>
                            <tr style="border-bottom:1px solid var(--c-line);">
                                <td style="padding:16px 20px; color:var(--c-ink);"><?= esc($b['service'] ?: ($rtl ? '—' : '—')) ?></td>
                                <td style="padding:16px 20px; color:var(--c-ink-soft);"><?= esc($b['child_name'] ?: '—') ?></td>
                                <td style="padding:16px 20px; color:var(--c-ink-soft);" dir="ltr"><?= esc($b['preferred_date'] ? format_date($b['preferred_date']) : '—') ?></td>
                                <td style="padding:16px 20px; color:var(--c-ink-soft);"><?= esc($b['preferred_time'] ?: '—') ?></td>
                                <td style="padding:16px 20px;">
                                    <span style="display:inline-block; padding:5px 12px; border-radius:100px; font-size:.8rem; font-weight:600; color:<?= $fg ?>; background:<?= $bg ?>;"><?= esc($label) ?></span>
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
