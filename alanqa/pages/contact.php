<?php
/**
 * Al-Anqa Foundation — Contact page.
 */
require_once __DIR__ . '/../includes/db.php';

$PAGE_NAV   = 'contact';
$PAGE_TITLE = is_rtl() ? 'تواصل معنا' : 'Contact us';
$PAGE_DESC  = is_rtl()
    ? 'تواصل مع مؤسسة العنقاء في دمشق: زيارة، اتصال، بريد، أو رسالة عبر النموذج.'
    : 'Reach Al-Anqa Foundation in Damascus — visit, call, email, or send us a message.';

require __DIR__ . '/../includes/header.php';
?>

<section class="page-banner">
    <div class="container page-banner__inner">
        <nav class="breadcrumb">
            <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
            <span class="breadcrumb__sep">/</span>
            <a href="<?= url('pages/contact.php') ?>"><?= esc(t('nav_contact')) ?></a>
        </nav>
        <span class="page-banner__tag"><?= is_rtl() ? 'بابنا مفتوح' : 'Our door is open' ?></span>
        <h1 class="page-banner__title"><?= is_rtl() ? 'لنبدأ <em>المحادثة.</em>' : 'Let&rsquo;s start <em>the conversation.</em>' ?></h1>
        <p class="page-banner__desc">
            <?= is_rtl()
                ? 'سواء كنت أحد الوالدين تبحث عن دعمٍ لطفلك، أو متطوّعًا، أو شريكًا، أو متبرّعًا — يسعدنا أن نسمع منك. اختر الطريقة الأنسب لك.'
                : 'Whether you are a parent seeking support for your child, a volunteer, a partner or a donor — we would love to hear from you. Choose whichever way suits you best.' ?>
        </p>
    </div>
</section>

