<?php
/**
 * Admin — Programs: list + edit form on the same page (?id= edit, ?new= create).
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'programs';

$editing = isset($_GET['new']) || isset($_GET['id']);
$id = (int)($_GET['id'] ?? 0);
$is_edit = $id > 0;
$errors = [];

/* ---- Delete ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (verify_csrf()) {
        $did = (int)($_POST['id'] ?? 0);
        if ($did > 0) { q('DELETE FROM programs WHERE id = ?', [$did]); flash('success', 'Program deleted.'); }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/programs.php');
}

$program = [
    'slug' => '', 'title_en' => '', 'title_ar' => '', 'short_en' => '', 'short_ar' => '',
    'body_en' => '', 'body_ar' => '', 'order_num' => 0, 'published' => 1,
];
if ($is_edit) {
    $row = q('SELECT * FROM programs WHERE id = ? LIMIT 1', [$id])->fetch();
    if (!$row) { flash('error', 'Program not found.'); redirect('admin/programs.php'); }
    $program = $row;
}

/* ---- Save ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $program['slug']      = trim($_POST['slug'] ?? '');
        $program['title_en']  = trim($_POST['title_en'] ?? '');
        $program['title_ar']  = trim($_POST['title_ar'] ?? '');
        $program['short_en']  = trim($_POST['short_en'] ?? '');
        $program['short_ar']  = trim($_POST['short_ar'] ?? '');
        $program['body_en']   = $_POST['body_en'] ?? '';
        $program['body_ar']   = $_POST['body_ar'] ?? '';
        $program['order_num'] = (int)($_POST['order_num'] ?? 0);
        $program['published'] = isset($_POST['published']) ? 1 : 0;

        if ($program['slug'] === '')     { $errors[] = 'Slug is required.'; }
        if ($program['title_en'] === '') { $errors[] = 'English title is required.'; }
        if ($program['title_ar'] === '') { $program['title_ar'] = $program['title_en']; }

        if (empty($errors)) {
            $cols = [
                'slug' => $program['slug'], 'title_en' => $program['title_en'], 'title_ar' => $program['title_ar'],
                'short_en' => $program['short_en'], 'short_ar' => $program['short_ar'],
                'body_en' => $program['body_en'], 'body_ar' => $program['body_ar'],
                'order_num' => $program['order_num'], 'published' => $program['published'],
            ];
            try {
                if ($is_edit) {
                    $set = implode(', ', array_map(fn($k) => "`$k` = :$k", array_keys($cols)));
                    $cols['id'] = $id;
                    q("UPDATE programs SET $set WHERE id = :id", $cols);
                    flash('success', 'Program updated.');
                } else {
                    $names = implode(', ', array_map(fn($k) => "`$k`", array_keys($cols)));
                    $ph = implode(', ', array_map(fn($k) => ":$k", array_keys($cols)));
                    q("INSERT INTO programs ($names) VALUES ($ph)", $cols);
                    flash('success', 'Program created.');
                }
                redirect('admin/programs.php');
            } catch (PDOException $e) {
                $errors[] = (strpos($e->getMessage(), 'Duplicate') !== false)
                    ? 'That slug is already in use.' : 'Could not save the program.';
            }
        }
    }
}

$PAGE_TITLE = $editing ? ($is_edit ? 'Edit Program' : 'New Program') : 'Programs';
require __DIR__ . '/includes/header.php';
?>

<?php if ($editing): ?>

  <div class="admin-page-head">
    <div><h1><?= $is_edit ? 'Edit Program' : 'New Program' ?></h1></div>
    <div class="admin-page-head__actions">
      <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/programs.php">← Back to list</a>
    </div>
  </div>

  <?php if ($errors): ?><div class="admin-flash admin-flash--error"><?= esc(implode(' ', $errors)) ?></div><?php endif; ?>

  <div class="admin-card">
    <form class="admin-form" method="post" action="<?= esc(BASE_URL) ?>/admin/programs.php<?= $is_edit ? '?id=' . $id : '?new=1' ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">

      <div class="row2">
        <div class="admin-form__group">
          <label>Slug <span class="req">*</span></label>
          <input type="text" name="slug" value="<?= esc($program['slug']) ?>" required>
        </div>
        <div class="admin-form__group">
          <label>Order</label>
          <input type="number" name="order_num" value="<?= esc($program['order_num']) ?>">
        </div>
      </div>

      <div class="row2">
        <div class="admin-form__group">
          <label>Title (English) <span class="req">*</span></label>
          <input type="text" name="title_en" value="<?= esc($program['title_en']) ?>" required>
        </div>
        <div class="admin-form__group">
          <label>Title (Arabic)</label>
          <input type="text" name="title_ar" dir="rtl" value="<?= esc($program['title_ar']) ?>">
        </div>
      </div>

      <div class="row2">
        <div class="admin-form__group">
          <label>Short text (English)</label>
          <textarea name="short_en"><?= esc($program['short_en']) ?></textarea>
        </div>
        <div class="admin-form__group">
          <label>Short text (Arabic)</label>
          <textarea name="short_ar" dir="rtl"><?= esc($program['short_ar']) ?></textarea>
        </div>
      </div>

      <div class="admin-form__group">
        <label>Body (English)</label>
        <textarea class="lg" name="body_en"><?= esc($program['body_en']) ?></textarea>
        <div class="hint">HTML allowed.</div>
      </div>
      <div class="admin-form__group">
        <label>Body (Arabic)</label>
        <textarea class="lg" name="body_ar" dir="rtl"><?= esc($program['body_ar']) ?></textarea>
      </div>

      <div class="admin-form__check">
        <input type="checkbox" id="published" name="published" value="1" <?= $program['published'] ? 'checked' : '' ?>>
        <label for="published">Published</label>
      </div>

      <div class="admin-form__actions">
        <button type="submit" class="admin-btn admin-btn--primary"><?= $is_edit ? 'Save changes' : 'Create program' ?></button>
        <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/programs.php">Cancel</a>
      </div>
    </form>
  </div>

<?php else: ?>

  <?php $programs = db()->query('SELECT id, title_en, slug, order_num, published FROM programs ORDER BY order_num ASC, id ASC')->fetchAll(); ?>

  <div class="admin-page-head">
    <div><h1>Programs</h1><p>Core services offered by the foundation.</p></div>
    <div class="admin-page-head__actions">
      <a class="admin-btn admin-btn--primary" href="<?= esc(BASE_URL) ?>/admin/programs.php?new=1">+ New Program</a>
    </div>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Order</th><th>Title</th><th>Slug</th><th>Published</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (!$programs): ?>
          <tr><td colspan="5" class="admin-table__empty">No programs yet.</td></tr>
        <?php else: foreach ($programs as $p): ?>
          <tr>
            <td class="num"><?= (int)$p['order_num'] ?></td>
            <td><strong><?= esc($p['title_en']) ?></strong></td>
            <td class="muted"><?= esc($p['slug']) ?></td>
            <td><span class="badge badge--<?= $p['published'] ? 'confirmed' : 'no' ?>"><?= $p['published'] ? 'Published' : 'Draft' ?></span></td>
            <td>
              <div class="admin-table__actions">
                <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc(BASE_URL) ?>/admin/programs.php?id=<?= (int)$p['id'] ?>">Edit</a>
                <form method="post" action="<?= esc(BASE_URL) ?>/admin/programs.php" class="inline-form" data-confirm="Delete this program?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button type="submit" class="admin-btn admin-btn--danger admin-btn--sm">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
