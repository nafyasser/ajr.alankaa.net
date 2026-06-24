<?php
/**
 * Al-Anqa Foundation — Homepage
 */
require_once __DIR__ . '/includes/db.php';

$PAGE_NAV  = 'home';
$PAGE_DESC = t('footer_about');

// Pull live content from the database (gracefully empty if not yet seeded).
try {
    $programs = q("SELECT * FROM programs WHERE published = 1 ORDER BY order_num ASC LIMIT 6")->fetchAll();
} catch (Throwable $e) { $programs = []; }

try {
    $flagship = q("SELECT * FROM projects WHERE published = 1 AND status = 'flagship' ORDER BY featured DESC, id ASC LIMIT 1")->fetch();
} catch (Throwable $e) { $flagship = null; }

try {
    $otherWork = q("SELECT * FROM projects WHERE published = 1 AND status <> 'flagship' ORDER BY id ASC LIMIT 6")->fetchAll();
} catch (Throwable $e) { $otherWork = []; }

try {
    $stories = q("SELECT * FROM stories WHERE published = 1 ORDER BY featured DESC, created_at DESC LIMIT 3")->fetchAll();
} catch (Throwable $e) { $stories = []; }

require __DIR__ . '/includes/header.php';
?>

<!-- ============================ HERO ============================ -->
<section class="hero">
    <div class="container hero__inner">
        <div class="hero__text fade-up">
            <span class="eyebrow"><?= esc(t('eyebrow_brand')) ?></span>
            <h1 class="hero__headline">
                <?= is_rtl() ? 'كلّ طفل' : 'Every child' ?>
                <em><?= is_rtl() ? 'يستحقّ التحليق.' : 'deserves to soar.' ?></em>
            </h1>
            <p class="hero__desc">
                <?= is_rtl()
                    ? 'مؤسسة سورية غير ربحية في دمشق، نعمل لكي يجد كل طفل — بمن فيهم الأطفال ذوو الإعاقة — العلاج والتعليم والرعاية الأسرية التي يستحقّها.'
                    : 'A Syrian non-profit in Damascus, working so that every child — including children with disabilities — finds the therapy, education and family care they deserve.' ?>
            </p>
            <div class="hero__cta">
                <a href="<?= url('pages/programs.php') ?>" class="btn btn--flame btn--lg"><?= esc(t('btn_discover_programs')) ?> <span class="btn__arrow">&rarr;</span></a>
                <a href="<?= url('pages/about.php') ?>" class="btn btn--ghost btn--lg"><?= esc(t('btn_read_story')) ?></a>
            </div>
        </div>
        <div class="hero__visual fade-up">
            <div class="hero__rings">
                <span class="hero__ring hero__ring--1"></span>
                <span class="hero__ring hero__ring--2"></span>
                <span class="hero__ring hero__ring--3"></span>
            </div>
            <div class="hero__glow"></div>
            <div class="hero__logo"><?= phoenix_svg('hero') ?></div>
        </div>
    </div>

    <div class="container">
        <div class="meta-row fade-up">
            <div class="meta-cell">
                <div class="meta-cell__label"><?= is_rtl() ? 'رسالتنا' : 'Mission' ?></div>
                <p class="meta-cell__text"><?= is_rtl() ? 'أن ينال كل طفل حقّه في التعلّم والنموّ والانتماء.' : 'That every child can learn, grow and belong.' ?></p>
            </div>
            <div class="meta-cell">
                <div class="meta-cell__label"><?= is_rtl() ? 'منهجنا' : 'Approach' ?></div>
                <p class="meta-cell__text"><?= is_rtl() ? 'علاجٌ قائمٌ على الأدلة، يتمحور حول الطفل والأسرة.' : 'Evidence-based, child- and family-centred care.' ?></p>
            </div>
            <div class="meta-cell">
                <div class="meta-cell__label"><?= is_rtl() ? 'حضورنا' : 'Reach' ?></div>
                <p class="meta-cell__text"><?= is_rtl() ? 'من قلب دمشق، إلى جانب حديقة العفيف في المهاجرين.' : 'From the heart of Damascus, beside Al-Afif Park.' ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ====================== IMPACT QUOTE ====================== -->
