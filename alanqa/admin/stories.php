<?php
/**
 * Admin — Stories list with search, filters, delete.
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV  = 'stories';
$PAGE_TITLE = 'Stories';

$categories = ['family','education','therapy','rights','vocation','community','event'];

/* ---- Delete (POST) ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (verify_csrf()) {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            q('DELETE FROM stories WHERE id = ?', [$id]);
            flash('success', 'Story deleted.');
        }
    } else {
        flash('error', 'Invalid request. Please try again.');
    }
    redirect('admin/stories.php');
}

/* ---- Filters ---- */
$qstr     = trim($_GET['q'] ?? '');
$fcat     = $_GET['category'] ?? '';
$fpub     = $_GET['published'] ?? '';

$where = [];
$params = [];
if ($qstr !== '') {
    $where[] = '(title_en LIKE ? OR title_ar LIKE ?)';
    $params[] = '%' . $qstr . '%';
    $params[] = '%' . $qstr . '%';
}
if (in_array($fcat, $categories, true)) {
    $where[] = 'category = ?';
    $params[] = $fcat;
}
if ($fpub === '0' || $fpub === '1') {
    $where[] = 'published = ?';
    $params[] = (int)$fpub;
}
$sql = 'SELECT id, title_en, category, featured, published, created_at FROM stories';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY created_at DESC';
$stories = q($sql, $params)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div>
    <h1>Stories</h1>
    <p>Blog posts and success stories shown on the public site.</p>
  </div>
  <div class="admin-page-head__actions">
    <a class="admin-btn admin-btn--primary" href="<?= esc(BASE_URL) ?>/admin/story-edit.php">+ New Story</a>
  </div>
</div>

<form class="admin-filterbar" method="get" action="<?= esc(BASE_URL) ?>/admin/stories.php">
  <input type="search" name="q" placeholder="Search title…" value="<?= esc($qstr) ?>">
  <select name="category">
    <option value="">All categories</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= esc($c) ?>" <?= $fcat === $c ? 'selected' : '' ?>><?= esc(ucfirst($c)) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="published">
    <option value="">All states</option>
    <option value="1" <?= $fpub === '1' ? 'selected' : '' ?>>Published</option>
    <option value="0" <?= $fpub === '0' ? 'selected' : '' ?>>Draft</option>
  </select>
  <button type="submit" class="admin-btn admin-btn--ghost">Filter</button>
  <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/stories.php">Reset</a>
</form>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Title</th><th>Category</th><th>Featured</th><th>Published</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (!$stories): ?>
        <tr><td colspan="6" class="admin-table__empty">No stories found.</td></tr>
      <?php else: foreach ($stories as $s): ?>
        <tr>
          <td><strong><?= esc($s['title_en']) ?></strong></td>
          <td><span class="badge"><?= esc(ucfirst($s['category'])) ?></span></td>
          <td><span class="badge badge--<?= $s['featured'] ? 'yes' : 'no' ?>"><?= $s['featured'] ? 'Yes' : 'No' ?></span></td>
          <td><span class="badge badge--<?= $s['published'] ? 'confirmed' : 'no' ?>"><?= $s['published'] ? 'Published' : 'Draft' ?></span></td>
          <td class="muted"><?= esc(format_date($s['created_at'])) ?></td>
          <td>
            <div class="admin-table__actions">
              <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc(BASE_URL) ?>/admin/story-edit.php?id=<?= (int)$s['id'] ?>">Edit</a>
              <form method="post" action="<?= esc(BASE_URL) ?>/admin/stories.php" class="inline-form" data-confirm="Delete this story permanently?">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                <button type="submit" class="admin-btn admin-btn--danger admin-btn--sm">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
