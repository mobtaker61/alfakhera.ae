<?php
/**
 * ALJAWDA ALFAKHERA - Internationalization (i18n) Engine
 * Supports: English (EN), German (DE), Arabic (AR), Persian (FA)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Supported languages
$supported_languages = ['en', 'de', 'ar', 'fa'];
$default_language = 'en';

// Determine active language
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_languages)) {
    $current_lang = $_GET['lang'];
    $_SESSION['lang'] = $current_lang;
    setcookie('site_lang', $current_lang, time() + (86400 * 30), "/");
} elseif (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $supported_languages)) {
    $current_lang = $_SESSION['lang'];
} elseif (isset($_COOKIE['site_lang']) && in_array($_COOKIE['site_lang'], $supported_languages)) {
    $current_lang = $_COOKIE['site_lang'];
    $_SESSION['lang'] = $current_lang;
} else {
    $current_lang = $default_language;
}

// Load language dictionary
$lang_file = __DIR__ . '/../languages/' . $current_lang . '.php';
$lang_strings = file_exists($lang_file) ? require $lang_file : [];

// Fallback to English dictionary for any missing keys
if ($current_lang !== 'en') {
    $en_file = __DIR__ . '/../languages/en.php';
    $en_strings = file_exists($en_file) ? require $en_file : [];
    $lang_strings = array_merge($en_strings, $lang_strings);
}

/**
 * Translate a key with optional fallback default
 */
function __($key, $default = '') {
    global $lang_strings;
    if (isset($lang_strings[$key]) && !empty($lang_strings[$key])) {
        return $lang_strings[$key];
    }
    return !empty($default) ? $default : $key;
}

/**
 * Get current language code
 */
function current_lang() {
    global $current_lang;
    return $current_lang;
}

/**
 * Check if the current language is RTL (Arabic or Persian)
 */
function is_rtl() {
    global $current_lang;
    return in_array($current_lang, ['ar', 'fa']);
}

/**
 * Build URL for switching language while preserving current query parameters
 */
function lang_url($lang) {
    $params = $_GET;
    $params['lang'] = $lang;
    $script = basename($_SERVER['PHP_SELF']);
    return $script . '?' . http_build_query($params);
}