<section class="section section--cream-2">
    <div class="container impact-quote fade-up">
        <span class="impact-quote__mark">&ldquo;</span>
        <p class="impact-quote__text">
            <?= is_rtl()
                ? 'الإعاقة ليست حدًّا لحلم الطفل — <em>بل دعوةٌ لإعادة تعريف الممكن.</em>'
                : 'Disability is not the limit of a child&rsquo;s dream — <em>it is an invitation to redefine what is possible.</em>' ?>
        </p>
    </div>
</section>

<!-- ====================== STORY SPLIT ====================== -->
<section class="section section--cream">
    <div class="container">
        <div class="split">
            <div class="split__visual fade-up" style="background: linear-gradient(140deg, var(--c-flame), var(--c-ember) 55%, var(--c-leaf));">
                <div class="split__visual-label">
                    <div class="split__visual-eyebrow"><?= esc(t('eyebrow_brand')) ?></div>
                    <div class="split__visual-title"><?= is_rtl() ? 'وُلدنا من فكرةٍ بسيطة: لا يُترَك أيّ طفل خلف الركب.' : 'Born from a simple idea: no child left behind.' ?></div>
                </div>
            </div>
            <div class="split__body fade-up">
                <span class="eyebrow"><?= is_rtl() ? 'من نحن' : 'Who we are' ?></span>
                <h2 class="section__title"><?= is_rtl() ? 'مؤسسةٌ تؤمن بأنّ القدرة تنتظر دائمًا من يكتشفها.' : 'A foundation built on the belief that ability is always waiting to be found.' ?></h2>
                <p><?= is_rtl()
                    ? 'تأسّست مؤسسة العنقاء في دمشق عام 2024، وهي مساحةٌ يلتقي فيها العلاج والتعليم ودعم الأسرة تحت سقفٍ واحد، خدمةً للأطفال ذوي الإعاقة وأسرهم.'
                    : 'Founded in Damascus in 2024, Al-Anqa Foundation is a place where therapy, education and family support meet under one roof, for children with disabilities and the families who love them.' ?></p>
                <p><?= is_rtl()
                    ? 'نؤمن أن كل طفلٍ يحمل قدرةً تستحقّ أن تُرى وتُنمّى. ومهمّتنا أن نزيل العوائق التي تحول دون ذلك — واحدًا تلو الآخر.'
                    : 'We believe every child carries an ability worth seeing and nurturing. Our work is to remove the barriers in the way — one child, one family, one classroom at a time.' ?></p>
                <p><?= is_rtl()
                    ? 'نأخذ اسمنا من طائر العنقاء: رمزٌ للنهوض والتجدّد والأمل الذي يرفض أن يخمد.'
                    : 'We take our name from the phoenix: a symbol of rising, renewal and a hope that refuses to be extinguished.' ?></p>
                <div class="section__cta"><a href="<?= url('pages/about.php') ?>" class="btn btn--ghost"><?= esc(t('btn_learn_about_us')) ?> <span class="btn__arrow">&rarr;</span></a></div>
            </div>
        </div>
    </div>
</section>

<!-- ====================== PROGRAMS GRID ====================== -->
<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= esc(t('sec_programs')) ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'برامجٌ تلتقي بالطفل <em>عند نقطته تمامًا.</em>' : 'Programs that meet a child <em>exactly where they are.</em>' ?></h2>
            <p class="section__desc"><?= is_rtl() ? 'من التشخيص الأول إلى الفصل الدامج، تتكامل خدماتنا لتبني مسارًا واحدًا متّصلًا حول كل طفل.' : 'From the first assessment to an inclusive classroom, our services connect into one continuous pathway around each child.' ?></p>
        </div>
        <?php if ($programs): ?>
        <div class="programs__grid fade-up">
            <?php foreach ($programs as $i => $p): ?>
                <a class="program-card" href="<?= url('pages/programs.php') ?>#<?= esc($p['slug']) ?>">
                    <span class="program-card__num"><?= sprintf('%02d', $i + 1) ?></span>
                    <h3 class="program-card__title"><?= esc(ml($p, 'title')) ?></h3>
                    <p class="program-card__desc"><?= esc(ml($p, 'short')) ?></p>
                    <span class="program-card__arrow"><?= esc(t('btn_learn_more')) ?> <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ====================== 4 PILLARS (DARK) ====================== -->
