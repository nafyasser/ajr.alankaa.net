<?php
/**
 * Al-Anqa Foundation — Programs page
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = 'programs';
$PAGE_TITLE = is_rtl() ? 'برامجنا' : 'Our Programs';
$PAGE_DESC  = is_rtl()
    ? 'برامج مؤسسة العنقاء للأطفال ذوي الإعاقة: العلاج والتعليم والدعم الأسري في مسارٍ واحدٍ متكامل.'
    : 'Al-Anqa Foundation programs for children with disabilities: therapy, education and family support in one integrated pathway.';

try {
    $programs = q("SELECT * FROM programs WHERE published = 1 ORDER BY order_num ASC")->fetchAll();
} catch (Throwable $e) { $programs = []; }

// Sub-area chips per program slug (localized). Fallback handled below.
$chipMap = is_rtl() ? [
    'early-detection'      => ['الفحص النمائي', 'الكشف المبكر', 'إرشاد الأهل', 'الإحالة السريعة'],
    'physical-therapy'     => ['التقييم الحركي', 'تمارين فرديّة', 'الأجهزة المساعدة', 'متابعة منزليّة'],
    'occupational-therapy' => ['المهارات اليوميّة', 'التكامل الحسّي', 'المهارات الدقيقة', 'الاستقلاليّة'],
    'speech-therapy'       => ['تنمية اللغة', 'مخارج الحروف', 'التواصل البديل', 'مهارات البلع'],
    'behavioral-support'   => ['تعديل السلوك', 'تنظيم الانفعالات', 'المهارات الاجتماعيّة', 'دعم الأسرة'],
    'educational-inclusion'=> ['الدعم الصفّي', 'الخطط الفرديّة', 'تأهيل المعلّمين', 'الجاهزيّة المدرسيّة'],
    'family-support'       => ['الإرشاد النفسي', 'مجموعات الدعم', 'تدريب الأهل', 'الدعم الاجتماعي'],
] : [
    'early-detection'      => ['Developmental screening', 'Early identification', 'Parent guidance', 'Rapid referral'],
    'physical-therapy'     => ['Motor assessment', 'Individual exercises', 'Assistive devices', 'Home follow-up'],
    'occupational-therapy' => ['Daily living skills', 'Sensory integration', 'Fine motor skills', 'Independence'],
    'speech-therapy'       => ['Language building', 'Articulation', 'Alternative communication', 'Swallowing skills'],
    'behavioral-support'   => ['Behaviour shaping', 'Emotional regulation', 'Social skills', 'Family support'],
    'educational-inclusion'=> ['Classroom support', 'Individual plans', 'Teacher training', 'School readiness'],
    'family-support'       => ['Counselling', 'Support groups', 'Parent training', 'Social support'],
];
$defaultChips = is_rtl()
    ? ['تقييمٌ شامل', 'خطّةٌ فرديّة', 'فريقٌ متخصّص', 'شراكةٌ مع الأسرة']
    : ['Full assessment', 'Individual plan', 'Specialist team', 'Family partnership'];

require __DIR__ . '/../includes/header.php';
?>

<!-- ============================ PAGE BANNER ============================ -->
<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>"><?= is_rtl() ? 'الرئيسية' : 'Home' ?></a>
            <span class="breadcrumb__sep">/</span>
            <span><?= is_rtl() ? 'برامجنا' : 'Programs' ?></span>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'مسارٌ واحدٌ حول كلّ طفل' : 'One pathway around each child' ?></span>
        <h1 class="page-banner__title">
            <?= is_rtl() ? 'برامجٌ تلتقي بالطفل <em>عند نقطته تمامًا.</em>' : 'Programs that meet a child <em>exactly where they are.</em>' ?>
        </h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'لا نقدّم خدماتٍ منفصلة، بل مسارًا واحدًا متّصلًا: من التقييم الأوّل إلى الفصل الدامج، تتكامل برامجنا لتُحيط بالطفل وأسرته في كلّ مرحلة.'
                : 'We don&rsquo;t offer separate services but one continuous pathway: from the first assessment to an inclusive classroom, our programs connect to surround each child and family at every stage.' ?>
        </p>
    </div>
</section>

<!-- ============================ INTRO ============================ -->
<section class="section section--cream section--tight">
    <div class="container">
        <div class="section__head section__head--center fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'نظرةٌ عامّة' : 'Overview' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'كلّ برنامجٍ خيطٌ في النسيج ذاته.' : 'Every program is a thread in the same fabric.' ?></h2>
            <p class="section__desc"><?= is_rtl()
                ? 'يبدأ الطريق بتقييمٍ يفهم الطفل كاملًا، ثمّ تُبنى خطّةٌ فرديّةٌ تجمع ما يحتاجه من علاجٍ وتعليمٍ ودعم. تصفّح برامجنا أدناه، أو اقفز إلى ما يهمّك مباشرة.'
                : 'The road begins with an assessment that understands the whole child, then an individual plan is built combining the therapy, education and support they need. Browse our programs below, or jump straight to what matters to you.' ?></p>
        </div>

        <?php if ($programs): ?>
        <div class="programs__grid fade-up">
            <?php foreach ($programs as $i => $p): ?>
                <a class="program-card" href="#<?= esc($p['slug']) ?>">
                    <span class="program-card__num"><?= sprintf('%02d', $i + 1) ?></span>
                    <h3 class="program-card__title"><?= esc(ml($p, 'title')) ?></h3>
                    <p class="program-card__desc"><?= esc(ml($p, 'short')) ?></p>
                    <span class="program-card__arrow"><?= is_rtl() ? 'اقرأ المزيد' : 'Read more' ?> <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="section__desc fade-up" style="text-align:center;"><?= is_rtl() ? 'يجري تجهيز تفاصيل البرامج، وستتوفّر قريبًا. تواصل معنا لمعرفة الخدمات المتاحة الآن.' : 'Program details are being prepared and will be available shortly. Contact us to learn about the services available right now.' ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- ============================ FULL PROGRAM SPLITS ============================ -->
<?php foreach ($programs as $i => $p):
    $reverse = ($i % 2 === 1);
    $chips   = $chipMap[$p['slug']] ?? $defaultChips;
?>
<section class="section <?= $i % 2 === 0 ? 'section--cream-2' : 'section--cream' ?>" id="<?= esc($p['slug']) ?>">
    <div class="container">
        <div class="split<?= $reverse ? ' split--reverse' : '' ?>">
            <div class="split__visual fade-up" style="background: <?= esc(gradient_for($p['slug'])) ?>;">
                <div class="split__visual-label">
                    <div class="split__visual-eyebrow"><?= is_rtl() ? 'برنامج' : 'Program' ?> <?= sprintf('%02d', $i + 1) ?></div>
                    <div class="split__visual-title"><?= esc(ml($p, 'title')) ?></div>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:18px;">
                        <?php foreach ($chips as $chip): ?>
                            <span style="display:inline-block;padding:6px 14px;border-radius:100px;background:rgba(255,255,255,0.16);color:#fff;font-size:0.78rem;font-weight:600;backdrop-filter:blur(4px);"><?= esc($chip) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="split__body fade-up">
                <span class="eyebrow"><?= is_rtl() ? 'برنامج ' : 'Program ' ?><?= sprintf('%02d', $i + 1) ?></span>
                <h2 class="section__title"><?= esc(ml($p, 'title')) ?></h2>
                <?= ml($p, 'body') ?>
                <div class="section__cta"><a href="<?= url('pages/book.php') ?>" class="btn btn--ghost"><?= is_rtl() ? 'احجز زيارةً لهذا البرنامج' : 'Book a visit for this program' ?> <span class="btn__arrow">&rarr;</span></a></div>
            </div>
        </div>
    </div>
</section>
<?php endforeach; ?>

<!-- ============================ HOW IT WORKS (DARK) ============================ -->
<section class="section section--dark">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'كيف نعمل' : 'How it works' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'من أوّل اتّصالٍ إلى شراكةٍ تدوم.' : 'From first contact to a lasting partnership.' ?></h2>
        </div>
        <div class="process process--light fade-up">
            <?php
            $steps = is_rtl() ? [
                ['محادثةٌ أولى', 'تبدأ القصّة بحديثٍ هادئ نستمع فيه إلى الأسرة، نفهم قلقها وأملها، ونجيب عن أسئلتها دون استعجال.'],
                ['التقييم', 'يلتقي الطفل بفريقٍ من المختصّين يقيّمون قدراته واحتياجاته بأدواتٍ موثوقة، فنرسم صورةً كاملةً لا تشخيصًا وحسب.'],
                ['الخطّة', 'نضع خطّةً فرديّةً واضحةً بأهدافٍ قابلةٍ للقياس، نتّفق عليها مع الأسرة ونحدّد فيها أدوار الجميع.'],
                ['الشراكة', 'ننفّذ الخطّة معًا، نتابع التقدّم، ونعدّلها كلّما لزم — لأنّ نموّ الطفل رحلةٌ نمشيها يدًا بيد.'],
            ] : [
                ['Initial conversation', 'The story begins with a calm conversation where we listen to the family, understand their worries and hopes, and answer their questions without rushing.'],
                ['Assessment', 'The child meets a team of specialists who evaluate their abilities and needs with trusted tools, drawing a full picture rather than just a diagnosis.'],
                ['Plan', 'We build a clear individual plan with measurable goals, agreed with the family, defining everyone&rsquo;s role.'],
                ['Partnership', 'We carry out the plan together, track progress, and adjust whenever needed — because a child&rsquo;s growth is a journey we walk hand in hand.'],
            ];
            foreach ($steps as $i => $st): ?>
                <div class="process-step">
                    <div class="process-step__num"><?= sprintf('%02d', $i + 1) ?></div>
                    <h3 class="process-step__title"><?= $st[0] ?></h3>
                    <p class="process-step__desc"><?= $st[1] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="section__cta fade-up" style="text-align:center;margin-top:40px;">
            <a href="<?= url('pages/book.php') ?>" class="btn btn--flame btn--lg"><?= is_rtl() ? 'احجز زيارةً تقييميّة' : 'Book an assessment visit' ?> <span class="btn__arrow">&rarr;</span></a>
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
