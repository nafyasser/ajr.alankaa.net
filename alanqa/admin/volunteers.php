<?php
/**
 * Admin — Volunteers: list, inline status + admin notes update.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'volunteers';
$statuses = ['new','interviewing','accepted','onboarding','active','inactive','rejected'];

/* ---- Update ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    if (verify_csrf()) {
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $notes = trim($_POST['admin_notes'] ?? '');
        if ($id > 0 && in_array($status, $statuses, true)) {
            q('UPDATE volunteers SET status = ?, admin_notes = ? WHERE id = ?', [$status, $notes, $id]);
            flash('success', 'Volunteer updated.');
        }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/volunteers.php');
}

$volunteers = db()->query('SELECT * FROM volunteers ORDER BY created_at DESC')->fetchAll();

$PAGE_TITLE = 'Volunteers';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div><h1>Volunteers</h1><p>Applications submitted through the volunteer form.</p></div>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Name</th><th>Contact</th><th>Area</th><th>Availability</th><th>Status &amp; notes</th><th>Applied</th></tr>
    </thead>
    <tbody>
      <?php if (!$volunteers): ?>
        <tr><td colspan="6" class="admin-table__empty">No volunteers yet.</td></tr>
      <?php else: foreach ($volunteers as $v): ?>
        <tr>
          <td>
            <strong><?= esc($v['first_name'] . ' ' . $v['last_name']) ?></strong>
            <?php if ($v['motivation']): ?>
              <div class="msg-full open" style="margin-top:6px;max-width:280px"><?= esc($v['motivation']) ?></div>
            <?php endif; ?>
          </td>
          <td class="muted">
            <div><a href="mailto:<?= esc($v['email']) ?>"><?= esc($v['email']) ?></a></div>
            <div><?= esc($v['phone']) ?></div>
          </td>
          <td class="muted"><?= esc($v['area'] ?: '—') ?></td>
          <td class="muted"><?= esc($v['hours_per_week'] ?: '—') ?></td>
          <td style="min-width:260px">
            <form method="post" action="<?= esc(BASE_URL) ?>/admin/volunteers.php">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
              <select name="status" style="margin-bottom:8px;width:100%;padding:7px 9px;border:1px solid #e5e7eb;border-radius:8px;font-family:inherit">
                <?php foreach ($statuses as $st): ?>
                  <option value="<?= esc($st) ?>" <?= $v['status'] === $st ? 'selected' : '' ?>><?= esc(ucfirst($st)) ?></option>
                <?php endforeach; ?>
              </select>
              <textarea name="admin_notes" placeholder="Admin notes…" style="width:100%;min-height:54px;padding:7px 9px;border:1px solid #e5e7eb;border-radius:8px;font-family:inherit;font-size:13px;margin-bottom:8px"><?= esc($v['admin_notes']) ?></textarea>
              <button type="submit" class="admin-btn admin-btn--primary admin-btn--sm">Save</button>
            </form>
          </td>
          <td class="muted"><?= esc(format_date($v['created_at'])) ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
