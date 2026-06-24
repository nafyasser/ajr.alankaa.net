<?php
/**
 * Admin — create / edit a story (with optional image upload).
 */
require_once __DIR__ . '/../includes/db.php';
require_admin();

$ADMIN_NAV  = 'stories';
$categories = ['family','education','therapy','rights','vocation','community','event'];

$id = (int)($_GET['id'] ?? 0);
$is_edit = $id > 0;

/* ---- Load existing ---- */
$story = [
    'slug' => '', 'title_en' => '', 'title_ar' => '', 'excerpt_en' => '', 'excerpt_ar' => '',
    'body_en' => '', 'body_ar' => '', 'category' => 'community', 'image' => '',
    'featured' => 0, 'published' => 1, 'read_minutes' => 4,
];
if ($is_edit) {
    $row = q('SELECT * FROM stories WHERE id = ? LIMIT 1', [$id])->fetch();
    if (!$row) {
        flash('error', 'Story not found.');
        redirect('admin/stories.php');
    }
    $story = $row;
}

$errors = [];

/* ---- Save ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $story['slug']         = trim($_POST['slug'] ?? '');
        $story['title_en']     = trim($_POST['title_en'] ?? '');
        $story['title_ar']     = trim($_POST['title_ar'] ?? '');
        $story['excerpt_en']   = trim($_POST['excerpt_en'] ?? '');
        $story['excerpt_ar']   = trim($_POST['excerpt_ar'] ?? '');
        $story['body_en']      = $_POST['body_en'] ?? '';
        $story['body_ar']      = $_POST['body_ar'] ?? '';
        $story['category']     = in_array($_POST['category'] ?? '', $categories, true) ? $_POST['category'] : 'community';
        $story['image']        = trim($_POST['image'] ?? '');
        $story['featured']     = isset($_POST['featured']) ? 1 : 0;
        $story['published']    = isset($_POST['published']) ? 1 : 0;
        $story['read_minutes'] = max(1, (int)($_POST['read_minutes'] ?? 4));

        if ($story['slug'] === '')     { $errors[] = 'Slug is required.'; }
        if ($story['title_en'] === '') { $errors[] = 'English title is required.'; }
        if ($story['title_ar'] === '') { $story['title_ar'] = $story['title_en']; }

        /* ---- Optional file upload ---- */
        if (empty($errors) && isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $f = $_FILES['image_file'];
            if ($f['size'] > UPLOAD_MAX_BYTES) {
                $errors[] = 'Image exceeds the 5 MB limit.';
            } else {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $f['tmp_name']);
                finfo_close($finfo);
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (!isset($allowed[$mime])) {
                    $errors[] = 'Image must be a JPG, PNG or WEBP file.';
                } else {
                    $ext = $allowed[$mime];
                    $fname = 'story_' . bin2hex(random_bytes(8)) . '.' . $ext;
                    if (!is_dir(UPLOAD_DIR)) { @mkdir(UPLOAD_DIR, 0775, true); }
                    if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $fname)) {
                        $story['image'] = $fname;
                    } else {
                        $errors[] = 'Failed to save the uploaded image.';
                    }
                }
            }
        }

        if (empty($errors)) {
            $cols = [
                'slug' => $story['slug'], 'title_en' => $story['title_en'], 'title_ar' => $story['title_ar'],
                'excerpt_en' => $story['excerpt_en'], 'excerpt_ar' => $story['excerpt_ar'],
                'body_en' => $story['body_en'], 'body_ar' => $story['body_ar'],
                'category' => $story['category'], 'image' => ($story['image'] !== '' ? $story['image'] : null),
                'featured' => $story['featured'], 'published' => $story['published'],
                'read_minutes' => $story['read_minutes'],
            ];
            try {
                if ($is_edit) {
                    $set = implode(', ', array_map(fn($k) => "`$k` = :$k", array_keys($cols)));
                    $cols['id'] = $id;
                    q("UPDATE stories SET $set WHERE id = :id", $cols);
                    flash('success', 'Story updated.');
                } else {
                    $names = implode(', ', array_map(fn($k) => "`$k`", array_keys($cols)));
                    $ph = implode(', ', array_map(fn($k) => ":$k", array_keys($cols)));
                    q("INSERT INTO stories ($names) VALUES ($ph)", $cols);
                    flash('success', 'Story created.');
                }
                redirect('admin/stories.php');
            } catch (PDOException $e) {
                $errors[] = (strpos($e->getMessage(), 'Duplicate') !== false)
                    ? 'That slug is already in use. Choose another.'
                    : 'Could not save the story.';
            }
        }
    }
}