<section class="section section--dark">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= esc(t('sec_pillars')) ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'أربع قناعاتٍ توجّه كل ما نقوم به.' : 'Four convictions guide everything we do.' ?></h2>
        </div>
        <div class="pillars fade-up">
            <?php
            $pillars = is_rtl() ? [
                ['متمحورون حول الطفل', 'نبدأ من نقاط قوة الطفل وأحلامه، لا من تشخيصه.'],
                ['بقيادة الأسرة', 'الأهل شركاء، لا متفرّجين، في كل خطوة.'],
                ['قائمون على الأدلة', 'نتبع ما أثبت العلم والممارسة فاعليّته.'],
                ['متجذّرون في المجتمع', 'الدمج الحقيقي يحدث في الحيّ والمدرسة والساحة.'],
            ] : [
                ['Child-centred', 'We start from a child&rsquo;s strengths and dreams, not a diagnosis.'],
                ['Family-led', 'Parents are partners, not spectators, at every step.'],
                ['Evidence-based', 'We follow what science and practice show actually works.'],
                ['Community-rooted', 'Real inclusion happens in the street, school and playground.'],
            ];
            foreach ($pillars as $i => $pl): ?>
                <div class="pillar">
                    <div class="pillar__num"><?= sprintf('%02d', $i + 1) ?></div>
                    <h3 class="pillar__title"><?= $pl[0] ?></h3>
                    <p class="pillar__desc"><?= $pl[1] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====================== FEATURED WORK ====================== -->
<section class="section section--cream">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= esc(t('sec_work')) ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'مشاريعٌ تحوّل القناعات إلى أثرٍ ملموس.' : 'Projects that turn conviction into real impact.' ?></h2>
        </div>

        <?php if ($flagship): ?>
        <div class="work-feature fade-up">
            <div class="work-feature__content">
                <span class="work-feature__tag"><?= esc(t('status_flagship')) ?></span>
                <h3 class="work-feature__title"><?= esc(ml($flagship, 'title')) ?></h3>
                <p class="work-feature__desc"><?= esc(ml($flagship, 'short')) ?></p>
                <div><a href="<?= url('pages/project.php') ?>?slug=<?= urlencode($flagship['slug']) ?>" class="btn btn--flame"><?= esc(t('btn_view_project')) ?> <span class="btn__arrow">&rarr;</span></a></div>
            </div>
            <div class="work-feature__visual" style="background: radial-gradient(circle at 60% 40%, #1c2438, var(--c-deep));">
                <?= phoenix_svg('feat', 0.92) ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($otherWork): ?>
        <div class="work-list fade-up" style="margin-top:40px;">
            <?php foreach ($otherWork as $i => $w): ?>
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
        <?php endif; ?>

        <div class="section__cta text-center fade-up" style="text-align:center;">
            <a href="<?= url('pages/work.php') ?>" class="btn btn--primary btn--lg"><?= esc(t('btn_view_all_work')) ?> <span class="btn__arrow">&rarr;</span></a>
        </div>
    </div>
</section>

<!-- ====================== STORIES ====================== -->
<?php if ($stories): ?>
<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= esc(t('sec_stories')) ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'قصصٌ وأفكارٌ <em>من قلب العمل.</em>' : 'Stories &amp; ideas <em>from the heart of the work.</em>' ?></h2>
        </div>
        <div class="blog-grid fade-up">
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
        <div class="section__cta text-center fade-up" style="text-align:center;">
            <a href="<?= url('pages/stories.php') ?>" class="btn btn--ghost btn--lg"><?= esc(t('btn_view_all_stories')) ?> <span class="btn__arrow">&rarr;</span></a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ====================== CTA BANNER ====================== -->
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

<?php require __DIR__ . '/includes/footer.php'; ?>
