<?php
/**
 * Al-Anqa Foundation — Volunteer page.
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = '';
$PAGE_TITLE = is_rtl() ? 'تطوّع معنا' : 'Volunteer';
$PAGE_DESC  = is_rtl()
    ? 'امنح وقتك ومهارتك للأطفال ذوي الإعاقة وأسرهم في دمشق، وكن جزءًا من فريق العنقاء.'
    : 'Give your time and skill to children with disabilities and their families in Damascus, and join the Al-Anqa team.';

$roles = is_rtl() ? [
    ['البرامج والفعاليات', 'ساعد في تنظيم الأنشطة والفعاليات التي تجمع الأطفال وأسرهم في أجواء الفرح والدمج.'],
    ['التعليم والدعم الدراسي', 'رافق طفلًا في رحلته التعليمية، وقدّم دعمًا فرديًا في القراءة والمهارات الأساسية.'],
    ['الدعم الإداري', 'اسند فريقنا في التنظيم والتوثيق والتواصل، ليتفرّغ المختصّون للأطفال.'],
    ['التصوير والإعلام', 'وثّق قصصنا بالصورة والفيديو، وساعدنا على إيصال صوت الأطفال إلى العالم.'],
    ['الترجمة والكتابة', 'ترجم موادّنا واكتب قصصنا بالعربية والإنجليزية لتصل إلى جمهورٍ أوسع.'],
    ['اختصاصيٌّ متطوّع', 'إن كنت معالجًا أو معلّمًا أو طبيبًا، فخبرتك المتطوّعة تصنع فرقًا مباشرًا.'],
] : [
    ['Programs & events', 'Help organise the activities and events that bring children and families together in joy and inclusion.'],
    ['Teaching & tutoring', 'Walk beside a child in their learning, offering one-to-one support in reading and core skills.'],
    ['Admin support', 'Back our team with organising, record-keeping and communication, freeing specialists for the children.'],
    ['Photography & media', 'Document our stories in photos and video, helping us carry the children&rsquo;s voices to the world.'],
    ['Translation & writing', 'Translate our materials and write our stories in Arabic and English to reach a wider audience.'],
    ['Specialized professional', 'If you are a therapist, teacher or doctor, your volunteered expertise makes a direct difference.'],
];

require __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb">
            <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
            <span class="breadcrumb__sep">/</span>
            <a href="<?= url('pages/volunteer.php') ?>"><?= esc(t('btn_volunteer')) ?></a>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'انضمّ إلى الفريق' : 'Join the team' ?></span>
        <h1 class="page-banner__title"><?= is_rtl() ? 'وقتك <em>يصنع المعجزات.</em>' : 'Your time <em>works wonders.</em>' ?></h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'لا يحتاج الأطفال إلى أبطالٍ خارقين، بل إلى أشخاصٍ حاضرين. سواء كانت لديك ساعةٌ في الأسبوع أو مهارةٌ نادرة، هناك مكانٌ لك في العنقاء.'
                : 'Children don&rsquo;t need superheroes — they need people who show up. Whether you have an hour a week or a rare skill, there is a place for you at Al-Anqa.' ?>
        </p>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section__head section__head--center fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'لماذا تتطوّع' : 'Why volunteer' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'تعطي الكثير، <em>وتعود بأكثر.</em>' : 'You give a lot, <em>and gain even more.</em>' ?></h2>
        </div>
        <div class="card-grid card-grid--4 fade-up">
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'أثرٌ مباشر' : 'Direct impact' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'ترى ثمرة عملك في ابتسامة طفلٍ وخطوةٍ جديدة يخطوها.' : 'You see the fruit of your work in a child&rsquo;s smile and a new step they take.' ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'تدريبٌ مجاني' : 'Free training' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'نزوّدك بالمعرفة والأدوات قبل أن تبدأ، فلا تخوض التجربة وحدك.' : 'We equip you with knowledge and tools before you start, so you never go it alone.' ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M8.2 13.9 7 22l5-3 5 3-1.2-8.1"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'شهادة معتمدة' : 'Certified hours' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'نوثّق ساعاتك التطوّعية بشهادةٍ معتمدة تُثري سيرتك المهنية.' : 'We document your volunteering with a certificate that strengthens your CV.' ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'مجتمعٌ دافئ' : 'A warm community' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'تنضمّ إلى عائلةٍ من المتطوّعين تشاركك القيم والشغف.' : 'You join a family of volunteers who share your values and passion.' ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'أدوار التطوّع' : 'Volunteer roles' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'اعثر على دورك <em>في القصة.</em>' : 'Find your role <em>in the story.</em>' ?></h2>
        </div>
        <div class="card-grid card-grid--3 fade-up">
            <?php foreach ($roles as $i => $role): ?>
                <div class="info-card">
                    <div class="info-card__num"><?= sprintf('%02d', $i + 1) ?></div>
                    <h3 class="info-card__title"><?= $role[0] ?></h3>
                    <p class="info-card__desc"><?= $role[1] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'ما الذي تتوقّعه' : 'What to expect' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'من التقديم إلى الانتماء، <em>في أربع خطوات.</em>' : 'From applying to belonging, <em>in four steps.</em>' ?></h2>
        </div>
        <div class="process fade-up">
            <div class="process-step">
                <div class="process-step__num">01</div>
                <h3 class="process-step__title"><?= is_rtl() ? 'التقديم' : 'Application' ?></h3>
                <p class="process-step__desc"><?= is_rtl() ? 'املأ النموذج أدناه وأخبرنا عن نفسك وعن الدور الذي يناسبك.' : 'Fill in the form below and tell us about yourself and the role that suits you.' ?></p>
            </div>
            <div class="process-step">
                <div class="process-step__num">02</div>
                <h3 class="process-step__title"><?= is_rtl() ? 'محادثة' : 'Conversation' ?></h3>
                <p class="process-step__desc"><?= is_rtl() ? 'نلتقي بك لنتعارف ونفهم شغفك ونجيب عن أسئلتك.' : 'We meet to get to know you, understand your passion and answer your questions.' ?></p>
            </div>
            <div class="process-step">
                <div class="process-step__num">03</div>
                <h3 class="process-step__title"><?= is_rtl() ? 'تدريب' : 'Training' ?></h3>
                <p class="process-step__desc"><?= is_rtl() ? 'نهيّئك بتدريبٍ عملي حول التعامل مع الأطفال وسياسات الحماية.' : 'We prepare you with practical training on working with children and our safeguarding policies.' ?></p>
            </div>
            <div class="process-step">
                <div class="process-step__num">04</div>
                <h3 class="process-step__title"><?= is_rtl() ? 'ابدأ وانتمِ' : 'Begin & belong' ?></h3>
                <p class="process-step__desc"><?= is_rtl() ? 'تبدأ رحلتك معنا، وتصبح جزءًا أصيلًا من عائلة العنقاء.' : 'You begin your journey and become a true part of the Al-Anqa family.' ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section section--cream-2">
    <div class="container">
        <div class="form-card fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'قدّم الآن' : 'Apply now' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'خطوتك الأولى نحو الفريق.' : 'Your first step toward the team.' ?></h2>
            <?= render_flash() ?>
            <form action="<?= url('api/volunteer.php') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="v-first"><?= is_rtl() ? 'الاسم الأول' : 'First name' ?> <span class="req">*</span></label>
                        <input class="form-input" type="text" id="v-first" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="v-last"><?= is_rtl() ? 'الاسم الأخير' : 'Last name' ?> <span class="req">*</span></label>
                        <input class="form-input" type="text" id="v-last" name="last_name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="v-email"><?= is_rtl() ? 'البريد الإلكتروني' : 'Email' ?> <span class="req">*</span></label>
                        <input class="form-input" type="email" id="v-email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="v-phone"><?= is_rtl() ? 'رقم الهاتف' : 'Phone' ?> <span class="req">*</span></label>
                        <input class="form-input" type="tel" id="v-phone" name="phone" dir="ltr" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="v-area"><?= is_rtl() ? 'مجال التطوّع' : 'Area of interest' ?></label>
                        <select class="form-select" id="v-area" name="area">
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= esc($role[0]) ?>"><?= $role[0] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="v-hours"><?= is_rtl() ? 'الساعات المتاحة أسبوعيًا' : 'Hours available per week' ?></label>
                        <select class="form-select" id="v-hours" name="hours_per_week">
                            <option value="1-3">1–3</option>
                            <option value="4-6">4–6</option>
                            <option value="7-10">7–10</option>
                            <option value="10+">10+</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="v-motivation"><?= is_rtl() ? 'ما الذي يدفعك للتطوّع معنا؟' : 'What motivates you to volunteer with us?' ?> <span class="req">*</span></label>
                    <textarea class="form-textarea" id="v-motivation" name="motivation" rows="5" required></textarea>
                </div>
                <label class="form-check">
                    <input type="checkbox" name="child_protection" value="1" required>
                    <span><?= is_rtl() ? 'أتعهّد بالالتزام بسياسة حماية الطفل لدى المؤسسة.' : 'I agree to abide by the child-protection policy.' ?> <span class="req">*</span></span>
                </label>
                <button type="submit" class="btn btn--flame btn--lg form-submit"><?= is_rtl() ? 'أرسل طلبي' : 'Submit application' ?> <span class="btn__arrow">&rarr;</span></button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
