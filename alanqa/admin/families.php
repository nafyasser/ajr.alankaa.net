<?php
/**
 * Admin — Families (beneficiary portal accounts).
 * List view: verify / activate / deactivate.
 * Detail view (?id=): children + reports, with an "add report" form.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'families';

$id = (int)($_GET['id'] ?? 0);
$detail = $id > 0;

/* ---- Account actions (verify / activate / deactivate) ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'account') {
    if (verify_csrf()) {
        $fid = (int)($_POST['id'] ?? 0);
        $op = $_POST['op'] ?? '';
        if ($fid > 0) {
            switch ($op) {
                case 'verify':     q('UPDATE families SET verified = 1 WHERE id = ?', [$fid]); flash('success', 'Family verified.'); break;
                case 'activate':   q('UPDATE families SET active = 1 WHERE id = ?', [$fid]);   flash('success', 'Family activated.'); break;
                case 'deactivate': q('UPDATE families SET active = 0 WHERE id = ?', [$fid]);   flash('success', 'Family deactivated.'); break;
            }
        }
    } else { flash('error', 'Invalid request.'); }
    redirect($detail ? 'admin/families.php?id=' . $id : 'admin/families.php');
}

/* ---- Add report ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_report') {
    if (verify_csrf()) {
        $child_id = (int)($_POST['child_id'] ?? 0);
        // verify the child belongs to this family
        $owned = $child_id > 0 && $id > 0
            && q('SELECT 1 FROM children WHERE id = ? AND family_id = ?', [$child_id, $id])->fetchColumn();
        if ($owned) {
            q('INSERT INTO reports (child_id, session_date, service_type, specialist, summary, next_steps, private_notes, visible_to_family)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [
                $child_id,
                ($_POST['session_date'] ?? '') ?: null,
                trim($_POST['service_type'] ?? '') ?: null,
                trim($_POST['specialist'] ?? '') ?: null,
                trim($_POST['summary'] ?? '') ?: null,
                trim($_POST['next_steps'] ?? '') ?: null,
                trim($_POST['private_notes'] ?? '') ?: null,
                isset($_POST['visible_to_family']) ? 1 : 0,
            ]);
            flash('success', 'Report added.');
        } else {
            flash('error', 'Invalid child selected.');
        }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/families.php?id=' . $id);
}

if ($detail) {
    $family = q('SELECT * FROM families WHERE id = ? LIMIT 1', [$id])->fetch();
    if (!$family) { flash('error', 'Family not found.'); redirect('admin/families.php'); }
    $children = q('SELECT * FROM children WHERE family_id = ? ORDER BY name ASC', [$id])->fetchAll();
    $child_ids = array_column($children, 'id');
    $reports = [];
    if ($child_ids) {
        $ph = implode(',', array_fill(0, count($child_ids), '?'));
        $reports = q("SELECT * FROM reports WHERE child_id IN ($ph) ORDER BY session_date DESC, id DESC", $child_ids)->fetchAll();
    }
    $reports_by_child = [];
    foreach ($reports as $r) { $reports_by_child[$r['child_id']][] = $r; }
}

$PAGE_TITLE = $detail ? 'Family Details' : 'Families';
require __DIR__ . '/includes/header.php';
?>

<?php if ($detail): ?>

  <div class="admin-page-head">
    <div>
      <h1><?= esc($family['parent_name']) ?></h1>
      <p><?= esc($family['email']) ?><?= $family['phone'] ? ' · ' . esc($family['phone']) : '' ?></p>
    </div>
    <div class="admin-page-head__actions">
      <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/families.php">← Back to list</a>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card__head"><h2>Account</h2></div>
    <dl class="detail-grid">
      <div class="detail-row"><dt>Verified</dt><dd><span class="badge badge--<?= $family['verified'] ? 'yes' : 'no' ?>"><?= $family['verified'] ? 'Yes' : 'No' ?></span></dd></div>
      <div class="detail-row"><dt>Active</dt><dd><span class="badge badge--<?= $family['active'] ? 'active' : 'inactive' ?>"><?= $family['active'] ? 'Active' : 'Inactive' ?></span></dd></div>
      <div class="detail-row"><dt>Address</dt><dd><?= esc($family['address'] ?: '—') ?></dd></div>
      <div class="detail-row"><dt>Registered</dt><dd><?= esc(format_date($family['created_at'])) ?></dd></div>
    </dl>
    <div class="admin-form__actions">
      <?php if (!$family['verified']): ?>
        <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="account"><input type="hidden" name="op" value="verify"><input type="hidden" name="id" value="<?= (int)$family['id'] ?>"><button class="admin-btn admin-btn--primary admin-btn--sm">Verify</button></form>
      <?php endif; ?>
      <?php if ($family['active']): ?>
        <form method="post" class="inline-form" data-confirm="Deactivate this family account?"><?= csrf_field() ?><input type="hidden" name="action" value="account"><input type="hidden" name="op" value="deactivate"><input type="hidden" name="id" value="<?= (int)$family['id'] ?>"><button class="admin-btn admin-btn--danger admin-btn--sm">Deactivate</button></form>
      <?php else: ?>
        <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="account"><input type="hidden" name="op" value="activate"><input type="hidden" name="id" value="<?= (int)$family['id'] ?>"><button class="admin-btn admin-btn--ghost admin-btn--sm">Activate</button></form>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!$children): ?>
    <div class="admin-card"><p class="muted" style="margin:0">No children registered for this family.</p></div>
  <?php else: foreach ($children as $c): ?>
    <div class="admin-card">
      <div class="admin-card__head">
        <h2><?= esc($c['name']) ?></h2>
        <span class="muted"><?= esc($c['diagnosis'] ?: 'No diagnosis recorded') ?></span>
      </div>

      <?php $crep = $reports_by_child[$c['id']] ?? []; ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead><tr><th>Date</th><th>Service</th><th>Specialist</th><th>Summary</th><th>Visible</th></tr></thead>
          <tbody>
            <?php if (!$crep): ?>
              <tr><td colspan="5" class="admin-table__empty">No reports yet.</td></tr>
            <?php else: foreach ($crep as $r): ?>
              <tr>
                <td class="muted"><?= esc($r['session_date'] ? format_date($r['session_date']) : '—') ?></td>
                <td><?= esc($r['service_type'] ?: '—') ?></td>
                <td class="muted"><?= esc($r['specialist'] ?: '—') ?></td>
                <td class="cell-truncate"><?= esc($r['summary'] ?: '—') ?></td>
                <td><span class="badge badge--<?= $r['visible_to_family'] ? 'yes' : 'no' ?>"><?= $r['visible_to_family'] ? 'Yes' : 'No' ?></span></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>

      <details>
        <summary class="msg-expand">+ Add report for <?= esc($c['name']) ?></summary>
        <form class="admin-form" method="post" action="<?= esc(BASE_URL) ?>/admin/families.php?id=<?= $id ?>" style="margin-top:14px">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_report">
          <input type="hidden" name="child_id" value="<?= (int)$c['id'] ?>">
          <div class="row2">
            <div class="admin-form__group"><label>Session date</label><input type="date" name="session_date"></div>
            <div class="admin-form__group"><label>Service type</label><input type="text" name="service_type"></div>
          </div>
          <div class="admin-form__group"><label>Specialist</label><input type="text" name="specialist"></div>
          <div class="admin-form__group"><label>Summary</label><textarea name="summary"></textarea></div>
          <div class="admin-form__group"><label>Next steps</label><textarea name="next_steps"></textarea></div>
          <div class="admin-form__group"><label>Private notes (not shown to family)</label><textarea name="private_notes"></textarea></div>
          <div class="admin-form__check">
            <input type="checkbox" id="vis-<?= (int)$c['id'] ?>" name="visible_to_family" value="1" checked>
            <label for="vis-<?= (int)$c['id'] ?>">Visible to family</label>
          </div>
          <div class="admin-form__actions"><button type="submit" class="admin-btn admin-btn--primary">Add report</button></div>
        </form>
      </details>
    </div>
  <?php endforeach; endif; ?>

<?php else: ?>

  <?php $families = db()->query('SELECT id, parent_name, email, phone, verified, active, created_at FROM families ORDER BY created_at DESC')->fetchAll(); ?>

  <div class="admin-page-head">
    <div><h1>Families</h1><p>Beneficiary portal accounts.</p></div>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Parent</th><th>Email</th><th>Phone</th><th>Verified</th><th>Active</th><th>Registered</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (!$families): ?>
          <tr><td colspan="7" class="admin-table__empty">No families yet.</td></tr>
        <?php else: foreach ($families as $f): ?>
          <tr>
            <td><strong><?= esc($f['parent_name']) ?></strong></td>
            <td class="muted"><?= esc($f['email']) ?></td>
            <td class="muted"><?= esc($f['phone'] ?: '—') ?></td>
            <td><span class="badge badge--<?= $f['verified'] ? 'yes' : 'no' ?>"><?= $f['verified'] ? 'Yes' : 'No' ?></span></td>
            <td><span class="badge badge--<?= $f['active'] ? 'active' : 'inactive' ?>"><?= $f['active'] ? 'Active' : 'Inactive' ?></span></td>
            <td class="muted"><?= esc(format_date($f['created_at'])) ?></td>
            <td>
              <div class="admin-table__actions">
                <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc(BASE_URL) ?>/admin/families.php?id=<?= (int)$f['id'] ?>">View</a>
                <?php if (!$f['verified']): ?>
                  <form method="post" action="<?= esc(BASE_URL) ?>/admin/families.php" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="account"><input type="hidden" name="op" value="verify"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="admin-btn admin-btn--ghost admin-btn--sm">Verify</button></form>
                <?php endif; ?>
                <?php if ($f['active']): ?>
                  <form method="post" action="<?= esc(BASE_URL) ?>/admin/families.php" class="inline-form" data-confirm="Deactivate this family?"><?= csrf_field() ?><input type="hidden" name="action" value="account"><input type="hidden" name="op" value="deactivate"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="admin-btn admin-btn--danger admin-btn--sm">Deactivate</button></form>
                <?php else: ?>
                  <form method="post" action="<?= esc(BASE_URL) ?>/admin/families.php" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="account"><input type="hidden" name="op" value="activate"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="admin-btn admin-btn--ghost admin-btn--sm">Activate</button></form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