<section class="section section--cream">
    <div class="container">
        <div class="split">
            <div class="split__body">
                <span class="eyebrow"><?= is_rtl() ? 'كيف تصل إلينا' : 'How to reach us' ?></span>
                <h2 class="section__title"><?= is_rtl() ? 'نحن قريبون منك أكثر مما تظنّ.' : 'We are closer than you think.' ?></h2>
                <div class="contact-pillars">
                    <div class="contact-pillar">
                        <div class="contact-pillar__icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div class="contact-pillar__label"><?= is_rtl() ? 'زورونا' : 'Visit us' ?></div>
                        <div class="contact-pillar__value"><?= esc(setting_ml('address', is_rtl() ? 'المهاجرين، جانب حديقة العفيف، دمشق، سوريا' : 'Al-Mohajeren, next to Al-Afif Park, Damascus, Syria')) ?></div>
                    </div>
                    <div class="contact-pillar">
                        <div class="contact-pillar__icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.5 2.8.6a2 2 0 0 1 1.7 2.1z"/></svg>
                        </div>
                        <div class="contact-pillar__label"><?= is_rtl() ? 'اتصلوا بنا' : 'Call us' ?></div>
                        <div class="contact-pillar__value"><a href="tel:<?= esc(setting('phone', '0981024107')) ?>" dir="ltr"><?= esc(setting('phone', '0981024107')) ?></a></div>
                    </div>
                    <div class="contact-pillar">
                        <div class="contact-pillar__icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                        </div>
                        <div class="contact-pillar__label"><?= is_rtl() ? 'راسلونا' : 'Email us' ?></div>
                        <div class="contact-pillar__value"><a href="mailto:<?= esc(setting('email', 'info@alankaa.net')) ?>"><?= esc(setting('email', 'info@alankaa.net')) ?></a></div>
                    </div>
                    <div class="contact-pillar">
                        <div class="contact-pillar__icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        </div>
                        <div class="contact-pillar__label"><?= is_rtl() ? 'ساعات العمل' : 'Opening hours' ?></div>
                        <div class="contact-pillar__value"><?= esc(t('hours_value')) ?></div>
                    </div>
                </div>
            </div>

            <div class="split__body">
                <div class="form-card">
                    <span class="eyebrow"><?= is_rtl() ? 'أرسل رسالة' : 'Send a message' ?></span>
                    <h2 class="section__title"><?= is_rtl() ? 'اكتب لنا، ونردّ عليك.' : 'Write to us, and we will reply.' ?></h2>
                    <?= render_flash() ?>
                    <form action="<?= url('api/contact.php') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="c-name"><?= is_rtl() ? 'الاسم' : 'Full name' ?> <span class="req">*</span></label>
                                <input class="form-input" type="text" id="c-name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="c-phone"><?= is_rtl() ? 'رقم الهاتف' : 'Phone' ?></label>
                                <input class="form-input" type="tel" id="c-phone" name="phone" dir="ltr">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="c-email"><?= is_rtl() ? 'البريد الإلكتروني' : 'Email' ?> <span class="req">*</span></label>
                                <input class="form-input" type="email" id="c-email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="c-category"><?= is_rtl() ? 'نوع الطلب' : 'Topic' ?></label>
                                <select class="form-select" id="c-category" name="category">
                                    <option value="general"><?= is_rtl() ? 'استفسار عام' : 'General' ?></option>
                                    <option value="visit"><?= is_rtl() ? 'حجز زيارة' : 'Booking a visit' ?></option>
                                    <option value="volunteering"><?= is_rtl() ? 'تطوّع' : 'Volunteering' ?></option>
                                    <option value="partnership"><?= is_rtl() ? 'شراكة' : 'Partnership' ?></option>
                                    <option value="donation"><?= is_rtl() ? 'تبرّع' : 'Donation' ?></option>
                                    <option value="other"><?= is_rtl() ? 'أخرى' : 'Other' ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="c-subject"><?= is_rtl() ? 'الموضوع' : 'Subject' ?></label>
                            <input class="form-input" type="text" id="c-subject" name="subject">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="c-message"><?= is_rtl() ? 'رسالتك' : 'Your message' ?> <span class="req">*</span></label>
                            <textarea class="form-textarea" id="c-message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn--flame btn--lg form-submit"><?= is_rtl() ? 'إرسال الرسالة' : 'Send message' ?> <span class="btn__arrow">&rarr;</span></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--cream-2">
    <div class="container">
        <div class="section__head fade-up">
            <span class="eyebrow"><?= is_rtl() ? 'أسئلة شائعة' : 'Frequently asked' ?></span>
            <h2 class="section__title"><?= is_rtl() ? 'إجاباتٌ سريعة قبل أن تتواصل.' : 'Quick answers before you reach out.' ?></h2>
        </div>
        <div class="fade-up">
            <div class="faq-item">
                <div class="faq-item__q"><?= is_rtl() ? 'ما الخدمات التي تقدّمونها؟' : 'What services do you offer?' ?></div>
                <div class="faq-item__a">
                    <?= is_rtl()
                        ? 'نقدّم التقييم والتشخيص المبكر، والعلاج (النطق، والوظيفي، والطبيعي، والسلوكي)، والتعليم الدامج، والتأهيل المهني، إضافةً إلى برامج لتمكين الأسرة. نصمّم لكل طفلٍ خطّةً فرديةً تجمع هذه الخدمات حسب حاجته.'
                        : 'We provide early assessment and diagnosis, therapy (speech, occupational, physical and behavioural), inclusive education, vocational training, and family-empowerment programmes. For each child we design an individual plan that combines these services around their needs.' ?>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-item__q"><?= is_rtl() ? 'ما الفئات العمرية التي تخدمونها؟' : 'What ages do you serve?' ?></div>
                <div class="faq-item__a">
                    <?= is_rtl()
                        ? 'نعمل مع الأطفال واليافعين من الولادة وحتى سنّ الثامنة عشرة. كلّما كان التدخّل أبكر، كان أثره أعمق — لذا نشجّع الأهل على التواصل عند أول علامةٍ مقلقة.'
                        : 'We work with children and young people from birth up to eighteen. The earlier the intervention, the deeper its impact — so we encourage families to reach out at the first sign of concern.' ?>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-item__q"><?= is_rtl() ? 'هل هناك رسوم على الخدمات؟' : 'Is there a fee for your services?' ?></div>
                <div class="faq-item__a">
                    <?= is_rtl()
                        ? 'لا نريد أن تكون الكلفة عائقًا أمام أي طفل. نعتمد نظامًا مرنًا يراعي ظروف كل أسرة، ونوفّر دعمًا مجانيًا أو مدعومًا للحالات الأكثر حاجة بفضل المتبرّعين والشركاء.'
                        : 'We never want cost to stand between a child and the help they need. We use a flexible model that takes each family&rsquo;s circumstances into account, and — thanks to our donors and partners — we offer free or subsidised support for those who need it most.' ?>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-item__q"><?= is_rtl() ? 'كيف نبدأ؟' : 'How do we get started?' ?></div>
                <div class="faq-item__a">
                    <?= is_rtl()
                        ? 'ابدأ بحجز زيارة تقييم عبر صفحة الحجز، أو اتصل بنا مباشرةً. سنستمع إليك، ونلتقي بطفلك، ونرسم معًا الخطوة الأولى في رحلته.'
                        : 'Start by booking an assessment visit through our booking page, or simply call us. We will listen, meet your child, and map out the first step of their journey together.' ?>
                    <a href="<?= url('pages/book.php') ?>"><?= is_rtl() ? 'احجز زيارة' : 'Book a visit' ?> &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container cta-banner__inner fade-up">
        <h2 class="cta-banner__title"><?= is_rtl() ? 'جاهزون <em>لمساعدة طفلك.</em>' : 'Ready to <em>help your child.</em>' ?></h2>
        <p class="cta-banner__desc"><?= is_rtl() ? 'احجز زيارة تقييم، وابدأ الرحلة معنا اليوم.' : 'Book an assessment visit and begin the journey with us today.' ?></p>
        <div class="cta-banner__actions">
            <a href="<?= url('pages/book.php') ?>" class="btn btn--flame btn--lg"><?= is_rtl() ? 'احجز زيارة' : 'Book a visit' ?> <span class="btn__arrow">&rarr;</span></a>
            <a href="<?= url('pages/donate.php') ?>" class="btn btn--ghost-light btn--lg"><?= esc(t('btn_donate')) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
