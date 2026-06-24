<?php
/**
 * Admin dashboard — stat cards + recent activity tables.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV  = 'dashboard';
$PAGE_TITLE = 'Dashboard';

/* ---- Stats ---- */
$stat_donations_total   = (int) db()->query('SELECT COUNT(*) FROM donations')->fetchColumn();
$stat_pending_amount    = (float) db()->query("SELECT COALESCE(SUM(amount),0) FROM donations WHERE status='pending'")->fetchColumn();
$stat_new_bookings      = (int) db()->query("SELECT COUNT(*) FROM bookings WHERE status='new'")->fetchColumn();
$stat_new_volunteers    = (int) db()->query("SELECT COUNT(*) FROM volunteers WHERE status='new'")->fetchColumn();
$stat_unread_messages   = (int) db()->query("SELECT COUNT(*) FROM messages WHERE status='new'")->fetchColumn();
$stat_subscribers       = (int) db()->query('SELECT COUNT(*) FROM newsletter WHERE active=1')->fetchColumn();

/* ---- Recent activity ---- */
$recent_donations = db()->query('SELECT id, donor_name, amount, currency, donation_type, status, created_at FROM donations ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recent_bookings  = db()->query('SELECT id, parent_name, service, preferred_date, status, created_at FROM bookings ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recent_messages  = db()->query('SELECT id, name, subject, status, created_at FROM messages ORDER BY created_at DESC LIMIT 5')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div>
    <h1>Dashboard</h1>
    <p>Overview of activity across the foundation's site.</p>
  </div>
</div>

<div class="admin-stat-grid">
  <div class="admin-stat-card">
    <div class="admin-stat-card__label">Total Donations</div>
    <div class="admin-stat-card__num"><?= number_format($stat_donations_total) ?></div>
    <div class="admin-stat-card__sub">records logged</div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-card__label">Pending Amount</div>
    <div class="admin-stat-card__num">$<?= number_format($stat_pending_amount, 0) ?></div>
    <div class="admin-stat-card__sub">awaiting confirmation</div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-card__label">New Bookings</div>
    <div class="admin-stat-card__num"><?= number_format($stat_new_bookings) ?></div>
    <div class="admin-stat-card__sub">need a response</div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-card__label">New Volunteers</div>
    <div class="admin-stat-card__num"><?= number_format($stat_new_volunteers) ?></div>
    <div class="admin-stat-card__sub">applications</div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-card__label">Unread Messages</div>
    <div class="admin-stat-card__num"><?= number_format($stat_unread_messages) ?></div>
    <div class="admin-stat-card__sub">in the inbox</div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-card__label">Subscribers</div>
    <div class="admin-stat-card__num"><?= number_format($stat_subscribers) ?></div>
    <div class="admin-stat-card__sub">active newsletter</div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card__head">
    <h2>Recent Donations</h2>
    <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc(BASE_URL) ?>/admin/donations.php">View all</a>
  </div>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Donor</th><th>Amount</th><th>Type</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if (!$recent_donations): ?>
          <tr><td colspan="5" class="admin-table__empty">No donations yet.</td></tr>
        <?php else: foreach ($recent_donations as $d): ?>
          <tr>
            <td><?= esc($d['donor_name']) ?></td>
            <td class="num"><?= esc($d['currency']) ?> <?= number_format((float)$d['amount'], 2) ?></td>
            <td class="muted"><?= esc($d['donation_type']) ?></td>
            <td><span class="badge badge--<?= esc($d['status']) ?>"><?= esc($d['status']) ?></span></td>
            <td class="muted"><?= esc(format_date($d['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card__head">
    <h2>Recent Bookings</h2>
    <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc(BASE_URL) ?>/admin/bookings.php">View all</a>
  </div>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Parent</th><th>Service</th><th>Preferred date</th><th>Status</th><th>Submitted</th></tr></thead>
      <tbody>
        <?php if (!$recent_bookings): ?>
          <tr><td colspan="5" class="admin-table__empty">No bookings yet.</td></tr>
        <?php else: foreach ($recent_bookings as $b): ?>
          <tr>
            <td><?= esc($b['parent_name']) ?></td>
            <td class="muted"><?= esc($b['service'] ?: '—') ?></td>
            <td class="muted"><?= esc($b['preferred_date'] ? format_date($b['preferred_date']) : '—') ?></td>
            <td><span class="badge badge--<?= esc($b['status']) ?>"><?= esc($b['status']) ?></span></td>
            <td class="muted"><?= esc(format_date($b['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card__head">
    <h2>Recent Messages</h2>
    <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc(BASE_URL) ?>/admin/messages.php">View all</a>
  </div>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>From</th><th>Subject</th><th>Status</th><th>Received</th></tr></thead>
      <tbody>
        <?php if (!$recent_messages): ?>
          <tr><td colspan="4" class="admin-table__empty">No messages yet.</td></tr>
        <?php else: foreach ($recent_messages as $m): ?>
          <tr>
            <td><?= esc($m['name']) ?></td>
            <td class="muted cell-truncate"><?= esc($m['subject'] ?: '—') ?></td>
            <td><span class="badge badge--<?= esc($m['status']) ?>"><?= esc($m['status']) ?></span></td>
            <td class="muted"><?= esc(format_date($m['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
