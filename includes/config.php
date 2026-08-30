<?php
/**
 * ALJAWDA ALFAKHERA - Configuration & Global Helpers
 */

require_once __DIR__ . '/i18n.php';

// Path to dynamic JSON configuration
$config_file = __DIR__ . '/../data/site_config.json';
$site_config = [];

if (file_exists($config_file)) {
    $raw_json = file_get_contents($config_file);
    $site_config = json_decode($raw_json, true) ?: [];
}

// Site Global Dynamic Metadata with Fallbacks
define('SITE_NAME', $site_config['site_name'] ?? 'ALJAWDA ALFAKHERA FOR MARKETING & PR L.L.C.');
define('SITE_TAGLINE', $site_config['site_tagline'] ?? 'International Procurement, Export & Supply Chain Solutions');
define('SITE_MOTTO', $site_config['site_motto'] ?? 'From Factory to Final Destination');
define('SITE_MESSAGE', $site_config['site_message'] ?? 'One Partner - One Contact - One Complete Supply Chain Solution');
define('SITE_EMAIL', $site_config['site_email'] ?? 'farhad@alfakhera.ae');
define('SITE_PHONE', $site_config['site_phone'] ?? '+971 52 145 2127');
define('SITE_WHATSAPP', $site_config['site_whatsapp'] ?? '+971 50 100 1954');
define('SITE_WHATSAPP_RAW', preg_replace('/[^0-9]/', '', SITE_WHATSAPP));
define('SITE_ADDRESS', $site_config['site_address'] ?? 'Office 908, Floor 9, Elite Business Bay Residence (Elite 2), Downtown Dubai, UAE');
define('SITE_DIRECTOR', $site_config['site_director'] ?? 'Farhad Mohammad Latifi');
define('EXHIBITION_TITLE', $site_config['exhibition_title'] ?? 'Frankfurt International Exhibition 2026');
define('EXHIBITION_DESC', $site_config['exhibition_desc'] ?? 'Attending the Frankfurt International Fair? Our senior procurement executives are available for in-person B2B meetings and supply agreements. Please reserve an appointment via email or WhatsApp.');

// Determine current page for active nav states
$current_script = basename($_SERVER['PHP_SELF']);
$current_page_slug = str_replace('.php', '', $current_script);

/**
 * Check if the given page is currently active
 */
function is_active($page_name, $current) {
    $clean_page = str_replace('.php', '', $page_name);
    $clean_curr = str_replace('.php', '', $current);
    if ($clean_page === $clean_curr || ($clean_page === 'index' && ($clean_curr === '' || $clean_curr === 'index'))) {
        return 'active';
    }
    return '';
}

/**
 * Generate a clean URL without .php extension
 */
function url($page = '') {
    $clean = str_replace('.php', '', $page);
    if ($clean === 'index' || $clean === '') {
        return './';
    }
    return $clean;
}

/**
 * Navigation items definition according to client priority:
 * 1. Global Sourcing
 * 2. Core Solutions (Dropdown)
 * 3. Industries
 * 4. Projects
 * 5. About Us
 * 6. Contact
 */
$core_solutions = [
    [
        'slug'  => 'automotive',
        'key'   => 'nav_automotive',
        'title' => 'Automotive Solutions',
        'url'   => 'automotive',
        'icon'  => 'directions_car'
    ],
    [
        'slug'  => 'petrochemical',
        'key'   => 'nav_petrochemical',
        'title' => 'Petrochemical & Industrial',
        'url'   => 'petrochemical',
        'icon'  => 'precision_manufacturing'
    ],
    [
        'slug'  => 'procurement',
        'key'   => 'nav_procurement',
        'title' => '12-Step Procurement Process',
        'url'   => 'procurement',
        'icon'  => 'account_tree'
    ],
    [
        'slug'  => 'logistics',
        'key'   => 'nav_logistics',
        'title' => 'Logistics & Multimodal',
        'url'   => 'logistics',
        'icon'  => 'local_shipping'
    ],
    [
        'slug'  => 'dg-cargo',
        'key'   => 'nav_dg_cargo',
        'title' => 'DG & Special Cargo',
        'url'   => 'dg-cargo',
        'icon'  => 'warning'
    ]
];
