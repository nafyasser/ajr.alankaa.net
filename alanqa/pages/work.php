<?php
/**
 * Al-Anqa Foundation — Our Work page
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = 'work';
$PAGE_TITLE = is_rtl() ? 'عملنا' : 'Our Work';
$PAGE_DESC  = is_rtl()
    ? 'مشاريع مؤسسة العنقاء التي تحوّل القناعة إلى أثرٍ ملموس في حياة الأطفال ذوي الإعاقة وأسرهم.'
    : 'Al-Anqa Foundation projects that turn conviction into real impact in the lives of children with disabilities and their families.';

try {
    $flagship = q("SELECT * FROM projects WHERE status = 'flagship' AND published = 1 LIMIT 1")->fetch();
} catch (Throwable $e) { $flagship = null; }

try {
    $projects = q("SELECT * FROM projects WHERE status <> 'flagship' AND published = 1 ORDER BY id ASC")->fetchAll();
} catch (Throwable $e) { $projects = []; }

require __DIR__ . '/../includes/header.php';
?>

<!-- ============================ PAGE BANNER ============================ -->
<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>"><?= is_rtl() ? 'الرئيسية' : 'Home' ?></a>
            <span class="breadcrumb__sep">/</span>
            <span><?= is_rtl() ? 'عملنا' : 'Our Work' ?></span>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'من القناعة إلى الأثر' : 'From conviction to impact' ?></span>
        <h1 class="page-banner__title">
            <?= is_rtl() ? 'مشاريعٌ تترك أثرًا <em>يُرى ويُلمَس.</em>' : 'Projects that leave an impact <em>you can see and touch.</em>' ?>
        </h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'وراء كلّ مشروعٍ هنا طفلٌ كان يمكن أن يُترَك على الهامش، وأسرةٌ وجدت من يقف إلى جانبها. هذه هي الطرق التي نترجم بها قيمنا إلى واقع.'
                : 'Behind every project here is a child who might have been left at the margins, and a family that found someone to stand beside them. These are the ways we translate our values into reality.' ?>
        </p>
    </div>
</section>

<!-- ============================ FLAGSHIP FEATURE ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'مشروعنا الرئيسي' : 'Our flagship' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'حيث يبدأ كلّ فرق: الكشف المبكر.' : 'Where every difference begins: early detection.' ?></h2>
        </div>

        <?php if ($flagship): ?>
        <div class="work-feature fade-up">
            <div class="work-feature__content">
                <span class="work-feature__tag"><?= esc(t('status_flagship')) ?></span>
                <h3 class="work-feature__title"><?= esc(ml($flagship, 'title')) ?></h3>
                <p class="work-feature__desc"><?= esc(ml($flagship, 'short')) ?></p>
                <div><a href="<?= url('pages/project.php') ?>?slug=<?= urlencode($flagship['slug']) ?>" class="btn btn--flame"><?= is_rtl() ? 'اقرأ القصّة كاملة' : 'Read the full story' ?> <span class="btn__arrow">&rarr;</span></a></div>
            </div>
            <div class="work-feature__visual" style="background: <?= esc(gradient_for($flagship['slug'])) ?>;">
                <?= phoenix_svg('feat', 0.92) ?>
            </div>
        </div>
        <?php else: ?>
        <p class="section__desc fade-up"><?= is_rtl() ? 'تفاصيل مشروعنا الرئيسي قيد الإعداد وستتوفّر قريبًا.' : 'Details of our flagship project are being prepared and will be available shortly.' ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- ============================ FLAGSHIP THREE PILLARS ============================ -->
<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'ثلاث ركائز' : 'Three pillars' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'كيف يعمل الكشف المبكر على أرض الواقع.' : 'How early detection works on the ground.' ?></h2>
        </div>
        <div class="card-grid card-grid--3 fade-up">
            <?php
            $pillars3 = is_rtl() ? [
                ['<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/>', 'التوعية', 'نصل إلى الأسر والأطبّاء والمعلّمين بمعلوماتٍ بسيطةٍ عن علامات التأخّر النمائي، لأنّ الوعي هو أوّل خطّ دفاعٍ عن طفولة الطفل.'],
                ['<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>', 'الفحص الميسّر', 'نوفّر فحوصاتٍ نمائيّةً مجانيّةً وسهلة الوصول، تكشف الإشارات المبكّرة قبل أن تتحوّل إلى فجوةٍ يصعب تجاوزها.'],
                ['<path d="M5 12h14M13 6l6 6-6 6"/><path d="M3 4v4M3 16v4"/>', 'المسارات السريعة', 'حين نكتشف حاجة، لا ندع الأسرة تنتظر؛ نُحيلها مباشرةً إلى العلاج والدعم المناسبَين دون تأخير.'],
            ] : [
                ['<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/>', 'Awareness', 'We reach families, doctors and teachers with simple information about the signs of developmental delay — because awareness is the first line of defence for a child&rsquo;s childhood.'],
                ['<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>', 'Accessible screening', 'We provide free, easy-to-reach developmental screenings that catch early signals before they become a gap that is hard to close.'],
                ['<path d="M5 12h14M13 6l6 6-6 6"/><path d="M3 4v4M3 16v4"/>', 'Rapid pathways', 'When we find a need, we don&rsquo;t leave a family waiting; we refer them straight to the right therapy and support without delay.'],
            ];
            foreach ($pillars3 as $i => $pl): ?>
                <div class="info-card">
                    <div class="info-card__icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $pl[0] ?></svg>
                    </div>
                    <div class="info-card__num"><?= sprintf('%02d', $i + 1) ?></div>
                    <h3 class="info-card__title"><?= $pl[1] ?></h3>
                    <p class="info-card__desc"><?= $pl[2] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================ OTHER WORK LIST ============================ -->
<?php if ($projects): ?>
<section class="section section--cream">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'بقيّة مشاريعنا' : 'More of our work' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'مبادراتٌ تكبر مع احتياجات أطفالنا.' : 'Initiatives that grow with our children&rsquo;s needs.' ?></h2>
        </div>
        <div class="work-list fade-up">
            <?php foreach ($projects as $i => $w): ?>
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

<!-- ============================ METRICS (DARK) ============================ -->
<section class="section section--dark">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'بوصلتنا' : 'Our compass' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'لا نقيس عملنا بالأرقام وحدها، بل بهذه المبادئ.' : 'We measure our work not by numbers alone, but by these principles.' ?></h2>
        </div>
        <div class="metrics fade-up">
            <?php
            $metrics = is_rtl() ? [
                ['الطفل أوّلًا', 'كلّ قرارٍ نتّخذه يبدأ من سؤالٍ واحد: ما الأفضل لهذا الطفل؟'],
                ['محورها الأسرة', 'لا خطّةً تنجح دون أن تكون الأسرة شريكةً فيها من أوّل يوم.'],
                ['قائمة على الدليل', 'نختار ما أثبتت الممارسة والعلم فاعليّته، لا ما اعتدنا عليه.'],
                ['متجذّرة محليًّا', 'خدماتٌ مصمّمةٌ لمجتمعنا، بلغته وثقافته وواقعه.'],
            ] : [
                ['Children first', 'Every decision we make begins with one question: what is best for this child?'],
                ['Family-centred', 'No plan succeeds unless the family is a partner in it from day one.'],
                ['Evidence-led', 'We choose what practice and science prove effective, not what we are used to.'],
                ['Community-rooted', 'Services designed for our community — in its language, culture and reality.'],
            ];
            foreach ($metrics as $m): ?>
                <div class="metric">
                    <div class="metric__value"><?= $m[0] ?></div>
                    <div class="metric__label"><?= $m[1] ?></div>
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
