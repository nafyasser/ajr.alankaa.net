<?php
/**
 * Al-Anqa Foundation — Donate page.
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = '';
$PAGE_TITLE = is_rtl() ? 'تبرّع' : 'Donate';
$PAGE_DESC  = is_rtl()
    ? 'تبرّعك يحوّل العلاج والتعليم الدامج ورعاية الأسرة إلى واقعٍ يعتمد عليه كل طفل.'
    : 'Your gift turns therapy, inclusive education and family care into something every child can count on.';

require __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb">
            <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
            <span class="breadcrumb__sep">/</span>
            <a href="<?= url('pages/donate.php') ?>"><?= esc(t('btn_donate')) ?></a>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'كن جزءًا من النهوض' : 'Be part of the rise' ?></span>
        <h1 class="page-banner__title"><?= is_rtl() ? 'كن جزءًا من <em>النهوض.</em>' : 'Be part of <em>the rise.</em>' ?></h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'كل تبرّعٍ — مهما كان حجمه — يصبح جلسة علاجٍ، أو يومًا في فصلٍ دامج، أو أسرةً تتعلّم كيف تسند طفلها. تبرّعك لا يُنفَق، بل يُزرَع.'
                : 'Every gift — however large or small — becomes a therapy session, a day in an inclusive classroom, or a family learning to support their child. Your donation is not spent; it is planted.' ?>
        </p>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section__head section__head--center fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'لماذا تتبرّع' : 'Why give' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'تبرّعٌ واحد، <em>أثرٌ يتضاعف.</em>' : 'One gift, <em>impact that multiplies.</em>' ?></h2>
        </div>
        <div class="card-grid card-grid--3 fade-up">
            <div class="info-card">
                <div class="info-card__icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/></svg>
                </div>
                <div class="info-card__num">01</div>
                <h3 class="info-card__title"><?= is_rtl() ? 'خدماتٌ مباشرة' : 'Direct services' ?></h3>
                <p class="info-card__desc">
                    <?= is_rtl()
                        ? 'تموّل تبرّعاتك جلسات العلاج والتقييم والأدوات التعليمية التي يلمس الطفل أثرها في الأسبوع نفسه.'
                        : 'Your gifts fund the therapy sessions, assessments and learning tools a child feels the effect of within the same week.' ?>
                </p>
            </div>
            <div class="info-card">
                <div class="info-card__icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                </div>
                <div class="info-card__num">02</div>
                <h3 class="info-card__title"><?= is_rtl() ? 'تمكين الأسرة' : 'Family empowerment' ?></h3>
                <p class="info-card__desc">
                    <?= is_rtl()
                        ? 'ندرّب الأهل ونرافقهم، لأنّ الطفل الذي تسنده أسرةٌ واعية يحقّق تقدّمًا أكبر بكثير.'
                        : 'We train and walk alongside parents, because a child supported by a confident family makes far greater progress.' ?>
                </p>
            </div>
            <div class="info-card">
                <div class="info-card__icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <div class="info-card__num">03</div>
                <h3 class="info-card__title"><?= is_rtl() ? 'تغييرٌ مجتمعي' : 'Community change' ?></h3>
                <p class="info-card__desc">
                    <?= is_rtl()
                        ? 'ندعم المدارس والمعلّمين والأحياء لتصبح أكثر دمجًا، فيتّسع الأثر ليتجاوز جدران المؤسسة.'
                        : 'We help schools, teachers and neighbourhoods become more inclusive, so the impact reaches far beyond our walls.' ?>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section section--cream-2">
    <div class="container">
        <div class="form-card fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'تبرّع الآن' : 'Make your gift' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'اختر مبلغك، ونتولّى الباقي.' : 'Choose your amount, we&rsquo;ll do the rest.' ?></h2>
            <?= render_flash() ?>
            <form action="<?= url('api/donate.php') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="d-name"><?= is_rtl() ? 'الاسم الكامل' : 'Full name' ?> <span class="req">*</span></label>
                        <input class="form-input" type="text" id="d-name" name="donor_name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="d-phone"><?= is_rtl() ? 'رقم الهاتف' : 'Phone' ?> <span class="req">*</span></label>
                        <input class="form-input" type="tel" id="d-phone" name="donor_phone" dir="ltr" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="d-email"><?= is_rtl() ? 'البريد الإلكتروني' : 'Email' ?> <span class="req">*</span></label>
                    <input class="form-input" type="email" id="d-email" name="donor_email" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="donationAmount"><?= is_rtl() ? 'المبلغ (دولار أمريكي)' : 'Amount (USD)' ?></label>
                    <div class="filters" style="margin-bottom:12px;">
                        <button type="button" class="filter-btn" data-amount="25">$25</button>
                        <button type="button" class="filter-btn" data-amount="50">$50</button>
                        <button type="button" class="filter-btn" data-amount="100">$100</button>
                        <button type="button" class="filter-btn" data-amount="250">$250</button>
                    </div>
                    <input class="form-input" type="number" id="donationAmount" name="amount" min="1" step="1" inputmode="numeric" placeholder="<?= is_rtl() ? 'أدخل مبلغًا آخر' : 'Or enter another amount' ?>">
                    <span class="form-hint"><?= is_rtl() ? 'يمكنك اختيار مبلغٍ سريع أو كتابة مبلغك الخاص.' : 'Pick a quick amount or type your own.' ?></span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="d-type"><?= is_rtl() ? 'نوع التبرّع' : 'Gift type' ?></label>
                        <select class="form-select" id="d-type" name="donation_type">
                            <option value="onetime"><?= is_rtl() ? 'تبرّع لمرّة واحدة' : 'One-time' ?></option>
                            <option value="monthly"><?= is_rtl() ? 'شهري' : 'Monthly' ?></option>
                            <option value="annual"><?= is_rtl() ? 'سنوي' : 'Annual' ?></option>
                            <option value="sponsorship"><?= is_rtl() ? 'كفالة طفل' : 'Sponsorship' ?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="d-directed"><?= is_rtl() ? 'وجهة التبرّع' : 'Direct my gift to' ?></label>
                        <select class="form-select" id="d-directed" name="directed_to">
                            <option value="greatest_need"><?= is_rtl() ? 'حيث تشتدّ الحاجة' : 'Greatest need' ?></option>
                            <option value="early_detection"><?= is_rtl() ? 'الكشف المبكر' : 'Early Detection' ?></option>
                            <option value="inclusive_education"><?= is_rtl() ? 'التعليم الدامج' : 'Inclusive Education' ?></option>
                            <option value="vocational"><?= is_rtl() ? 'التأهيل المهني' : 'Vocational' ?></option>
                            <option value="family_support"><?= is_rtl() ? 'دعم الأسرة' : 'Family Support' ?></option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="d-donor-type"><?= is_rtl() ? 'أتبرّع بصفتي' : 'I am giving as' ?></label>
                    <select class="form-select" id="d-donor-type" name="donor_type">
                        <option value="individual"><?= is_rtl() ? 'فرد' : 'Individual' ?></option>
                        <option value="corporate"><?= is_rtl() ? 'شركة' : 'Corporate' ?></option>
                        <option value="nonprofit"><?= is_rtl() ? 'منظّمة غير ربحية' : 'NGO' ?></option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="d-message"><?= is_rtl() ? 'رسالة (اختياري)' : 'Message (optional)' ?></label>
                    <textarea class="form-textarea" id="d-message" name="message" rows="3"></textarea>
                </div>

                <label class="form-check">
                    <input type="checkbox" name="anonymous" value="1">
                    <span><?= is_rtl() ? 'أرغب أن يبقى تبرّعي مجهول الاسم.' : 'I would like my gift to remain anonymous.' ?></span>
                </label>
                <label class="form-check">
                    <input type="checkbox" name="newsletter" value="1">
                    <span><?= is_rtl() ? 'اشتركني في النشرة لأتابع أثر تبرّعي.' : 'Subscribe me to the newsletter to follow the impact of my gift.' ?></span>
                </label>

                <button type="submit" class="btn btn--flame btn--lg form-submit"><?= is_rtl() ? 'أكمل تبرّعي' : 'Complete my gift' ?> <span class="btn__arrow">&rarr;</span></button>
            </form>
        </div>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'طرقٌ أخرى للعطاء' : 'Other ways to give' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'لكلٍّ منّا طريقته في النهوض بالطفل.' : 'There is a way for everyone to help a child rise.' ?></h2>
        </div>
        <div class="card-grid card-grid--4 fade-up">
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'العطاء الشهري' : 'Monthly giving' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'تبرّعٌ بسيطٌ كل شهر يمنح طفلًا استمراريةً يعتمد عليها علاجه.' : 'A small gift each month gives a child the continuity their therapy depends on.' ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 14c1.5-1.5 3-3.3 3-5.5A4.5 4.5 0 0 0 12 5 4.5 4.5 0 0 0 2 8.5C2 10.7 3.5 12.5 5 14l7 7z"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'كفالة طفل' : 'Child sponsorship' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'تبنَّ رحلة طفلٍ بعينه، وتابع تقدّمه خطوةً بخطوة.' : 'Adopt the journey of one child and follow their progress, step by step.' ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-3"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'شراكة مؤسسية' : 'Corporate partnership' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'لنبنِ معًا برنامجًا يحمل بصمة شركتك في خدمة الأطفال.' : 'Let&rsquo;s build a programme together that carries your company&rsquo;s mark in serving children.' ?></p>
            </div>
            <div class="info-card">
                <div class="info-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg></div>
                <h3 class="info-card__title"><?= is_rtl() ? 'تبرّعات عينية' : 'In-kind support' ?></h3>
                <p class="info-card__desc"><?= is_rtl() ? 'أدواتٌ علاجية، تجهيزاتٌ، أو خبرةٌ مهنية — كلّها عطاءٌ ثمين.' : 'Therapy tools, equipment or professional expertise — every contribution counts.' ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'وعد الشفافية' : 'Our transparency promise' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'تعرف بالضبط <em>أين يذهب عطاؤك.</em>' : 'Know exactly <em>where your gift goes.</em>' ?></h2>
        </div>
        <div class="pillars pillars--light fade-up">
            <div class="pillar">
                <div class="pillar__num">01</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'تتبّعٌ دقيق' : 'Tracked carefully' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'كل تبرّعٍ يُسجَّل ويُوجَّه للوجهة التي اخترتها.' : 'Every gift is recorded and directed to the cause you chose.' ?></p>
            </div>
            <div class="pillar">
                <div class="pillar__num">02</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'تقاريرٌ منتظمة' : 'Regular reporting' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'نشاركك أثر عطائك بصدقٍ وبأرقامٍ واضحة.' : 'We share the impact of your gift honestly, with clear numbers.' ?></p>
            </div>
            <div class="pillar">
                <div class="pillar__num">03</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'كلفةٌ منخفضة' : 'Low overhead' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'نُبقي المصاريف الإدارية في حدّها الأدنى ليصل عطاؤك إلى الطفل.' : 'We keep administration lean so your gift reaches the child.' ?></p>
            </div>
            <div class="pillar">
                <div class="pillar__num">04</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'مساءلةٌ كاملة' : 'Full accountability' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'بابنا مفتوحٌ لأسئلتك، وحساباتنا متاحةٌ للمراجعة.' : 'Our door is open to your questions, and our books are open to review.' ?></p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
