<?php
/**
 * Al-Anqa Foundation — About page
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = 'about';
$PAGE_TITLE = is_rtl() ? 'من نحن' : 'About Us';
$PAGE_DESC  = is_rtl()
    ? 'مؤسسة العنقاء — قصّتنا ورسالتنا وقيمنا والقناعات التي توجّه عملنا مع الأطفال ذوي الإعاقة في دمشق.'
    : 'Al-Anqa Foundation — our story, mission, values and the convictions that guide our work with children with disabilities in Damascus.';

require __DIR__ . '/../includes/header.php';
?>

<!-- ============================ PAGE BANNER ============================ -->
<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>"><?= is_rtl() ? 'الرئيسية' : 'Home' ?></a>
            <span class="breadcrumb__sep">/</span>
            <span><?= is_rtl() ? 'من نحن' : 'About' ?></span>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'تأسّست عام 2024' : 'Established 2024' ?></span>
        <h1 class="page-banner__title">
            <?= is_rtl() ? 'نؤمن أنّ كل طفلٍ يحمل <em>قدرةً تنتظر من يراها.</em>' : 'We believe every child carries an <em>ability waiting to be seen.</em>' ?>
        </h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'مؤسسة العنقاء مساحةٌ سوريّة غير ربحيّة في قلب دمشق، يلتقي فيها العلاج والتعليم ودعم الأسرة تحت سقفٍ واحد، خدمةً للأطفال ذوي الإعاقة والأسر التي تحبّهم.'
                : 'Al-Anqa Foundation is a Syrian non-profit in the heart of Damascus where therapy, education and family support meet under one roof, for children with disabilities and the families who love them.' ?>
        </p>
    </div>
</section>

<!-- ============================ WHO WE ARE ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="split">
            <div class="split__visual fade-up" style="background: linear-gradient(140deg, var(--c-flame), var(--c-ember) 55%, var(--c-leaf));">
                <div class="split__visual-label">
                    <div class="split__visual-eyebrow"><?= is_rtl() ? 'مؤسسة العنقاء' : 'Al-Anqa Foundation' ?></div>
                    <div class="split__visual-title"><?= is_rtl() ? 'من رمادِ الصعوبة، يولد الطيران.' : 'From the ash of difficulty, flight is born.' ?></div>
                </div>
            </div>
            <div class="split__body fade-up">
                <span class="eyebrow"><?= is_rtl() ? 'من نحن' : 'Who we are' ?></span>
                <h2 class="section__title"><?= is_rtl() ? 'مؤسسةٌ وُلدت من قناعةٍ بسيطة وعنيدة.' : 'A foundation born from one simple, stubborn conviction.' ?></h2>
                <p><?= is_rtl()
                    ? 'تأسّست مؤسسة العنقاء في دمشق عام 2024 على يد مجموعةٍ من المختصّين والأهالي الذين رأوا، عن قرب، كم من طفلٍ موهوبٍ يُترَك على هامش الرعاية لمجرّد أنّ إعاقته جعلت طريقه أطول. قرّرنا أن نبني المكان الذي تمنّينا وجوده: مساحةٌ واحدةٌ يجد فيها الطفل وأسرته العلاج والتعليم والدعم، دون أن يُرسَلوا من بابٍ إلى باب.'
                    : 'Al-Anqa Foundation was founded in Damascus in 2024 by a group of specialists and parents who had watched, up close, how many gifted children are left at the margins of care simply because a disability made their road longer. We decided to build the place we wished had existed: one space where a child and their family find therapy, education and support together, instead of being sent from door to door.' ?></p>
                <p><?= is_rtl()
                    ? 'نأخذ اسمنا من طائر العنقاء — رمزِ النهوض والتجدّد والأمل الذي يرفض أن يخمد. فكل طفلٍ يصل إلينا يحمل قصّةً لم تُكتَب بعد، ودورنا أن نزيل العوائق التي تقف بينه وبين فصلٍ كامل من حياته: المشي، الكلام، اللعب، التعلّم، والانتماء إلى مجتمعٍ يراه كما هو.'
                    : 'We take our name from the phoenix — a symbol of rising, renewal and a hope that refuses to be extinguished. Every child who reaches us carries a story not yet written, and our role is to clear the barriers between them and a full chapter of their life: walking, speaking, playing, learning, and belonging to a community that sees them as they are.' ?></p>
                <p><?= is_rtl()
                    ? 'نحن لسنا عيادةً ولا مدرسةً ولا جمعيّةً وحسب — نحن الثلاثة معًا، مصمَّمين حول الطفل لا حول التخصّص. ومن مقرّنا في المهاجرين، إلى جانب حديقة العفيف، نعمل لكي يكبر كل طفلٍ في دمشق وهو يعرف أنّ مكانه محفوظ.'
                    : 'We are not only a clinic, a school or a charity — we are all three at once, designed around the child rather than around a profession. From our home in Al-Mohajeren, beside Al-Afif Park, we work so that every child in Damascus grows up knowing their place is held.' ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ============================ MISSION ============================ -->
<section class="section section--cream-2">
    <div class="container">
        <div class="section__head section__head--center fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'رسالتنا' : 'Our Mission' ?></span>
            <h2 class="section__title"><?= is_rtl()
                ? 'أن ينال كلّ طفلٍ حقّه في <em>أن يتعلّم وينمو وينتمي.</em>'
                : 'That every child receives their right to <em>learn, grow and belong.</em>' ?></h2>
            <p class="section__desc"><?= is_rtl()
                ? 'مهمّتنا أن نوفّر للأطفال ذوي الإعاقة وأسرهم رعايةً متكاملةً قائمةً على الأدلّة — علاجًا وتعليمًا ودعمًا نفسيًّا واجتماعيًّا — في بيئةٍ كريمةٍ تحترم الطفل وتشرك الأسرة، حتى يصبح الدمج الكامل في المدرسة والحيّ والمجتمع واقعًا لا أمنيّة.'
                : 'Our mission is to give children with disabilities and their families integrated, evidence-based care — therapy, education and psychosocial support — in a dignified environment that respects the child and partners with the family, so that full inclusion in school, neighbourhood and society becomes a reality rather than a wish.' ?></p>
        </div>
    </div>
</section>

<!-- ============================ VISION (DARK) ============================ -->
<section class="section section--dark">
    <div class="container">
        <div class="section__head section__head--center fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'رؤيتنا' : 'Our Vision' ?></span>
            <h2 class="section__title"><?= is_rtl()
                ? 'دمشقُ التي يكبر فيها <em>كلّ طفلٍ دون استثناء.</em>'
                : 'A Damascus where <em>every child grows up included.</em>' ?></h2>
            <p class="section__desc"><?= is_rtl()
                ? 'نتطلّع إلى مجتمعٍ تُكتشَف فيه الإعاقة مبكرًا وتُقابَل بالدعم لا بالوصم، وتفتح فيه المدارس أبوابها لكل طفل، وتجد فيه الأسرة من يقف إلى جانبها. نحلم بجيلٍ سوريّ ينظر إلى الاختلاف بوصفه جزءًا طبيعيًّا من الإنسانيّة — لا عبئًا يُخفى، بل غنىً يُحتفى به.'
                : 'We look toward a society where disability is detected early and met with support rather than stigma, where schools open their doors to every child, and where no family stands alone. We dream of a Syrian generation that sees difference as a natural part of being human — not a burden to hide, but a richness to celebrate.' ?></p>
        </div>
    </div>
</section>

<!-- ============================ 4 PILLARS (DARK) ============================ -->
<section class="section section--dark section--tight">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'قناعاتنا' : 'Our Convictions' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'أربع قناعاتٍ توجّه كلّ ما نقوم به.' : 'Four convictions guide everything we do.' ?></h2>
        </div>
        <div class="pillars fade-up">
            <?php
            $pillars = is_rtl() ? [
                ['متمحورون حول الطفل', 'نبدأ من نقاط قوّة الطفل وأحلامه، لا من تشخيصه.'],
                ['بقيادة الأسرة', 'الأهل شركاء، لا متفرّجين، في كلّ خطوة.'],
                ['قائمون على الأدلّة', 'نتّبع ما أثبت العلم والممارسة فاعليّته.'],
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

<!-- ============================ 6 VALUES ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'قيمنا' : 'Our Values' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'ستّ قيمٍ نقيس بها أنفسنا كلّ يوم.' : 'Six values we measure ourselves against every day.' ?></h2>
        </div>
        <div class="card-grid card-grid--3 fade-up">
            <?php
            $values = is_rtl() ? [
                ['<path d="M12 21s-7-4.35-9.5-8.5C1 9 3 5 6.5 5 9 5 12 8 12 8s3-3 5.5-3C21 5 23 9 21.5 12.5 19 16.65 12 21 12 21z"/>', 'الكرامة', 'نتعامل مع كلّ طفلٍ وأسرةٍ بوصفهم أهلًا للاحترام الكامل، مهما كان التشخيص أو الظرف.'],
                ['<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>', 'الصدق', 'نقول للأسرة الحقيقة بلطفٍ ووضوح، ونعِد بما نستطيع الوفاء به فقط.'],
                ['<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>', 'الدمج هو الهدف', 'لا نرضى ببقاء الطفل على الهامش؛ غايتنا أن يعود إلى صفّه ولعبه ومجتمعه.'],
                ['<path d="M12 20v-6M6 20v-4M18 20v-8M4 12l8-8 8 8"/>', 'التعلّم المستمرّ', 'نراجع ممارساتنا، ونتدرّب، ونصحّح مسارنا كلّما دلّ الدليل على طريقٍ أفضل.'],
                ['<path d="M12 2v6M12 22v-6M4.9 4.9l4.2 4.2M14.9 14.9l4.2 4.2M2 12h6M22 12h-6"/>', 'التجذّر الثقافي', 'نبني خدماتنا على ثقافتنا ولغتنا وقيم مجتمعنا، لا على نماذج مستوردة لا تشبهنا.'],
                ['<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>', 'الشفافية', 'نفتح دفاترنا وقراراتنا للأسر والشركاء والداعمين، فالثقة تُبنى بالوضوح.'],
            ] : [
                ['<path d="M12 21s-7-4.35-9.5-8.5C1 9 3 5 6.5 5 9 5 12 8 12 8s3-3 5.5-3C21 5 23 9 21.5 12.5 19 16.65 12 21 12 21z"/>', 'Dignity', 'We treat every child and family as worthy of full respect, whatever the diagnosis or circumstance.'],
                ['<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>', 'Honesty', 'We tell families the truth gently and clearly, and promise only what we can deliver.'],
                ['<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>', 'Inclusion is the goal', 'We are not content to keep a child at the margins; our aim is their return to classroom, play and community.'],
                ['<path d="M12 20v-6M6 20v-4M18 20v-8M4 12l8-8 8 8"/>', 'Continuous learning', 'We review our practice, train, and correct course whenever the evidence points to a better path.'],
                ['<path d="M12 2v6M12 22v-6M4.9 4.9l4.2 4.2M14.9 14.9l4.2 4.2M2 12h6M22 12h-6"/>', 'Cultural rootedness', 'We build our services on our culture, language and community values, not on imported models that do not fit us.'],
                ['<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>', 'Transparency', 'We open our books and decisions to families, partners and supporters — trust is built on clarity.'],
            ];
            foreach ($values as $i => $v): ?>
                <div class="info-card">
                    <div class="info-card__icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $v[0] ?></svg>
                    </div>
                    <div class="info-card__num"><?= sprintf('%02d', $i + 1) ?></div>
                    <h3 class="info-card__title"><?= $v[1] ?></h3>
                    <p class="info-card__desc"><?= $v[2] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================ TIMELINE ============================ -->
<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'مسيرتنا' : 'Our Journey' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'من فكرةٍ إلى حركة — خطوةً خطوة.' : 'From an idea to a movement — one step at a time.' ?></h2>
        </div>
        <div class="timeline fade-up">
            <?php
            $timeline = is_rtl() ? [
                ['2024', 'تأسيس المؤسسة', 'انطلقت مؤسسة العنقاء في دمشق على يد مختصّين وأهالٍ آمنوا بأنّ لكلّ طفلٍ حقًّا في مساحةٍ ترعاه كاملًا.'],
                ['2024', 'إطلاق الخدمات الأولى', 'فتحنا أبوابنا للجلسات العلاجيّة الأولى وجلسات تقييم الأطفال، وبدأنا أوّل خطط الدعم الفرديّة.'],
                ['2025', 'توسيع البرامج', 'أضفنا برامج العلاج الوظيفي وتعديل السلوك والدمج التعليمي، وتوسّع فريقنا من المختصّين.'],
                ['2025', 'مبادرة الكشف المبكر', 'أطلقنا مشروعنا الرائد للكشف المبكر عن الإعاقات النمائيّة، لأنّ كلّ شهرٍ من العمر يصنع فرقًا.'],
                ['2026', 'الدمج المجتمعي', 'بدأنا العمل مع المدارس والأحياء لتهيئة بيئاتٍ دامجةٍ تستقبل أطفالنا وتحتفي بهم.'],
                ['—', 'نحو الغد', 'نواصل البناء: مراكز جديدة، شراكاتٌ أوسع، وحلمٌ بأن لا يبقى أيّ طفلٍ في دمشق بلا دعم.'],
            ] : [
                ['2024', 'Foundation established', 'Al-Anqa Foundation launched in Damascus, founded by specialists and parents who believed every child deserves a space that cares for them fully.'],
                ['2024', 'First services launched', 'We opened our doors for the first therapy sessions and child assessments, and began our earliest individual support plans.'],
                ['2025', 'Programs expansion', 'We added occupational therapy, behaviour support and educational inclusion programs, and our team of specialists grew.'],
                ['2025', 'Early Detection initiative', 'We launched our flagship project for early detection of developmental disabilities — because every month of a child&rsquo;s age makes a difference.'],
                ['2026', 'Community inclusion', 'We began working with schools and neighbourhoods to prepare inclusive environments that welcome and celebrate our children.'],
                ['—', 'Looking forward', 'We keep building: new centres, wider partnerships, and a dream that no child in Damascus is ever left without support.'],
            ];
            foreach ($timeline as $tl): ?>
                <div class="timeline-item">
                    <div class="timeline-item__year"><?= $tl[0] ?></div>
                    <h3 class="timeline-item__title"><?= $tl[1] ?></h3>
                    <p class="timeline-item__desc"><?= $tl[2] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================ WHAT MAKES US DIFFERENT ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="split split--reverse">
            <div class="split__visual fade-up" style="background: radial-gradient(circle at 35% 30%, var(--c-leaf), var(--c-deep) 70%);">
                <div class="split__visual-label">
                    <div class="split__visual-eyebrow"><?= is_rtl() ? 'ما يميّزنا' : 'What sets us apart' ?></div>
                    <div class="split__visual-title"><?= is_rtl() ? 'كلّ شيءٍ حول الطفل، تحت سقفٍ واحد.' : 'Everything around the child, under one roof.' ?></div>
                </div>
            </div>
            <div class="split__body fade-up">
                <span class="eyebrow"><?= is_rtl() ? 'ما يجعلنا مختلفين' : 'What makes us different' ?></span>
                <h2 class="section__title"><?= is_rtl() ? 'لا نُرسِل الأسرة من بابٍ إلى باب.' : 'We don&rsquo;t send families from door to door.' ?></h2>
                <p><?= is_rtl()
                    ? 'كثيرٌ من الأسر تقضي سنواتٍ في التنقّل بين عيادةٍ ومدرسةٍ وجمعيّة، تبدأ القصّة في كلّ مكانٍ من جديد. نحن نجمع الخيط الواحد بين كلّ هؤلاء.'
                    : 'Many families spend years moving between a clinic, a school and a charity, retelling their story everywhere from scratch. We hold the single thread that connects them all.' ?></p>
                <div class="card-grid card-grid--3" style="margin-top:24px;">
                    <div class="info-card">
                        <h3 class="info-card__title"><?= is_rtl() ? 'مسارٌ واحدٌ متّصل' : 'One connected pathway' ?></h3>
                        <p class="info-card__desc"><?= is_rtl() ? 'من التقييم إلى العلاج إلى الفصل الدامج، يتبع الطفل خطّةً واحدةً ينسّقها فريقٌ يعرفه.' : 'From assessment to therapy to an inclusive classroom, the child follows one plan coordinated by a team that knows them.' ?></p>
                    </div>
                    <div class="info-card">
                        <h3 class="info-card__title"><?= is_rtl() ? 'الأسرة في القلب' : 'Family at the centre' ?></h3>
                        <p class="info-card__desc"><?= is_rtl() ? 'ندرّب الأهل ونمكّنهم، لأنّ أعظم أثرٍ يحدث في البيت بين الجلسات، لا في العيادة وحدها.' : 'We train and empower parents, because the greatest impact happens at home between sessions, not in the clinic alone.' ?></p>
                    </div>
                    <div class="info-card">
                        <h3 class="info-card__title"><?= is_rtl() ? 'جذورٌ سوريّة' : 'Rooted in Syria' ?></h3>
                        <p class="info-card__desc"><?= is_rtl() ? 'خدماتٌ مصمّمةٌ بلغتنا وثقافتنا وواقع مجتمعنا، يقدّمها فريقٌ من هنا يفهم ما تعيشه الأسر.' : 'Services designed in our language, culture and reality, delivered by a team from here who understand what families live.' ?></p>
                    </div>
                </div>
            </div>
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
