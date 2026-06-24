<?php
/**
 * Al-Anqa Foundation — Gallery page
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = 'gallery';
$PAGE_TITLE = is_rtl() ? 'معرض الصور' : 'Gallery';
$PAGE_DESC  = is_rtl()
    ? 'لمحاتٌ من روح العمل في مؤسسة العنقاء: الجلسات والتعليم والفعّاليّات والأسر.'
    : 'Glimpses of the spirit of work at Al-Anqa Foundation: sessions, education, events and families.';

require __DIR__ . '/../includes/header.php';

// 12 gallery items. seed varies the gradient; "tall" varies the layout.
$items = is_rtl() ? [
    ['جلسات العلاج', 'therapy-sessions', false],
    ['التعليم الدامج', 'inclusive-education', true],
    ['الفعّاليّات المجتمعيّة', 'community-events', false],
    ['ورش التأهيل المهني', 'vocational-workshops', false],
    ['دعم الأسرة', 'family-support-gal', true],
    ['التقييم', 'assessment-gal', false],
    ['علاج النطق', 'speech-therapy-gal', false],
    ['العلاج الوظيفي', 'occupational-gal', true],
    ['العلاج الطبيعي', 'physical-gal', false],
    ['النادي الصيفي', 'summer-club', false],
    ['يوم التوعية', 'awareness-day', true],
    ['حفل التخرّج', 'graduation', false],
] : [
    ['Therapy sessions', 'therapy-sessions', false],
    ['Inclusive education', 'inclusive-education', true],
    ['Community events', 'community-events', false],
    ['Vocational workshops', 'vocational-workshops', false],
    ['Family support', 'family-support-gal', true],
    ['Assessment', 'assessment-gal', false],
    ['Speech therapy', 'speech-therapy-gal', false],
    ['Occupational therapy', 'occupational-gal', true],
    ['Physical therapy', 'physical-gal', false],
    ['Summer club', 'summer-club', false],
    ['Awareness day', 'awareness-day', true],
    ['Graduation', 'graduation', false],
];
?>

<!-- ============================ PAGE BANNER ============================ -->
<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>"><?= is_rtl() ? 'الرئيسية' : 'Home' ?></a>
            <span class="breadcrumb__sep">/</span>
            <span><?= is_rtl() ? 'معرض الصور' : 'Gallery' ?></span>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'لمحاتٌ من الميدان' : 'Glimpses from the field' ?></span>
        <h1 class="page-banner__title"><?= is_rtl() ? 'روح العمل، <em>كما نعيشها كلّ يوم.</em>' : 'The spirit of the work, <em>as we live it every day.</em>' ?></h1>
        <p class="page-banner__desc"><?= is_rtl()
            ? 'لكلّ لمحةٍ هنا قصّةُ طفلٍ تقدّم، أو أسرةٍ وجدت سندًا، أو لحظةٍ صغيرةٍ بدت كبيرةً لمن عاشها.'
            : 'Behind every glimpse here is the story of a child who progressed, a family that found support, or a small moment that felt enormous to those who lived it.' ?></p>
    </div>
</section>

<!-- ============================ INTRO + GALLERY ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="section__head section__head--center fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'معرض الصور' : 'Gallery' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'مساحاتٌ تُبنى فيها الثقة، خطوةً خطوة.' : 'Spaces where trust is built, step by step.' ?></h2>
            <p class="section__desc"><?= is_rtl()
                ? 'هذه اللمحات تمثّل روح عملنا أكثر ممّا تمثّل لحظاتٍ بعينها: الدفء، والصبر، والفرح الصغير حين ينجح طفلٌ في ما كان يبدو مستحيلًا. نحرص على خصوصيّة أطفالنا وأسرهم في كلّ ما نشارك.'
                : 'These glimpses represent the spirit of our work more than any single moment: the warmth, the patience, and the small joy when a child succeeds at what once seemed impossible. We protect the privacy of our children and families in everything we share.' ?></p>
        </div>

        <div class="gallery-grid fade-up">
            <?php foreach ($items as $it): ?>
                <div class="gallery-item<?= $it[2] ? ' gallery-item--tall' : '' ?>" style="background: <?= esc(gradient_for($it[1])) ?>;">
                    <span class="gallery-item__label"><?= $it[0] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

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
