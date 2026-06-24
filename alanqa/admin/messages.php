<?php
/**
 * Admin — Contact messages: mark read / archive, expandable body, mailto reply.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'messages';
$statuses = ['new','read','replied','archived'];

/* ---- Status action ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'status') {
    if (verify_csrf()) {
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if ($id > 0 && in_array($status, $statuses, true)) {
            q('UPDATE messages SET status = ? WHERE id = ?', [$status, $id]);
            flash('success', 'Message updated.');
        }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/messages.php');
}

$messages = db()->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();

$PAGE_TITLE = 'Messages';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div><h1>Messages</h1><p>Enquiries submitted through the contact form.</p></div>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>From</th><th>Subject &amp; message</th><th>Status</th><th>Received</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (!$messages): ?>
        <tr><td colspan="5" class="admin-table__empty">No messages yet.</td></tr>
      <?php else: foreach ($messages as $m):
        $reply = 'mailto:' . rawurlencode($m['email']) . '?subject=' . rawurlencode('Re: ' . ($m['subject'] ?: 'Your message'));
      ?>
        <tr>
          <td>
            <strong><?= esc($m['name']) ?></strong>
            <div class="muted"><a href="mailto:<?= esc($m['email']) ?>"><?= esc($m['email']) ?></a></div>
            <?php if ($m['phone']): ?><div class="muted"><?= esc($m['phone']) ?></div><?php endif; ?>
          </td>
          <td>
            <strong><?= esc($m['subject'] ?: '(No subject)') ?></strong>
            <?php if ($m['category']): ?><span class="badge"><?= esc($m['category']) ?></span><?php endif; ?>
            <div>
              <span class="msg-expand" data-target="msg-<?= (int)$m['id'] ?>">View</span>
              <div class="msg-full" id="msg-<?= (int)$m['id'] ?>"><?= esc($m['message']) ?></div>
            </div>
          </td>
          <td><span class="badge badge--<?= esc($m['status']) ?>"><?= esc($m['status']) ?></span></td>
          <td class="muted"><?= esc(format_date($m['created_at'])) ?></td>
          <td>
            <div class="admin-table__actions">
              <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc($reply) ?>">Reply</a>
              <?php if ($m['status'] === 'new'): ?>
                <form method="post" action="<?= esc(BASE_URL) ?>/admin/messages.php" class="inline-form">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                  <input type="hidden" name="status" value="read">
                  <button type="submit" class="admin-btn admin-btn--ghost admin-btn--sm">Mark read</button>
                </form>
              <?php endif; ?>
              <?php if ($m['status'] !== 'archived'): ?>
                <form method="post" action="<?= esc(BASE_URL) ?>/admin/messages.php" class="inline-form">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                  <input type="hidden" name="status" value="archived">
                  <button type="submit" class="admin-btn admin-btn--ghost admin-btn--sm">Archive</button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
