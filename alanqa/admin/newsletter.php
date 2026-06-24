<?php
/**
 * Admin — Newsletter subscribers: toggle active, CSV export.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'newsletter';

/* ---- CSV export ---- */
if (($_GET['export'] ?? '') === 'csv') {
    $rows = db()->query('SELECT * FROM newsletter ORDER BY created_at DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="newsletter-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID','Email','Name','Active','Subscribed']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['id'], $r['email'], $r['name'], $r['active'], $r['created_at']]);
    }
    fclose($out);
    exit;
}

/* ---- Toggle active ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    if (verify_csrf()) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            q('UPDATE newsletter SET active = 1 - active WHERE id = ?', [$id]);
            flash('success', 'Subscriber updated.');
        }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/newsletter.php');
}

$subs = db()->query('SELECT * FROM newsletter ORDER BY created_at DESC')->fetchAll();

$PAGE_TITLE = 'Newsletter';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div><h1>Newsletter</h1><p>People subscribed to receive updates.</p></div>
  <div class="admin-page-head__actions">
    <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/newsletter.php?export=csv">⤓ Export CSV</a>
  </div>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Email</th><th>Name</th><th>Status</th><th>Subscribed</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (!$subs): ?>
        <tr><td colspan="5" class="admin-table__empty">No subscribers yet.</td></tr>
      <?php else: foreach ($subs as $s): ?>
        <tr>
          <td><strong><?= esc($s['email']) ?></strong></td>
          <td class="muted"><?= esc($s['name'] ?: '—') ?></td>
          <td><span class="badge badge--<?= $s['active'] ? 'active' : 'inactive' ?>"><?= $s['active'] ? 'Active' : 'Inactive' ?></span></td>
          <td class="muted"><?= esc(format_date($s['created_at'])) ?></td>
          <td>
            <form method="post" action="<?= esc(BASE_URL) ?>/admin/newsletter.php" class="inline-form">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <button type="submit" class="admin-btn admin-btn--ghost admin-btn--sm"><?= $s['active'] ? 'Deactivate' : 'Activate' ?></button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
