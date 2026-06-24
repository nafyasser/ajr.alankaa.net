<?php
/**
 * Al-Anqa Foundation — Partners page
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = 'partners';
$PAGE_TITLE = is_rtl() ? 'الشركاء' : 'Partners';
$PAGE_DESC  = is_rtl()
    ? 'الشراكة مع مؤسسة العنقاء: معًا نبني بيئةً دامجةً للأطفال ذوي الإعاقة في دمشق.'
    : 'Partner with Al-Anqa Foundation: together we build an inclusive environment for children with disabilities in Damascus.';

require __DIR__ . '/../includes/header.php';
?>

<!-- ============================ PAGE BANNER ============================ -->
<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('index.php') ?>"><?= is_rtl() ? 'الرئيسية' : 'Home' ?></a>
            <span class="breadcrumb__sep">/</span>
            <span><?= is_rtl() ? 'الشركاء' : 'Partners' ?></span>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'معًا أقوى' : 'Stronger together' ?></span>
        <h1 class="page-banner__title"><?= is_rtl() ? 'نحن لا نفعل هذا <em>وحدنا.</em>' : 'We don&rsquo;t do this <em>alone.</em>' ?></h1>
        <p class="page-banner__desc"><?= is_rtl()
            ? 'لا يكفي طفلًا واحدًا أن تقف إلى جانبه مؤسسةٌ واحدة. الدمج الحقيقي يحتاج إلى شبكةٍ كاملة: جامعاتٍ وأطبّاء وجهاتٍ حكوميّةٍ ومنظّماتٍ ومؤسّساتٍ ومجتمعٍ مدني. هنا نلتقي بهم جميعًا.'
            : 'For a single child, one institution standing beside them is never enough. Real inclusion needs a whole network: universities, doctors, government bodies, organisations, companies and civil society. This is where we meet them all.' ?></p>
    </div>
</section>

<!-- ============================ WHY PARTNER ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="split">
            <div class="split__visual fade-up" style="background: linear-gradient(140deg, var(--c-leaf), var(--c-flame) 70%);">
                <div class="split__visual-label">
                    <div class="split__visual-eyebrow"><?= is_rtl() ? 'لماذا الشراكة' : 'Why partner' ?></div>
                    <div class="split__visual-title"><?= is_rtl() ? 'أثرٌ يتضاعف حين تتشابك الأيدي.' : 'Impact multiplies when hands link together.' ?></div>
                </div>
            </div>
            <div class="split__body fade-up">
                <span class="eyebrow"><?= is_rtl() ? 'لماذا تشاركنا' : 'Why partner with us' ?></span>
                <h2 class="section__title"><?= is_rtl() ? 'شراكةٌ تصنع فرقًا حقيقيًّا — لطفلٍ ولمجتمع.' : 'A partnership that makes a real difference — for a child and a community.' ?></h2>
                <p><?= is_rtl()
                    ? 'حين تشاركنا، فأنت لا تتبرّع لمشروعٍ بعيد، بل تصبح جزءًا من قصّة طفلٍ يتعلّم المشي، أو ينطق كلمته الأولى، أو يعود إلى صفّه. كلّ شراكةٍ تفتح بابًا كان مغلقًا.'
                    : 'When you partner with us, you don&rsquo;t donate to a distant project — you become part of a child&rsquo;s story as they learn to walk, speak their first word, or return to their classroom. Every partnership opens a door that was closed.' ?></p>
                <p><?= is_rtl()
                    ? 'نعمل بشفافيّةٍ كاملة، ونقيس أثرنا، ونشارك شركاءنا في القرار لا في التمويل وحده. نؤمن أنّ الشراكة الناجحة طريقٌ ذو اتّجاهين: نتعلّم منكم بقدر ما تثقون بنا.'
                    : 'We work with full transparency, measure our impact, and share decisions with our partners — not only funding. We believe a successful partnership is a two-way road: we learn from you as much as you trust in us.' ?></p>
            </div>
        </div>
    </div>
</section>

<!-- ============================ PARTNERSHIP TYPES ============================ -->
<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'أنواع الشراكة' : 'Ways to partner' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'ستّ طرقٍ نلتقي بها معًا.' : 'Six ways we can come together.' ?></h2>
        </div>
        <div class="partners-grid fade-up">
            <?php
            $types = is_rtl() ? [
                ['<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 2.7 2.5 6 2.5s6-1.5 6-2.5v-5"/>', 'الشراكة الأكاديميّة', 'مع الجامعات وكلّيات العلاج والتربية: أبحاثٌ مشتركة، تدريبٌ ميداني للطلبة، وممارساتٌ مبنيّةٌ على أحدث المعرفة.'],
                ['<path d="M12 2v6M9 5h6M5 12h14a2 2 0 0 1 2 2v6H3v-6a2 2 0 0 1 2-2z"/>', 'الشراكة الطبّيّة', 'مع المشافي والعيادات والأطبّاء: إحالاتٌ متبادلة، تشخيصٌ مبكّر، ومسارات رعايةٍ متّصلةٍ حول الطفل.'],
                ['<path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/>', 'الشراكة الحكوميّة', 'مع الوزارات والمؤسّسات العامّة: سياساتٌ أكثر دمجًا، وصولٌ أوسع للأسر، واعترافٌ بحقّ كلّ طفلٍ في الخدمة.'],
                ['<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>', 'الشراكة الدوليّة', 'مع المنظّمات والجهات المانحة الدوليّة: خبراتٌ عالميّة، تمويلٌ مستدام، ونقلٌ للمعرفة يُكيَّف مع واقعنا.'],
                ['<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>', 'الشراكة المؤسّسيّة', 'مع الشركات والقطاع الخاص: رعايةٌ لبرنامج، مسؤوليّةٌ مجتمعيّة، وتطوّعٌ مؤسّسيٌّ يصنع أثرًا ملموسًا.'],
                ['<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>', 'المجتمع المدني', 'مع الجمعيّات والمبادرات المحلّيّة: حملات توعية، فعّاليّات مجتمعيّة، وشبكة دعمٍ تحيط بالأسر في أحيائها.'],
            ] : [
                ['<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 2.7 2.5 6 2.5s6-1.5 6-2.5v-5"/>', 'Academic', 'With universities and faculties of therapy and education: joint research, field training for students, and practice built on the latest knowledge.'],
                ['<path d="M12 2v6M9 5h6M5 12h14a2 2 0 0 1 2 2v6H3v-6a2 2 0 0 1 2-2z"/>', 'Medical', 'With hospitals, clinics and doctors: mutual referrals, early diagnosis, and connected care pathways around the child.'],
                ['<path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6"/>', 'Government', 'With ministries and public institutions: more inclusive policies, wider access for families, and recognition of every child&rsquo;s right to service.'],
                ['<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>', 'International', 'With international organisations and donors: global expertise, sustainable funding, and knowledge transfer adapted to our reality.'],
                ['<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>', 'Corporate', 'With companies and the private sector: program sponsorship, social responsibility, and corporate volunteering that makes a tangible impact.'],
                ['<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>', 'Civil Society', 'With local associations and grassroots initiatives: awareness campaigns, community events, and a support network around families in their neighbourhoods.'],
            ];
            foreach ($types as $tp): ?>
                <div class="partner-card">
                    <div class="partner-card__icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $tp[0] ?></svg>
                    </div>
                    <h3 class="partner-card__title"><?= $tp[1] ?></h3>
                    <p class="partner-card__desc"><?= $tp[2] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================ WHAT WE BRING ============================ -->
<section class="section section--cream">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'ما نقدّمه' : 'What we bring' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'الشراكة طريقٌ ذو اتّجاهين.' : 'Partnership is a two-way road.' ?></h2>
        </div>
        <div class="card-grid card-grid--3 fade-up">
            <?php
            $bring = is_rtl() ? [
                ['<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>', 'خبرةٌ ميدانيّة', 'فريقٌ من المختصّين يعمل يوميًّا مع الأطفال وأسرهم، يعرف الواقع لا النظريّة وحدها.'],
                ['<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>', 'شفافيّةٌ كاملة', 'تقاريرٌ واضحة، حساباتٌ مفتوحة، وقياسٌ أمينٌ للأثر — تعرف بالضبط أين يذهب دعمك.'],
                ['<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>', 'أثرٌ قابل للقياس', 'نحدّد أهدافًا واضحةً لكلّ شراكة، ونتابعها ونشاركك نتائجها خطوةً خطوة.'],
                ['<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>', 'وصولٌ للمجتمع', 'علاقةٌ وثيقةٌ بالأسر والأحياء والمدارس تتيح لشراكتك أن تصل إلى من يحتاجها فعلًا.'],
                ['<path d="M12 20v-6M6 20v-4M18 20v-8M4 12l8-8 8 8"/>', 'مرونةٌ في التصميم', 'نصمّم الشراكة حول أهدافك وإمكاناتك، لا حول قالبٍ جاهزٍ لا يشبهك.'],
                ['<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/>', 'صوتٌ موثوق', 'منصّةٌ تعرّف بقضيّة الأطفال ذوي الإعاقة بصدق، تمنح اسمك حضورًا ذا معنى.'],
            ] : [
                ['<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>', 'Field expertise', 'A team of specialists who work daily with children and families, who know the reality and not only the theory.'],
                ['<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>', 'Full transparency', 'Clear reports, open books and honest impact measurement — you know exactly where your support goes.'],
                ['<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>', 'Measurable impact', 'We set clear goals for every partnership, track them, and share the results with you step by step.'],
                ['<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>', 'Community reach', 'A close relationship with families, neighbourhoods and schools that lets your partnership reach those who truly need it.'],
                ['<path d="M12 20v-6M6 20v-4M18 20v-8M4 12l8-8 8 8"/>', 'Flexible design', 'We design the partnership around your goals and capacity, not around a ready-made template that doesn&rsquo;t fit you.'],
                ['<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/>', 'A trusted voice', 'A platform that represents the cause of children with disabilities honestly, giving your name a meaningful presence.'],
            ];
            foreach ($bring as $i => $b): ?>
                <div class="info-card">
                    <div class="info-card__icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><?= $b[0] ?></svg>
                    </div>
                    <div class="info-card__num"><?= sprintf('%02d', $i + 1) ?></div>
                    <h3 class="info-card__title"><?= $b[1] ?></h3>
                    <p class="info-card__desc"><?= $b[2] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================ PROCESS (DARK) ============================ -->
<section class="section section--dark">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'كيف نبدأ' : 'How we begin' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'من أوّل لقاءٍ إلى شراكةٍ تثمر.' : 'From first meeting to a fruitful partnership.' ?></h2>
        </div>
        <div class="process process--light fade-up">
            <?php
            $steps = is_rtl() ? [
                ['التواصل', 'تتواصل معنا، فنستمع إلى رؤيتك وأهدافك ونتعرّف على ما يمكن أن نبنيه معًا.'],
                ['الاستكشاف', 'نجلس معًا لنفهم احتياجاتك وإمكاناتنا، ونحدّد أين تلتقي أهدافنا لخدمة الأطفال.'],
                ['التصميم', 'نصوغ اتّفاقًا واضحًا بأهدافٍ وأدوارٍ ومؤشّرات أثرٍ يتّفق عليها الطرفان.'],
                ['الانطلاق', 'ننفّذ الشراكة معًا، نتابع نتائجها بشفافيّة، ونطوّرها مع الوقت لتدوم وتنمو.'],
            ] : [
                ['Reach out', 'You contact us, we listen to your vision and goals, and get to know what we can build together.'],
                ['Explore', 'We sit together to understand your needs and our capacities, and find where our goals meet to serve children.'],
                ['Design', 'We draft a clear agreement with goals, roles and impact indicators agreed by both sides.'],
                ['Launch', 'We carry out the partnership together, track results transparently, and grow it over time to last.'],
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
            <a href="<?= url('pages/contact.php') ?>" class="btn btn--flame btn--lg"><?= is_rtl() ? 'لنتحدّث عن الشراكة' : 'Let&rsquo;s talk partnership' ?> <span class="btn__arrow">&rarr;</span></a>
        </div>
    </div>
</section>

<!-- ============================ CTA BANNER ============================ -->
<section class="cta-banner">
    <div class="container cta-banner__inner fade-up">
        <h2 class="cta-banner__title"><?= esc(t('cta_title_a')) ?> <em><?= esc(t('cta_title_b')) ?></em></h2>
        <p class="cta-banner__desc"><?= esc(t('cta_desc')) ?></p>
        <div class="cta-banner__actions">
            <a href="<?= url('pages/contact.php') ?>" class="btn btn--flame btn--lg"><?= is_rtl() ? 'تواصل معنا' : 'Contact us' ?> <span class="btn__arrow">&rarr;</span></a>
            <a href="<?= url('pages/donate.php') ?>" class="btn btn--ghost-light btn--lg"><?= esc(t('btn_donate')) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
