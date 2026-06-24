<?php
/**
 * Shared footer + newsletter strip + social. Include at the bottom of every
 * public page. Expects includes/db.php already loaded (it is, via header.php).
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/phoenix.php';

$fb     = setting('facebook', 'https://www.facebook.com/p/%D9%85%D8%A4%D8%B3%D8%B3%D8%A9-%D8%A7%D9%84%D8%B9%D9%86%D9%82%D8%A7%D8%A1-%D9%84%D9%84%D8%AA%D8%B9%D9%84%D9%8A%D9%85-%D9%88%D8%A7%D9%84%D8%AA%D9%86%D9%85%D9%8A%D8%A9-100092361827157/');
$phone  = setting('phone', '0981024107');
$email  = setting('email', 'info@alankaa.net');
$addr   = setting_ml('address', is_rtl() ? 'المهاجرين، جانب حديقة العفيف، دمشق، سوريا' : 'Al-Mohajeren, next to Al-Afif Park, Damascus, Syria');
$year   = date('Y');
?>
</main><!-- /.site-main -->

<!-- Newsletter strip -->
<section class="news-strip">
    <div class="container news-strip__inner">
        <div class="news-strip__text">
            <h3 class="news-strip__title"><?= esc(t('footer_newsletter')) ?></h3>
            <p class="news-strip__desc"><?= esc(t('footer_news_desc')) ?></p>
        </div>
        <form class="news-strip__form" action="<?= url('api/newsletter.php') ?>" method="post">
            <?= csrf_field() ?>
            <input type="email" name="email" required placeholder="<?= esc(t('footer_news_ph')) ?>" class="news-strip__input" aria-label="<?= esc(t('f_email')) ?>">
            <button type="submit" class="btn btn--flame"><?= esc(t('footer_subscribe')) ?></button>
        </form>
    </div>
</section>

<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__col footer__col--brand">
            <div class="footer__logo"><?= brand_logo('logo-full') ?></div>
            <p class="footer__about"><?= esc(t('footer_about')) ?></p>
            <p class="footer__established"><?= esc(t('footer_established')) ?></p>
        </div>

        <div class="footer__col">
            <h4 class="footer__heading"><?= esc(t('footer_explore')) ?></h4>
            <ul class="footer__links">
                <li><a href="<?= url('pages/about.php') ?>"><?= esc(t('nav_about')) ?></a></li>
                <li><a href="<?= url('pages/programs.php') ?>"><?= esc(t('nav_programs')) ?></a></li>
                <li><a href="<?= url('pages/work.php') ?>"><?= esc(t('nav_work')) ?></a></li>
                <li><a href="<?= url('pages/stories.php') ?>"><?= esc(t('nav_stories')) ?></a></li>
                <li><a href="<?= url('pages/gallery.php') ?>"><?= esc(t('nav_gallery')) ?></a></li>
                <li><a href="<?= url('pages/partners.php') ?>"><?= esc(t('nav_partners')) ?></a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4 class="footer__heading"><?= esc(t('footer_getinvolved')) ?></h4>
            <ul class="footer__links">
                <li><a href="<?= url('pages/donate.php') ?>"><?= esc(t('nav_donate')) ?></a></li>
                <li><a href="<?= url('pages/volunteer.php') ?>"><?= esc(t('nav_volunteer')) ?></a></li>
                <li><a href="<?= url('pages/book.php') ?>"><?= esc(t('nav_book')) ?></a></li>
                <li><a href="<?= url('pages/contact.php') ?>"><?= esc(t('nav_contact')) ?></a></li>
                <li><a href="<?= url('user/login.php') ?>"><?= esc(t('nav_portal')) ?></a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4 class="footer__heading"><?= esc(t('footer_contact')) ?></h4>
            <ul class="footer__contact">
                <li><span class="footer__contact-label"><?= esc(t('label_visit')) ?></span><?= esc($addr) ?></li>
                <li><span class="footer__contact-label"><?= esc(t('label_call')) ?></span><a href="tel:<?= esc($phone) ?>" dir="ltr"><?= esc($phone) ?></a></li>
                <li><span class="footer__contact-label"><?= esc(t('label_email')) ?></span><a href="mailto:<?= esc($email) ?>"><?= esc($email) ?></a></li>
                <li><span class="footer__contact-label"><?= esc(t('label_hours')) ?></span><?= esc(t('hours_value')) ?></li>
            </ul>
            <div class="footer__social">
                <span><?= esc(t('footer_follow')) ?>:</span>
                <a href="<?= esc($fb) ?>" target="_blank" rel="noopener" aria-label="Facebook" class="footer__social-link">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.2c-1.2 0-1.6.8-1.6 1.5V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg>
                </a>
            </div>
        </div>
    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>&copy; <?= esc($year) ?> <?= esc(t('foundation_en')) ?>. <?= esc(t('footer_rights')) ?></p>
            <p class="footer__bottom-links">
                <a href="<?= url('pages/contact.php') ?>"><?= esc(t('nav_contact')) ?></a>
                <span aria-hidden="true">·</span>
                <a href="<?= url('admin/login.php') ?>">Admin</a>
            </p>
        </div>
    </div>
</footer>

<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