$PAGE_TITLE = $is_edit ? 'Edit Story' : 'New Story';
require __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
  <div>
    <h1><?= $is_edit ? 'Edit Story' : 'New Story' ?></h1>
    <p>All content fields support English and Arabic.</p>
  </div>
  <div class="admin-page-head__actions">
    <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/stories.php">← Back to list</a>
  </div>
</div>

<?php if ($errors): ?>
  <div class="admin-flash admin-flash--error"><?= esc(implode(' ', $errors)) ?></div>
<?php endif; ?>

<div class="admin-card">
  <form class="admin-form" method="post" enctype="multipart/form-data"
        action="<?= esc(BASE_URL) ?>/admin/story-edit.php<?= $is_edit ? '?id=' . $id : '' ?>">
    <?= csrf_field() ?>

    <div class="row2">
      <div class="admin-form__group">
        <label>Slug <span class="req">*</span></label>
        <input type="text" name="slug" value="<?= esc($story['slug']) ?>" required>
        <div class="hint">URL-friendly identifier, e.g. <code>amal-finds-her-voice</code>.</div>
      </div>
      <div class="admin-form__group">
        <label>Category</label>
        <select name="category">
          <?php foreach ($categories as $c): ?>
            <option value="<?= esc($c) ?>" <?= $story['category'] === $c ? 'selected' : '' ?>><?= esc(ucfirst($c)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="row2">
      <div class="admin-form__group">
        <label>Title (English) <span class="req">*</span></label>
        <input type="text" name="title_en" value="<?= esc($story['title_en']) ?>" required>
      </div>
      <div class="admin-form__group">
        <label>Title (Arabic)</label>
        <input type="text" name="title_ar" dir="rtl" value="<?= esc($story['title_ar']) ?>">
      </div>
    </div>

    <div class="row2">
      <div class="admin-form__group">
        <label>Excerpt (English)</label>
        <textarea name="excerpt_en"><?= esc($story['excerpt_en']) ?></textarea>
      </div>
      <div class="admin-form__group">
        <label>Excerpt (Arabic)</label>
        <textarea name="excerpt_ar" dir="rtl"><?= esc($story['excerpt_ar']) ?></textarea>
      </div>
    </div>

    <div class="admin-form__group">
      <label>Body (English)</label>
      <textarea class="lg" name="body_en"><?= esc($story['body_en']) ?></textarea>
      <div class="hint">HTML allowed (this is trusted admin content rendered as-is).</div>
    </div>
    <div class="admin-form__group">
      <label>Body (Arabic)</label>
      <textarea class="lg" name="body_ar" dir="rtl"><?= esc($story['body_ar']) ?></textarea>
    </div>

    <div class="row2">
      <div class="admin-form__group">
        <label>Image filename</label>
        <input type="text" name="image" value="<?= esc($story['image']) ?>">
        <div class="hint">Stored under <code>assets/uploads/</code>. Or upload below.</div>
      </div>
      <div class="admin-form__group">
        <label>Upload image</label>
        <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp">
        <div class="hint">JPG, PNG or WEBP, max 5 MB. Replaces the filename above.</div>
      </div>
    </div>

    <div class="admin-form__group" style="max-width:240px">
      <label>Read minutes</label>
      <input type="number" name="read_minutes" min="1" value="<?= esc($story['read_minutes']) ?>">
    </div>

    <div class="admin-form__check">
      <input type="checkbox" id="featured" name="featured" value="1" <?= $story['featured'] ? 'checked' : '' ?>>
      <label for="featured">Featured story</label>
    </div>
    <div class="admin-form__check">
      <input type="checkbox" id="published" name="published" value="1" <?= $story['published'] ? 'checked' : '' ?>>
      <label for="published">Published</label>
    </div>

    <div class="admin-form__actions">
      <button type="submit" class="admin-btn admin-btn--primary"><?= $is_edit ? 'Save changes' : 'Create story' ?></button>
      <a class="admin-btn admin-btn--ghost" href="<?= esc(BASE_URL) ?>/admin/stories.php">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
