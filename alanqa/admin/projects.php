<?php
/**
 * Admin — Projects: list + edit form on the same page (?id= edit, ?new= create).
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV = 'projects';
$statuses = ['ongoing','annual','seasonal','completed','flagship'];

$editing = isset($_GET['new']) || isset($_GET['id']);
$id = (int)($_GET['id'] ?? 0);
$is_edit = $id > 0;
$errors = [];

/* ---- Delete ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (verify_csrf()) {
        $did = (int)($_POST['id'] ?? 0);
        if ($did > 0) { q('DELETE FROM projects WHERE id = ?', [$did]); flash('success', 'Project deleted.'); }
    } else { flash('error', 'Invalid request.'); }
    redirect('admin/projects.php');
}

$project = [
    'slug' => '', 'title_en' => '', 'title_ar' => '', 'short_en' => '', 'short_ar' => '',
    'body_en' => '', 'body_ar' => '', 'status' => 'ongoing', 'featured' => 0, 'published' => 1,
];
if ($is_edit) {
    $row = q('SELECT * FROM projects WHERE id = ? LIMIT 1', [$id])->fetch();
    if (!$row) { flash('error', 'Project not found.'); redirect('admin/projects.php'); }
    $project = $row;
}

/* ---- Save ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $project['slug']      = trim($_POST['slug'] ?? '');
        $project['title_en']  = trim($_POST['title_en'] ?? '');
        $project['title_ar']  = trim($_POST['title_ar'] ?? '');
        $project['short_en']  = trim($_POST['short_en'] ?? '');
        $project['short_ar']  = trim($_POST['short_ar'] ?? '');
        $project['body_en']   = $_POST['body_en'] ?? '';
        $project['body_ar']   = $_POST['body_ar'] ?? '';
        $project['status']    = in_array($_POST['status'] ?? '', $statuses, true) ? $_POST['status'] : 'ongoing';
        $project['featured']  = isset($_POST['featured']) ? 1 : 0;
        $project['published'] = isset($_POST['published']) ? 1 : 0;

        if ($project['slug'] === '')     { $errors[] = 'Slug is required.'; }
        if ($project['title_en'] === '') { $errors[] = 'English title is required.'; }
        if ($project['title_ar'] === '') { $project['title_ar'] = $project['title_en']; }

        if (empty($errors)) {
            $cols = [
                'slug' => $project['slug'], 'title_en' => $project['title_en'], 'title_ar' => $project['title_ar'],
                'short_en' => $project['short_en'], 'short_ar' => $project['short_ar'],
                'body_en' => $project['body_en'], 'body_ar' => $project['body_ar'],
                'status' => $project['status'], 'featured' => $project['featured'], 'published' => $project['published'],
            ];
            try {
                if ($is_edit) {
                    $set = implode(', ', array_map(fn($k) => "`$k` = :$k", array_keys($cols)));
                    $cols['id'] = $id;
                    q("UPDATE projects SET $set WHERE id = :id", $cols);
                    flash('success', 'Project updated.');
                } else {
                    $names = implode(', ', array_map(fn($k) => "`$k`", array_keys($cols)));
                    $ph = implode(', ', array_map(fn($k) => ":$k", array_keys($cols)));
                    q("INSERT INTO projects ($names) VALUES ($ph)", $cols);
                    flash('success', 'Project created.');
                }
                redirect('admin/projects.php');
            } catch (PDOException $e) {
                $errors[] = (strpos($e->getMessage(), 'Duplicate') !== false)
                    ? 'That slug is already in use.' : 'Could not save the project.';
            }
        }
    }
}

$PAGE_TITLE = $editing ? ($is_edit ? 'Edit Project' : 'New Project') : 'Projects';
require __DIR__ . '/includes/header.php';
?>

<?php if ($editing): ?>

  <div class="admin-page-head">
    <div><h1><?= $is_edit ? 'Edit Project' : 'New Project' ?></h1></div>
    <div class="admin-page-head__actions">
      <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/projects.php">← Back to list</a>
    </div>
  </div>

  <?php if ($errors): ?><div class="admin-flash admin-flash--error"><?= esc(implode(' ', $errors)) ?></div><?php endif; ?>

  <div class="admin-card">
    <form class="admin-form" method="post" action="<?= esc(BASE_URL) ?>/admin/projects.php<?= $is_edit ? '?id=' . $id : '?new=1' ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="save">

      <div class="row2">
        <div class="admin-form__group">
          <label>Slug <span class="req">*</span></label>
          <input type="text" name="slug" value="<?= esc($project['slug']) ?>" required>
        </div>
        <div class="admin-form__group">
          <label>Status</label>
          <select name="status">
            <?php foreach ($statuses as $st): ?>
              <option value="<?= esc($st) ?>" <?= $project['status'] === $st ? 'selected' : '' ?>><?= esc(ucfirst($st)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="row2">
        <div class="admin-form__group">
          <label>Title (English) <span class="req">*</span></label>
          <input type="text" name="title_en" value="<?= esc($project['title_en']) ?>" required>
        </div>
        <div class="admin-form__group">
          <label>Title (Arabic)</label>
          <input type="text" name="title_ar" dir="rtl" value="<?= esc($project['title_ar']) ?>">
        </div>
      </div>

      <div class="row2">
        <div class="admin-form__group">
          <label>Short text (English)</label>
          <textarea name="short_en"><?= esc($project['short_en']) ?></textarea>
        </div>
        <div class="admin-form__group">
          <label>Short text (Arabic)</label>
          <textarea name="short_ar" dir="rtl"><?= esc($project['short_ar']) ?></textarea>
        </div>
      </div>

      <div class="admin-form__group">
        <label>Body (English)</label>
        <textarea class="lg" name="body_en"><?= esc($project['body_en']) ?></textarea>
        <div class="hint">HTML allowed.</div>
      </div>
      <div class="admin-form__group">
        <label>Body (Arabic)</label>
        <textarea class="lg" name="body_ar" dir="rtl"><?= esc($project['body_ar']) ?></textarea>
      </div>

      <div class="admin-form__check">
        <input type="checkbox" id="featured" name="featured" value="1" <?= $project['featured'] ? 'checked' : '' ?>>
        <label for="featured">Featured project</label>
      </div>
      <div class="admin-form__check">
        <input type="checkbox" id="published" name="published" value="1" <?= $project['published'] ? 'checked' : '' ?>>
        <label for="published">Published</label>
      </div>

      <div class="admin-form__actions">
        <button type="submit" class="admin-btn admin-btn--primary"><?= $is_edit ? 'Save changes' : 'Create project' ?></button>
        <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/projects.php">Cancel</a>
      </div>
    </form>
  </div>

<?php else: ?>

  <?php $projects = db()->query('SELECT id, title_en, slug, status, featured, published FROM projects ORDER BY id ASC')->fetchAll(); ?>

  <div class="admin-page-head">
    <div><h1>Projects</h1><p>Initiatives and campaigns shown on the public site.</p></div>
    <div class="admin-page-head__actions">
      <a class="admin-btn admin-btn--primary" href="<?= esc(BASE_URL) ?>/admin/projects.php?new=1">+ New Project</a>
    </div>
  </div>

  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>Featured</th><th>Published</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (!$projects): ?>
          <tr><td colspan="6" class="admin-table__empty">No projects yet.</td></tr>
        <?php else: foreach ($projects as $p): ?>
          <tr>
            <td><strong><?= esc($p['title_en']) ?></strong></td>
            <td class="muted"><?= esc($p['slug']) ?></td>
            <td><span class="badge badge--<?= esc($p['status']) ?>"><?= esc(ucfirst($p['status'])) ?></span></td>
            <td><span class="badge badge--<?= $p['featured'] ? 'yes' : 'no' ?>"><?= $p['featured'] ? 'Yes' : 'No' ?></span></td>
            <td><span class="badge badge--<?= $p['published'] ? 'confirmed' : 'no' ?>"><?= $p['published'] ? 'Published' : 'Draft' ?></span></td>
            <td>
              <div class="admin-table__actions">
                <a class="admin-btn admin-btn--ghost admin-btn--sm" href="<?= esc(BASE_URL) ?>/admin/projects.php?id=<?= (int)$p['id'] ?>">Edit</a>
                <form method="post" action="<?= esc(BASE_URL) ?>/admin/projects.php" class="inline-form" data-confirm="Delete this project?">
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
