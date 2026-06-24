<?php
/**
 * Al-Anqa Foundation — Single project detail page
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV = 'work';

$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';

$project = null;
if ($slug !== '') {
    try {
        $project = q("SELECT * FROM projects WHERE slug = ? AND published = 1 LIMIT 1", [$slug])->fetch();
    } catch (Throwable $e) { $project = null; }
}

$related = [];
if ($project) {
    try {
        $related = q(
            "SELECT * FROM projects WHERE published = 1 AND id <> ? ORDER BY (status='flagship') DESC, id ASC LIMIT 3",
            [$project['id']]
        )->fetchAll();
    } catch (Throwable $e) { $related = []; }
}

$PAGE_TITLE = $project ? ml($project, 'title') : (is_rtl() ? 'المشروع غير موجود' : 'Project not found');
$PAGE_DESC  = $project ? ml($project, 'short') : ($PAGE_TITLE);

require __DIR__ . '/../includes/header.php';
?>

<?php if (!$project): ?>
<!-- ============================ NOT FOUND ============================ -->
<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>"><?= is_rtl() ? 'الرئيسية' : 'Home' ?></a>
            <span class="breadcrumb__sep">/</span>
            <a href="<?= url('pages/work.php') ?>"><?= is_rtl() ? 'عملنا' : 'Our Work' ?></a>
            <span class="breadcrumb__sep">/</span>
            <span><?= is_rtl() ? 'غير موجود' : 'Not found' ?></span>
        </nav>
        <h1 class="page-banner__title"><?= is_rtl() ? 'لم نعثر على هذا <em>المشروع.</em>' : 'We couldn&rsquo;t find that <em>project.</em>' ?></h1>
        <p class="page-banner__desc"><?= is_rtl()
            ? 'ربّما تغيّر الرابط أو لم يعد المشروع منشورًا. عُد إلى صفحة عملنا لاستكشاف بقيّة مشاريعنا ومبادراتنا.'
            : 'The link may have changed or the project is no longer published. Head back to our work page to explore the rest of our projects and initiatives.' ?></p>
    </div>
</section>

<section class="section section--cream">
    <div class="container" style="text-align:center;">
        <a href="<?= url('pages/work.php') ?>" class="btn btn--primary btn--lg"><?= is_rtl() ? 'العودة إلى عملنا' : 'Back to our work' ?> <span class="btn__arrow">&rarr;</span></a>
    </div>
</section>

<?php else: ?>
<!-- ============================ PAGE BANNER ============================ -->
<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>"><?= is_rtl() ? 'الرئيسية' : 'Home' ?></a>
            <span class="breadcrumb__sep">/</span>
            <a href="<?= url('pages/work.php') ?>"><?= is_rtl() ? 'عملنا' : 'Our Work' ?></a>
            <span class="breadcrumb__sep">/</span>
            <span><?= esc(ml($project, 'title')) ?></span>
        </nav>
        <span class="page-banner__tag"><?= esc(t('status_' . $project['status'])) ?></span>
        <h1 class="page-banner__title"><?= esc(ml($project, 'title')) ?></h1>
        <p class="page-banner__desc"><?= esc(ml($project, 'short')) ?></p>
    </div>
</section>

<!-- ============================ ARTICLE BODY ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="article fade-up">
            <div class="article__body">
                <?= ml($project, 'body') ?>
            </div>
        </div>
    </div>
</section>

<!-- ============================ RELATED PROJECTS ============================ -->
<?php if ($related): ?>
<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'مشاريع ذات صلة' : 'Related projects' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'تابع استكشاف عملنا.' : 'Keep exploring our work.' ?></h2>
        </div>
        <div class="work-list fade-up">
            <?php foreach ($related as $i => $w): ?>
                <a class="work-item" href="<?= url('pages/project.php') ?>?slug=<?= urlencode($w['slug']) ?>">
                    <span class="work-item__index"><?= sprintf('%02d', $i + 1) ?></span>
                    <div>
                        <span class="work-item__status"><?= esc(t('status_' . $w['status'])) ?></span>
                        <h4 class="work-item__title"><?= esc(ml($w, 'title')) ?></h4>
                        <p class="work-item__desc"><?= esc(ml($w, 'short')) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>

<!-- ============================ CTA BANNER ============================ -->
<section class="cta-banner">
    <div class="container cta-banner__inner fade-up">
        <h2 class="cta-banner__title"><?= esc(t('cta_title_a')) ?> <em><?= esc(t('cta_title_b')) ?></em></h2>
        <p class="cta-banner__desc"><?= esc(t('cta_desc')) ?></p>
        <div class="cta-banner__actions">
            <a href="<?= url('pages/donate.php') ?>" class="btn btn--flame btn--lg"><?= esc(t('btn_donate')) ?> <span class="btn__arrow">&rarr;</span></a>
            <a href="<?= url('pages/volunteer.php') ?>" class="btn btn--ghost-light btn--lg"><?= esc(t('btn_volunteer')) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
