<?php
/**
 * Admin — Bookings: list, inline status + admin notes update.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'bookings';
$statuses = ['new','contacted','confirmed','completed','cancelled'];

/* ---- Update (status + admin notes) ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    if (verify_csrf()) {
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $notes = trim($_POST['admin_notes'] ?? '');
        if ($id > 0 && in_array($status, $statuses, true)) {
            q('UPDATE bookings SET status = ?, admin_notes = ? WHERE id = ?', [$status, $notes, $id]);
            flash('success', 'Booking updated.');
        }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/bookings.php');
}

$bookings = db()->query('SELECT * FROM bookings ORDER BY created_at DESC')->fetchAll();

$PAGE_TITLE = 'Bookings';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div><h1>Bookings</h1><p>Appointment requests submitted through the booking wizard.</p></div>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Parent / Child</th><th>Service</th><th>Preferred</th><th>Contact</th><th>Status &amp; notes</th><th>Submitted</th></tr>
    </thead>
    <tbody>
      <?php if (!$bookings): ?>
        <tr><td colspan="6" class="admin-table__empty">No bookings yet.</td></tr>
      <?php else: foreach ($bookings as $b): ?>
        <tr>
          <td>
            <strong><?= esc($b['parent_name']) ?></strong>
            <?php if ($b['child_name']): ?>
              <div class="muted">Child: <?= esc($b['child_name']) ?><?= $b['child_age'] ? ' (' . esc($b['child_age']) . ')' : '' ?></div>
            <?php endif; ?>
            <?php if ($b['relationship']): ?><div class="muted"><?= esc($b['relationship']) ?></div><?php endif; ?>
          </td>
          <td class="muted">
            <?= esc($b['service'] ?: '—') ?>
            <?php if ($b['specialist_pref']): ?><div>Pref: <?= esc($b['specialist_pref']) ?></div><?php endif; ?>
          </td>
          <td class="muted">
            <?= esc($b['preferred_date'] ? format_date($b['preferred_date']) : '—') ?>
            <?php if ($b['preferred_time']): ?><div><?= esc($b['preferred_time']) ?></div><?php endif; ?>
          </td>
          <td class="muted">
            <div><?= esc($b['parent_phone']) ?></div>
            <?php if ($b['parent_email']): ?><div><a href="mailto:<?= esc($b['parent_email']) ?>"><?= esc($b['parent_email']) ?></a></div><?php endif; ?>
            <?php if ($b['notes']): ?><div class="msg-full open" style="margin-top:6px"><?= esc($b['notes']) ?></div><?php endif; ?>
          </td>
          <td style="min-width:260px">
            <form method="post" action="<?= esc(BASE_URL) ?>/admin/bookings.php">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
              <select name="status" style="margin-bottom:8px;width:100%;padding:7px 9px;border:1px solid #e5e7eb;border-radius:8px;font-family:inherit">
                <?php foreach ($statuses as $st): ?>
                  <option value="<?= esc($st) ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= esc(ucfirst($st)) ?></option>
                <?php endforeach; ?>
              </select>
              <textarea name="admin_notes" placeholder="Admin notes…" style="width:100%;min-height:54px;padding:7px 9px;border:1px solid #e5e7eb;border-radius:8px;font-family:inherit;font-size:13px;margin-bottom:8px"><?= esc($b['admin_notes']) ?></textarea>
              <button type="submit" class="admin-btn admin-btn--primary admin-btn--sm">Save</button>
            </form>
          </td>
          <td class="muted"><?= esc(format_date($b['created_at'])) ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
