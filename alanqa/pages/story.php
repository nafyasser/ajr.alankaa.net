<?php
/**
 * Al-Anqa Foundation — Single story (article) view.
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV = 'stories';

$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9\-]/i', '', (string)$_GET['slug']) : '';

$story = null;
if ($slug !== '') {
    try {
        $story = q(
            "SELECT * FROM stories WHERE slug = ? AND published = 1",
            [$slug]
        )->fetch() ?: null;
    } catch (Throwable $e) {
        $story = null;
    }
}

if ($story) {
    $PAGE_TITLE = ml($story, 'title');
    $PAGE_DESC  = ml($story, 'excerpt');

    try {
        $related = q(
            "SELECT * FROM stories WHERE category = ? AND id <> ? AND published = 1 ORDER BY created_at DESC LIMIT 3",
            [$story['category'], $story['id']]
        )->fetchAll();
    } catch (Throwable $e) {
        $related = [];
    }
}

require __DIR__ . '/../includes/header.php';
?>

<?php if (!$story): ?>
    <section class="page-banner">
        <div class="container page-banner__inner">
            <nav class="breadcrumb">
                <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
                <span class="breadcrumb__sep">/</span>
                <a href="<?= url('pages/stories.php') ?>"><?= esc(t('nav_stories')) ?></a>
            </nav>
            <h1 class="page-banner__title"><?= is_rtl() ? 'لم نعثر على هذه القصة.' : 'We couldn&rsquo;t find that story.' ?></h1>
            <p class="page-banner__desc">
                <?= is_rtl()
                    ? 'ربما تغيّر الرابط أو لم تُنشَر القصة بعد. تصفّح بقية القصص — هناك الكثير لتقرأه.'
                    : 'The link may have changed, or the story may not be published yet. Browse our other stories — there is plenty to read.' ?>
            </p>
        </div>
    </section>
    <section class="section section--cream">
        <div class="container section__head section__head--center">
            <a href="<?= url('pages/stories.php') ?>" class="btn btn--primary btn--lg"><?= is_rtl() ? 'العودة إلى القصص' : 'Back to all stories' ?> <span class="btn__arrow">&rarr;</span></a>
        </div>
    </section>
<?php else: ?>
    <section class="page-banner">
        <div class="container page-banner__inner">
            <nav class="breadcrumb">
                <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
                <span class="breadcrumb__sep">/</span>
                <a href="<?= url('pages/stories.php') ?>"><?= esc(t('nav_stories')) ?></a>
                <span class="breadcrumb__sep">/</span>
                <a href="<?= url('pages/stories.php') ?>?category=<?= urlencode($story['category']) ?>"><?= esc(category_label($story['category'])) ?></a>
                <span class="breadcrumb__sep">/</span>
                <span><?= esc(ml($story, 'title')) ?></span>
            </nav>
            <span class="page-banner__tag"><?= esc(category_label($story['category'])) ?></span>
            <h1 class="page-banner__title"><?= esc(ml($story, 'title')) ?></h1>
            <p class="page-banner__desc">
                <?= (int)$story['read_minutes'] ?> <?= esc(t('read_minutes')) ?> · <?= esc(format_date($story['created_at'])) ?>
            </p>
        </div>
    </section>

    <section class="section section--cream">
        <div class="container">
            <article class="article fade-up">
                <?php $lead = ml($story, 'excerpt'); if ($lead !== ''): ?>
                    <p class="article__lead"><?= esc($lead) ?></p>
                <?php endif; ?>
                <div class="article__body">
                    <?= ml($story, 'body') ?>
                </div>
            </article>
        </div>
    </section>

    <?php if (!empty($related)): ?>
    <section class="section section--cream-2">
        <div class="container">
            <div class="section__head fade-up">
                <span class="eyebrow"><?= is_rtl() ? 'اقرأ أيضًا' : 'Read next' ?></span>
                <h2 class="section__title"><?= is_rtl() ? 'قصصٌ ذات صلة' : 'Related stories' ?></h2>
            </div>
            <div class="blog-grid fade-up">
                <?php foreach ($related as $r): ?>
                    <a class="blog-card" href="<?= url('pages/story.php') ?>?slug=<?= urlencode($r['slug']) ?>">
                        <div class="blog-card__image" style="background: <?= esc(gradient_for($r['slug'])) ?>;">
                            <span class="blog-card__badge"><?= esc(category_label($r['category'])) ?></span>
                        </div>
                        <div class="blog-card__body">
                            <div class="blog-card__meta"><?= (int)$r['read_minutes'] ?> <?= esc(t('read_minutes')) ?> · <?= esc(format_date($r['created_at'])) ?></div>
                            <h3 class="blog-card__title"><?= esc(ml($r, 'title')) ?></h3>
                            <p class="blog-card__excerpt"><?= esc(ml($r, 'excerpt')) ?></p>
                            <span class="blog-card__more"><?= esc(t('btn_continue_reading')) ?> <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="cta-banner">
        <div class="container cta-banner__inner fade-up">
            <h2 class="cta-banner__title"><?= esc(t('cta_title_a')) ?> <em><?= esc(t('cta_title_b')) ?></em></h2>
            <p class="cta-banner__desc"><?= esc(t('cta_desc')) ?></p>
            <div class="cta-banner__actions">
                <a href="<?= url('pages/donate.php') ?>" class="btn btn--flame btn--lg"><?= esc(t('btn_donate')) ?> <span class="btn__arrow">&rarr;</span></a>
                <a href="<?= url('pages/contact.php') ?>" class="btn btn--ghost-light btn--lg"><?= esc(t('nav_contact')) ?></a>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
