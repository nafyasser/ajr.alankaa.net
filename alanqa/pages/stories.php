<?php
/**
 * Al-Anqa Foundation — Stories index (blog) with category filtering.
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = 'stories';
$PAGE_TITLE = is_rtl() ? 'قصص وأفكار' : 'Stories & ideas';
$PAGE_DESC  = is_rtl()
    ? 'قصص حقيقية من قلب عمل مؤسسة العنقاء: أطفال وأسر ومعلّمون ومعالجون.'
    : 'True stories from the heart of Al-Anqa: the children, families, teachers and therapists.';

$cats = ['family', 'education', 'therapy', 'rights', 'vocation', 'community'];

$active = isset($_GET['category']) ? trim((string)$_GET['category']) : '';
if ($active !== '' && !in_array($active, $cats, true)) {
    $active = '';
}

$featured = null;
$stories  = [];
try {
    if ($active === '') {
        $featured = q("SELECT * FROM stories WHERE featured = 1 AND published = 1 LIMIT 1")->fetch() ?: null;
        if ($featured) {
            $stories = q(
                "SELECT * FROM stories WHERE published = 1 AND id <> ? ORDER BY created_at DESC",
                [$featured['id']]
            )->fetchAll();
        } else {
            $stories = q("SELECT * FROM stories WHERE published = 1 ORDER BY created_at DESC")->fetchAll();
        }
    } else {
        $stories = q(
            "SELECT * FROM stories WHERE category = ? AND published = 1 ORDER BY created_at DESC",
            [$active]
        )->fetchAll();
    }
} catch (Throwable $e) {
    $featured = null;
    $stories  = [];
}

require __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb">
            <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
            <span class="breadcrumb__sep">/</span>
            <a href="<?= url('pages/stories.php') ?>"><?= esc(t('nav_stories')) ?></a>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'من قلب العمل' : 'From the heart of the work' ?></span>
        <h1 class="page-banner__title"><?= is_rtl() ? 'قصصٌ <em>تستحقّ أن تُروى.</em>' : 'Stories <em>worth telling.</em>' ?></h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'خلف كل خدمةٍ نقدّمها وجوهٌ وأسماء. هنا نشارك قصص الأطفال وأسرهم، ونتعلّم منها كيف نبني دمجًا أعمق وأكثر إنصافًا.'
                : 'Behind every service there are faces and names. Here we share the stories of children and families — and what they teach us about building deeper, fairer inclusion.' ?>
        </p>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="filters">
            <a href="<?= url('pages/stories.php') ?>" class="filter-btn<?= $active === '' ? ' is-active' : '' ?>"><?= esc(t('cat_all')) ?></a>
            <?php foreach ($cats as $c): ?>
                <a href="<?= url('pages/stories.php') ?>?category=<?= urlencode($c) ?>" class="filter-btn<?= $active === $c ? ' is-active' : '' ?>"><?= esc(category_label($c)) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if ($active === '' && $featured): ?>
            <a class="featured-story fade-up" href="<?= url('pages/story.php') ?>?slug=<?= urlencode($featured['slug']) ?>">
                <div class="featured-story__image" style="background: <?= esc(gradient_for($featured['slug'])) ?>;">
                    <span class="blog-card__badge"><?= esc(category_label($featured['category'])) ?></span>
                </div>
                <div class="featured-story__body">
                    <div class="featured-story__meta"><?= (int)$featured['read_minutes'] ?> <?= esc(t('read_minutes')) ?> · <?= esc(format_date($featured['created_at'])) ?></div>
                    <h2 class="featured-story__title"><?= esc(ml($featured, 'title')) ?></h2>
                    <p class="featured-story__excerpt"><?= esc(ml($featured, 'excerpt')) ?></p>
                    <span class="blog-card__more"><?= esc(t('btn_continue_reading')) ?> <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                </div>
            </a>
        <?php endif; ?>

        <?php if ($stories): ?>
            <div class="blog-grid fade-up" style="margin-top:40px;">
                <?php foreach ($stories as $s): ?>
                    <a class="blog-card" href="<?= url('pages/story.php') ?>?slug=<?= urlencode($s['slug']) ?>">
                        <div class="blog-card__image" style="background: <?= esc(gradient_for($s['slug'])) ?>;">
                            <span class="blog-card__badge"><?= esc(category_label($s['category'])) ?></span>
                        </div>
                        <div class="blog-card__body">
                            <div class="blog-card__meta"><?= (int)$s['read_minutes'] ?> <?= esc(t('read_minutes')) ?> · <?= esc(format_date($s['created_at'])) ?></div>
                            <h3 class="blog-card__title"><?= esc(ml($s, 'title')) ?></h3>
                            <p class="blog-card__excerpt"><?= esc(ml($s, 'excerpt')) ?></p>
                            <span class="blog-card__more"><?= esc(t('btn_continue_reading')) ?> <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="section__head section__head--center fade-up" style="margin-top:40px;">
                <h2 class="section__title"><?= is_rtl() ? 'لا توجد قصص في هذا القسم بعد.' : 'No stories in this category yet.' ?></h2>
                <p class="section__desc">
                    <?= is_rtl()
                        ? 'نكتب قصصًا جديدة باستمرار. عُد قريبًا، أو تصفّح بقية الأقسام.'
                        : 'We are always writing new ones. Check back soon, or browse the other categories.' ?>
                </p>
                <div class="section__cta"><a href="<?= url('pages/stories.php') ?>" class="btn btn--ghost"><?= esc(t('cat_all')) ?> <span class="btn__arrow">&rarr;</span></a></div>
            </div>
        <?php endif; ?>
    </div>
</section>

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
