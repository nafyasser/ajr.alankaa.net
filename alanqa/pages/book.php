<?php
/**
 * Al-Anqa Foundation — Book a visit / assessment (4-step wizard).
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = '';
$PAGE_TITLE = is_rtl() ? 'احجز زيارة' : 'Book a visit';
$PAGE_DESC  = is_rtl()
    ? 'احجز زيارة تقييم لطفلك في مؤسسة العنقاء بدمشق عبر خطواتٍ بسيطة.'
    : 'Book an assessment visit for your child at Al-Anqa Foundation in Damascus, in a few simple steps.';

$services = is_rtl() ? [
    ['التقييم والتشخيص المبكر', 'تقييمٌ شاملٌ يحدّد احتياجات طفلك ويرسم نقطة البداية المناسبة.'],
    ['علاج النطق واللغة', 'جلساتٌ لتنمية التواصل والكلام والفهم لدى طفلك.'],
    ['العلاج الوظيفي', 'تطوير المهارات الحركية الدقيقة والاستقلالية في الحياة اليومية.'],
    ['العلاج الطبيعي', 'تحسين الحركة والتوازن والقوة العضلية عبر برنامجٍ فردي.'],
    ['التعليم الدامج', 'دعمٌ تعليميٌّ يهيّئ طفلك للنجاح في بيئةٍ مدرسية دامجة.'],
    ['دعم وتمكين الأسرة', 'إرشادٌ وتدريبٌ للأهل ليكونوا الشريك الأقوى في رحلة طفلهم.'],
] : [
    ['Early assessment & diagnosis', 'A thorough assessment that identifies your child&rsquo;s needs and sets the right starting point.'],
    ['Speech & language therapy', 'Sessions to build your child&rsquo;s communication, speech and understanding.'],
    ['Occupational therapy', 'Developing fine-motor skills and independence in daily life.'],
    ['Physical therapy', 'Improving movement, balance and strength through an individual programme.'],
    ['Inclusive education', 'Educational support that prepares your child to thrive in an inclusive school.'],
    ['Family support & empowerment', 'Guidance and training for parents to become the strongest partner in their child&rsquo;s journey.'],
];

$slots = [
    ['09:00', is_rtl() ? '9:00 ص' : '9:00 AM', false],
    ['10:00', is_rtl() ? '10:00 ص' : '10:00 AM', false],
    ['11:00', is_rtl() ? '11:00 ص' : '11:00 AM', true],
    ['12:00', is_rtl() ? '12:00 م' : '12:00 PM', false],
    ['13:00', is_rtl() ? '1:00 م' : '1:00 PM', false],
    ['14:00', is_rtl() ? '2:00 م' : '2:00 PM', true],
    ['15:00', is_rtl() ? '3:00 م' : '3:00 PM', false],
    ['16:00', is_rtl() ? '4:00 م' : '4:00 PM', false],
];

require __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb">
            <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
            <span class="breadcrumb__sep">/</span>
            <a href="<?= url('pages/book.php') ?>"><?= is_rtl() ? 'احجز زيارة' : 'Book a visit' ?></a>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'لنبدأ الرحلة' : 'Let&rsquo;s begin the journey' ?></span>
        <h1 class="page-banner__title"><?= is_rtl() ? 'احجز <em>أول زيارة.</em>' : 'Book your <em>first visit.</em>' ?></h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'كل رحلةٍ تبدأ بخطوة. أخبرنا عن الخدمة التي تبحث عنها، واختر موعدًا، وسنتكفّل بالباقي. ستستغرق الخطوات أقل من دقيقتين.'
                : 'Every journey starts with a step. Tell us which service you need, pick a time, and we will take it from there. It takes less than two minutes.' ?>
        </p>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <?= render_flash() ?>
        <form id="bookingWizard" method="post" action="<?= url('api/book.php') ?>" data-msg-service="<?= is_rtl() ? 'يرجى اختيار خدمة' : 'Please choose a service' ?>">
            <?= csrf_field() ?>

            <div class="booking-progress">
                <div class="booking-progress__item is-active">
                    <span class="booking-progress__dot">1</span>
                    <span class="booking-progress__label"><?= is_rtl() ? 'الخدمة' : 'Service' ?></span>
                    <span class="booking-progress__line"></span>
                </div>
                <div class="booking-progress__item">
                    <span class="booking-progress__dot">2</span>
                    <span class="booking-progress__label"><?= is_rtl() ? 'الموعد' : 'Schedule' ?></span>
                    <span class="booking-progress__line"></span>
                </div>
                <div class="booking-progress__item">
                    <span class="booking-progress__dot">3</span>
                    <span class="booking-progress__label"><?= is_rtl() ? 'التفاصيل' : 'Details' ?></span>
                    <span class="booking-progress__line"></span>
                </div>
                <div class="booking-progress__item">
                    <span class="booking-progress__dot">4</span>
                    <span class="booking-progress__label"><?= is_rtl() ? 'التأكيد' : 'Confirm' ?></span>
                    <span class="booking-progress__line"></span>
                </div>
            </div>

            <!-- Step 1: Service -->
            <div class="booking-step is-active">
                <h2 class="section__title"><?= is_rtl() ? 'أيّ خدمةٍ تبحث عنها؟' : 'Which service are you looking for?' ?></h2>
                <div class="service-options">
                    <?php foreach ($services as $svc): ?>
                        <label class="service-option">
                            <input type="radio" name="service" value="<?= esc($svc[0]) ?>">
                            <span class="service-option__title"><?= $svc[0] ?></span>
                            <span class="service-option__desc"><?= $svc[1] ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="form-submit">
                    <button type="button" class="btn btn--flame btn--lg" data-next><?= is_rtl() ? 'التالي' : 'Next' ?> <span class="btn__arrow">&rarr;</span></button>
                </div>
            </div>

            <!-- Step 2: Schedule -->
            <div class="booking-step">
                <h2 class="section__title"><?= is_rtl() ? 'متى يناسبك؟' : 'When works for you?' ?></h2>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="b-date"><?= is_rtl() ? 'التاريخ المفضّل' : 'Preferred date' ?></label>
                        <input class="form-input" type="date" id="b-date" name="preferred_date">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="b-specialist"><?= is_rtl() ? 'تفضيل المختصّ' : 'Specialist preference' ?></label>
                        <select class="form-select" id="b-specialist" name="specialist_pref">
                            <option value="any"><?= is_rtl() ? 'أيّ مختصّ متاح' : 'Any available' ?></option>
                            <option value="female"><?= is_rtl() ? 'مختصّة (أنثى)' : 'Female specialist' ?></option>
                            <option value="male"><?= is_rtl() ? 'مختصّ (ذكر)' : 'Male specialist' ?></option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= is_rtl() ? 'الوقت المفضّل' : 'Preferred time' ?></label>
                    <div class="time-slots">
                        <?php foreach ($slots as $slot): ?>
                            <div class="time-slot<?= $slot[2] ? ' disabled' : '' ?>" data-time="<?= esc($slot[0]) ?>"><?= esc($slot[1]) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="bookingTime" name="preferred_time" value="">
                    <span class="form-hint"><?= is_rtl() ? 'المواعيد المعطّلة محجوزة بالكامل.' : 'Greyed-out slots are fully booked.' ?></span>
                </div>
                <div class="form-submit">
                    <button type="button" class="btn btn--ghost" data-prev><?= is_rtl() ? 'السابق' : 'Back' ?></button>
                    <button type="button" class="btn btn--flame btn--lg" data-next><?= is_rtl() ? 'التالي' : 'Next' ?> <span class="btn__arrow">&rarr;</span></button>
                </div>
            </div>

            <!-- Step 3: Details -->
            <div class="booking-step">
                <h2 class="section__title"><?= is_rtl() ? 'حدّثنا عن طفلك.' : 'Tell us about your child.' ?></h2>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="b-child-name"><?= is_rtl() ? 'اسم الطفل' : 'Child&rsquo;s name' ?> <span class="req">*</span></label>
                        <input class="form-input" type="text" id="b-child-name" name="child_name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="b-child-age"><?= is_rtl() ? 'عمر الطفل' : 'Child&rsquo;s age' ?> <span class="req">*</span></label>
                        <input class="form-input" type="number" id="b-child-age" name="child_age" min="0" max="18" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="b-relationship"><?= is_rtl() ? 'صلتك بالطفل' : 'Your relationship to the child' ?></label>
                    <select class="form-select" id="b-relationship" name="relationship">
                        <option value="parent"><?= is_rtl() ? 'أحد الوالدين' : 'Parent' ?></option>
                        <option value="guardian"><?= is_rtl() ? 'وليّ أمر' : 'Guardian' ?></option>
                        <option value="relative"><?= is_rtl() ? 'قريب' : 'Relative' ?></option>
                        <option value="professional"><?= is_rtl() ? 'مختصّ' : 'Professional' ?></option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="b-parent-name"><?= is_rtl() ? 'اسمك' : 'Your name' ?> <span class="req">*</span></label>
                        <input class="form-input" type="text" id="b-parent-name" name="parent_name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="b-parent-phone"><?= is_rtl() ? 'رقم هاتفك' : 'Your phone' ?> <span class="req">*</span></label>
                        <input class="form-input" type="tel" id="b-parent-phone" name="parent_phone" dir="ltr" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="b-parent-email"><?= is_rtl() ? 'بريدك الإلكتروني' : 'Your email' ?></label>
                    <input class="form-input" type="email" id="b-parent-email" name="parent_email">
                </div>
                <div class="form-group">
                    <label class="form-label" for="b-notes"><?= is_rtl() ? 'ملاحظات إضافية' : 'Additional notes' ?></label>
                    <textarea class="form-textarea" id="b-notes" name="notes" rows="4" placeholder="<?= is_rtl() ? 'أيّ معلوماتٍ تساعدنا على الاستعداد لزيارتكم.' : 'Anything that helps us prepare for your visit.' ?>"></textarea>
                </div>
                <div class="form-submit">
                    <button type="button" class="btn btn--ghost" data-prev><?= is_rtl() ? 'السابق' : 'Back' ?></button>
                    <button type="button" class="btn btn--flame btn--lg" data-next><?= is_rtl() ? 'مراجعة وتأكيد' : 'Review & confirm' ?> <span class="btn__arrow">&rarr;</span></button>
                </div>
            </div>

            <!-- Step 4: Confirm -->
            <div class="booking-step">
                <div class="booking-success">
                    <div class="booking-success__icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/></svg>
                    </div>
                    <h2 class="section__title"><?= is_rtl() ? 'خطوةٌ أخيرة — أكّد طلبك.' : 'One last step — confirm your request.' ?></h2>
                    <p class="section__desc">
                        <?= is_rtl()
                            ? 'بمجرّد إرسال الطلب، سيتواصل فريقنا معك هاتفيًا لتثبيت الموعد والإجابة عن أيّ سؤال. لا يُحجَز الموعد نهائيًا إلا بعد تأكيدنا.'
                            : 'Once you submit, our team will call you to confirm the appointment and answer any questions. Your slot is only finalised after we confirm it with you.' ?>
                    </p>
                    <div class="form-submit">
                        <button type="button" class="btn btn--ghost" data-prev><?= is_rtl() ? 'السابق' : 'Back' ?></button>
                        <button type="submit" class="btn btn--flame btn--lg"><?= is_rtl() ? 'أكّد الحجز' : 'Confirm booking' ?> <span class="btn__arrow">&rarr;</span></button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'ما الذي تتوقّعه' : 'What to expect' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'زيارةٌ <em>تطمئنّك وتُنير الطريق.</em>' : 'A visit that <em>reassures and lights the way.</em>' ?></h2>
        </div>
        <div class="pillars pillars--light fade-up">
            <div class="pillar">
                <div class="pillar__num">01</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'استقبالٌ دافئ' : 'A warm welcome' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'نستقبلك أنت وطفلك في بيئةٍ هادئةٍ وآمنة، بلا أحكامٍ مسبقة.' : 'We welcome you and your child into a calm, safe space, free of judgement.' ?></p>
            </div>
            <div class="pillar">
                <div class="pillar__num">02</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'إنصاتٌ حقيقي' : 'Real listening' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'نبدأ بالاستماع إلى قصّتك وملاحظاتك، فأنت أعرف الناس بطفلك.' : 'We start by listening to your story and observations — no one knows your child like you do.' ?></p>
            </div>
            <div class="pillar">
                <div class="pillar__num">03</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'تقييمٌ لطيف' : 'A gentle assessment' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'يلتقي مختصّونا بطفلك بأسلوبٍ مرحٍ يكشف قدراته دون ضغط.' : 'Our specialists meet your child playfully, revealing strengths without pressure.' ?></p>
            </div>
            <div class="pillar">
                <div class="pillar__num">04</div>
                <h3 class="pillar__title"><?= is_rtl() ? 'خطّةٌ واضحة' : 'A clear plan' ?></h3>
                <p class="pillar__desc"><?= is_rtl() ? 'تغادر ولديك خطوةٌ تاليةٌ واضحة، لا مجرّد أوراق.' : 'You leave with a clear next step — not just paperwork.' ?></p>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
