<?php
/**
 * Al-Anqa Foundation — Database connection + shared helper functions.
 *
 * Every page includes this file (directly or via header.php). It boots the
 * session, opens a single PDO connection, and exposes the helper functions
 * the whole site relies on: esc(), ml(), t(), url(), csrf_field(), etc.
 */

require_once __DIR__ . '/config.php';

// ----------------------------------------------------------------------------
// Session — started once, shared by public site, admin and family portal.
// ----------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ----------------------------------------------------------------------------
// PDO connection (singleton)
// ----------------------------------------------------------------------------
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            http_response_code(500);
            die('Database connection failed: ' . esc($e->getMessage()));
        }
        http_response_code(500);
        die('The site is temporarily unavailable. Please try again later.');
    }
    return $pdo;
}

/**
 * Convenience: run a prepared query and return the statement.
 */
function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// ----------------------------------------------------------------------------
// Output escaping
// ----------------------------------------------------------------------------
function esc($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
// Short alias
function e($value): string
{
    return esc($value);
}

// ----------------------------------------------------------------------------
// Language / internationalisation
// ----------------------------------------------------------------------------
function current_lang(): string
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }
    // 1. explicit toggle via query string
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'], true)) {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
        setcookie('lang', $lang, time() + 31536000, '/'); // 1 year
        return $lang;
    }
    // 2. session
    if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['en', 'ar'], true)) {
        return $lang = $_SESSION['lang'];
    }
    // 3. cookie
    if (isset($_COOKIE['lang']) && in_array($_COOKIE['lang'], ['en', 'ar'], true)) {
        return $lang = $_SESSION['lang'] = $_COOKIE['lang'];
    }
    // 4. default
    return $lang = DEFAULT_LANG;
}

function is_rtl(): bool
{
    return current_lang() === 'ar';
}

function dir_attr(): string
{
    return is_rtl() ? 'rtl' : 'ltr';
}

/**
 * Pick the right localized column from a DB row.
 * ml($story, 'title') returns $story['title_ar'] or $story['title_en'].
 * Falls back to English when the localized value is empty.
 */
function ml($row, string $field): string
{
    $lang = current_lang();
    $key  = $field . '_' . $lang;
    if (is_array($row) && isset($row[$key]) && $row[$key] !== '' && $row[$key] !== null) {
        return (string)$row[$key];
    }
    $fallback = $field . '_en';
    return is_array($row) && isset($row[$fallback]) ? (string)$row[$fallback] : '';
}

/**
 * UI translation string lookup. Strings live in includes/strings.php.
 */
function t(string $key): string
{
    static $strings = null;
    if ($strings === null) {
        $strings = require __DIR__ . '/strings.php';
    }
    $lang = current_lang();
    if (isset($strings[$key][$lang])) {
        return $strings[$key][$lang];
    }
    if (isset($strings[$key]['en'])) {
        return $strings[$key]['en'];
    }
    return $key;
}

// ----------------------------------------------------------------------------
// URL helpers
// ----------------------------------------------------------------------------
/**
 * Build an absolute-from-root URL honouring BASE_URL and preserving language.
 * url('pages/about.php') => '/about'-ish path with ?lang preserved when AR.
 */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    $full = BASE_URL . '/' . $path;
    // Preserve a non-default language across navigation.
    if (current_lang() !== DEFAULT_LANG) {
        $sep = (strpos($full, '?') === false) ? '?' : '&';
        $full .= $sep . 'lang=' . current_lang();
    }
    return $full;
}

/** Asset URL (never needs language). */
function asset(string $path): string
{
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    // Allow full paths or relative ones.
    if (preg_match('#^https?://#', $path)) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . url($path));
    }
    exit;
}

// ----------------------------------------------------------------------------
// CSRF protection
// ----------------------------------------------------------------------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . esc(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Abort a request when CSRF verification fails. */
function require_csrf(): void
{
    if (!verify_csrf()) {
        http_response_code(400);
        flash('error', t('flash_error'));
        $back = $_SERVER['HTTP_REFERER'] ?? url('index.php');
        header('Location: ' . $back);
        exit;
    }
}

// ----------------------------------------------------------------------------
// Flash messages (one-shot session messages)
// ----------------------------------------------------------------------------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    if (isset($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

function render_flash(): string
{
    $out = '';
    foreach (['success', 'error'] as $type) {
        $msg = get_flash($type);
        if ($msg !== null) {
            $cls = $type === 'success' ? 'flash--success' : 'flash--error';
            $out .= '<div class="flash ' . $cls . '">' . esc($msg) . '</div>';
        }
    }
    return $out;
}

// ----------------------------------------------------------------------------
// Site settings (key/value table, cached per-request)
// ----------------------------------------------------------------------------
function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db()->query('SELECT key_name, value FROM settings') as $row) {
                $cache[$row['key_name']] = $row['value'];
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }
    return $cache[$key] ?? $default;
}

/** Localized setting: setting_ml('site_name') reads site_name_en / site_name_ar. */
function setting_ml(string $base, string $default = ''): string
{
    $val = setting($base . '_' . current_lang());
    if ($val === '') {
        $val = setting($base . '_en');
    }
    return $val !== '' ? $val : $default;
}

// ----------------------------------------------------------------------------
// Auth helpers — admin
// ----------------------------------------------------------------------------
function admin_user(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function is_admin(): bool
{
    return isset($_SESSION['admin']);
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('admin/login.php');
    }
}

// ----------------------------------------------------------------------------
// Auth helpers — family portal
// ----------------------------------------------------------------------------
function family_user(): ?array
{
    return $_SESSION['family'] ?? null;
}

function is_family(): bool
{
    return isset($_SESSION['family']);
}

function require_family(): void
{
    if (!is_family()) {
        redirect('user/login.php');
    }
}

// ----------------------------------------------------------------------------
// Small formatting helpers
// ----------------------------------------------------------------------------
function format_date($date): string
{
    if (!$date) {
        return '';
    }
    $ts = is_numeric($date) ? (int)$date : strtotime($date);
    if (!$ts) {
        return '';
    }
    return date('M j, Y', $ts);
}

/** Truncate plain text to a word limit, adding an ellipsis. */
function excerpt_text(string $text, int $words = 30): string
{
    $text = trim(strip_tags($text));
    $parts = preg_split('/\s+/', $text);
    if (count($parts) <= $words) {
        return $text;
    }
    return implode(' ', array_slice($parts, 0, $words)) . '…';
}

/**
 * A deterministic gradient pair from a string seed — used for the placeholder
 * "image" cards (stories, gallery, projects) before real photos exist.
 */
function gradient_for(string $seed): string
{
    $palettes = [
        ['#f97316', '#dc2626'],
        ['#f59e0b', '#ea580c'],
        ['#16a34a', '#0d9488'],
        ['#0d9488', '#0a0e1a'],
        ['#dc2626', '#7c1d6f'],
        ['#ea580c', '#f59e0b'],
        ['#0a0e1a', '#131826'],
    ];
    $idx = abs(crc32($seed)) % count($palettes);
    [$a, $b] = $palettes[$idx];
    return "linear-gradient(135deg, $a, $b)";
}

/** Map a story/project category to a human label (localized). */
function category_label(string $cat): string
{
    $key = 'cat_' . $cat;
    $label = t($key);
    return $label === $key ? ucfirst($cat) : $label;
}
