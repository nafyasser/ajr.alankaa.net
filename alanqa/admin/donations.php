<?php
/**
 * Admin — Donations: list, inline status update, CSV export.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'donations';
$statuses = ['pending','contacted','confirmed','received','cancelled'];

/* ---- CSV export (must run before any output) ---- */
if (($_GET['export'] ?? '') === 'csv') {
    $rows = db()->query('SELECT * FROM donations ORDER BY created_at DESC')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="donations-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
    fputcsv($out, ['ID','Donor name','Email','Phone','Amount','Currency','Type','Directed to','Donor type','Anonymous','Newsletter','Status','Message','Notes','Created']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'], $r['donor_name'], $r['donor_email'], $r['donor_phone'], $r['amount'], $r['currency'],
            $r['donation_type'], $r['directed_to'], $r['donor_type'], $r['anonymous'], $r['newsletter'],
            $r['status'], $r['message'], $r['notes'], $r['created_at'],
        ]);
    }
    fclose($out);
    exit;
}

/* ---- Inline status update ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'status') {
    if (verify_csrf()) {
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($id > 0 && in_array($status, $statuses, true)) {
            q('UPDATE donations SET status = ? WHERE id = ?', [$status, $id]);
            flash('success', 'Donation status updated.');
        }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/donations.php');
}

$donations = db()->query('SELECT * FROM donations ORDER BY created_at DESC')->fetchAll();

$PAGE_TITLE = 'Donations';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div><h1>Donations</h1><p>Pledges and gifts submitted through the donate form.</p></div>
  <div class="admin-page-head__actions">
    <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/donations.php?export=csv">⤓ Export CSV</a>
  </div>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Donor</th><th>Contact</th><th>Amount</th><th>Type</th><th>Directed to</th><th>Status</th><th>Date</th></tr>
    </thead>
    <tbody>
      <?php if (!$donations): ?>
        <tr><td colspan="7" class="admin-table__empty">No donations yet.</td></tr>
      <?php else: foreach ($donations as $d): ?>
        <tr>
          <td>
            <strong><?= esc($d['anonymous'] ? '(Anonymous) ' . $d['donor_name'] : $d['donor_name']) ?></strong>
            <div class="muted"><?= esc(ucfirst($d['donor_type'])) ?></div>
          </td>
          <td class="muted">
            <a href="mailto:<?= esc($d['donor_email']) ?>"><?= esc($d['donor_email']) ?></a>
            <?php if ($d['donor_phone']): ?><div><?= esc($d['donor_phone']) ?></div><?php endif; ?>
          </td>
          <td class="num"><?= esc($d['currency']) ?> <?= number_format((float)$d['amount'], 2) ?></td>
          <td class="muted"><?= esc($d['donation_type']) ?></td>
          <td class="muted"><?= esc($d['directed_to'] ?: '—') ?></td>
          <td>
            <form method="post" action="<?= esc(BASE_URL) ?>/admin/donations.php" class="inline-form js-autosubmit">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="status">
              <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
              <select name="status">
                <?php foreach ($statuses as $st): ?>
                  <option value="<?= esc($st) ?>" <?= $d['status'] === $st ? 'selected' : '' ?>><?= esc(ucfirst($st)) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </td>
          <td class="muted"><?= esc(format_date($d['created_at'])) ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
