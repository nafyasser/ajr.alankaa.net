<?php
/**
 * Shared <head> + top navigation. Include at the top of every public page.
 *
 * Before including, a page MAY set:
 *   $PAGE_TITLE   — string, appended before the site name in <title>
 *   $PAGE_DESC    — string, meta description
 *   $PAGE_NAV     — string, key of the active nav item (home/about/programs/…)
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/phoenix.php';

$lang   = current_lang();
$rtl    = is_rtl();
$navKey = $PAGE_NAV ?? '';
$title  = isset($PAGE_TITLE) && $PAGE_TITLE !== ''
    ? $PAGE_TITLE . ' · ' . t('foundation_short')
    : t('foundation_en');
$desc   = $PAGE_DESC ?? t('footer_about');

// The toggle link: same page, opposite language.
$toggleLang = $rtl ? 'en' : 'ar';
$qs = $_GET;
$qs['lang'] = $toggleLang;
$toggleHref = strtok($_SERVER['REQUEST_URI'], '?') . '?' . http_build_query($qs);

// Primary nav definition.
$nav = [
    'about'    => ['pages/about.php',    t('nav_about')],
    'programs' => ['pages/programs.php', t('nav_programs')],
    'work'     => ['pages/work.php',     t('nav_work')],
    'stories'  => ['pages/stories.php',  t('nav_stories')],
    'gallery'  => ['pages/gallery.php',  t('nav_gallery')],
    'partners' => ['pages/partners.php', t('nav_partners')],
    'contact'  => ['pages/contact.php',  t('nav_contact')],
];
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>" dir="<?= dir_attr() ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <meta name="description" content="<?= esc($desc) ?>">
    <meta property="og:title" content="<?= esc($title) ?>">
    <meta property="og:description" content="<?= esc($desc) ?>">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/png" href="<?= asset('images/favicon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT@9..144,300..800,0..100&family=Inter:wght@300;400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="lang-<?= esc($lang) ?>" data-lang="<?= esc($lang) ?>">

<div class="scroll-progress" id="scrollProgress"></div>

<header class="nav" id="nav">
    <div class="container nav__inner">
        <a class="nav__brand" href="<?= url('index.php') ?>" aria-label="<?= esc(t('foundation_short')) ?>">
            <?= brand_logo('logo') ?>
            <span class="nav__brand-text">
                <span class="nav__brand-name"><?= esc(t('foundation_short')) ?></span>
                <span class="nav__brand-tag"><?= esc(t('tagline')) ?></span>
            </span>
        </a>

        <nav class="nav__links" aria-label="Primary">
            <?php foreach ($nav as $key => [$path, $label]): ?>
                <a href="<?= url($path) ?>" class="nav__link<?= $navKey === $key ? ' is-active' : '' ?>"><?= esc($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="nav__actions">
            <a href="<?= esc($toggleHref) ?>" class="nav__lang" aria-label="Switch language"><?= esc(t('lang_toggle')) ?></a>
            <a href="<?= url('pages/donate.php') ?>" class="btn btn--flame btn--sm nav__donate"><?= esc(t('btn_donate')) ?></a>
            <button class="nav__burger" id="navBurger" aria-label="<?= esc(t('menu')) ?>" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<!-- Slide-in mobile menu -->
<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <div class="mobile-menu__head">
        <span class="mobile-menu__title"><?= esc(t('foundation_short')) ?></span>
        <button class="mobile-menu__close" id="mobileClose" aria-label="<?= esc(t('close')) ?>">&times;</button>
    </div>
    <nav class="mobile-menu__links">
        <a href="<?= url('index.php') ?>"><?= esc(t('nav_home')) ?></a>
        <?php foreach ($nav as $key => [$path, $label]): ?>
            <a href="<?= url($path) ?>"><?= esc($label) ?></a>
        <?php endforeach; ?>
        <a href="<?= url('pages/book.php') ?>"><?= esc(t('nav_book')) ?></a>
        <a href="<?= url('pages/volunteer.php') ?>"><?= esc(t('nav_volunteer')) ?></a>
        <a href="<?= url('user/login.php') ?>"><?= esc(t('nav_portal')) ?></a>
    </nav>
    <div class="mobile-menu__foot">
        <a href="<?= esc($toggleHref) ?>" class="btn btn--ghost btn--sm"><?= esc(t('lang_toggle')) ?></a>
        <a href="<?= url('pages/donate.php') ?>" class="btn btn--flame btn--sm"><?= esc(t('btn_donate')) ?></a>
    </div>
</div>
<div class="mobile-overlay" id="mobileOverlay"></div>

<main class="site-main">
<?= render_flash() ?>
