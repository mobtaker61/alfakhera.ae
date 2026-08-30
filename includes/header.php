<?php
require_once __DIR__ . '/config.php';

// Allow pages to set custom titles and meta descriptions
if (!isset($page_title)) {
    $page_title = SITE_NAME . ' | ' . SITE_TAGLINE;
}
if (!isset($page_desc)) {
    $page_desc = 'Dubai-based global procurement, export management, and door-to-door supply chain partner for automotive parts, petrochemical equipment, and logistics.';
}
?>
<!DOCTYPE html>
<html lang="<?php echo current_lang(); ?>" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>">
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="images/logo-icon.png">
  
  <!-- Google Fonts & Icons (Inter for EN/DE, Vazirmatn for AR/FA, Space Grotesk for Headings) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  
  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/components.css">
  
  <?php if (is_rtl()): ?>
  <style>
    body, h1, h2, h3, h4, h5, h6, input, select, textarea, button {
      font-family: 'Vazirmatn', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }
    body {
      text-align: right;
    }
    .top-info {
      direction: rtl;
    }
    .nav-menu {
      direction: rtl;
    }
    .dropdown-menu {
      right: 0;
      left: auto;
      text-align: right;
    }
    .dropdown-link {
      text-align: right;
      flex-direction: row;
    }
    .footer-grid, .form-row, .grid {
      direction: rtl;
    }
    .card, .stat-box, .country-card, .operation-item, .project-card, .specs-table {
      text-align: right;
    }
    .specs-table th, .specs-table td {
      text-align: right;
    }
    .vendor-compliance-banner {
      border-left: none;
      border-right: 4px solid var(--color-secondary);
    }
    .hero-subtitle, .section-desc, .card-desc {
      text-align: right;
    }
    .breadcrumbs {
      direction: rtl;
    }
  </style>
  <?php endif; ?>
</head>
<body>

  <!-- Top Info Bar -->
  <div class="top-bar">
    <div class="container">
      <div class="top-info">
        <div class="top-info-item">
          <span class="material-symbols-outlined" style="font-size: 16px; color: var(--color-secondary);">location_on</span>
          <span>Downtown Dubai, UAE | Global Sourcing Network</span>
        </div>
        <div class="top-info-item">
          <span class="material-symbols-outlined" style="font-size: 16px; color: var(--color-secondary);">call</span>
          <a href="tel:<?php echo str_replace(' ', '', SITE_PHONE); ?>"><?php echo SITE_PHONE; ?></a>
        </div>
        <div class="top-info-item">
          <span class="material-symbols-outlined" style="font-size: 16px; color: var(--color-secondary);">mail</span>
          <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a>
        </div>
      </div>
      <div class="top-meta">
        <div class="lang-switch">
          <a href="<?php echo lang_url('en'); ?>" class="lang-btn <?php echo current_lang() === 'en' ? 'active' : ''; ?>" title="English">EN</a>
          <span style="opacity: 0.3;">|</span>
          <a href="<?php echo lang_url('de'); ?>" class="lang-btn <?php echo current_lang() === 'de' ? 'active' : ''; ?>" title="Deutsch (Frankfurt Exhibition)">DE</a>
          <span style="opacity: 0.3;">|</span>
          <a href="<?php echo lang_url('ar'); ?>" class="lang-btn <?php echo current_lang() === 'ar' ? 'active' : ''; ?>" title="العربية (المقر الرئيسي دبي)">AR</a>
          <span style="opacity: 0.3;">|</span>
          <a href="<?php echo lang_url('fa'); ?>" class="lang-btn <?php echo current_lang() === 'fa' ? 'active' : ''; ?>" title="فارسی">FA</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Header Navigation -->
  <header class="site-header">
    <div class="container header-container">
      <a href="<?php echo url('index'); ?>" class="brand-logo" style="display: flex; align-items: center; gap: 14px;">
        <img src="images/logo-icon.png" alt="ALJAWDA ALFAKHERA Emblem" style="height: 48px; width: auto; object-fit: contain;">
        <img src="images/logo-text.png" alt="ALJAWDA ALFAKHERA FOR MARKETING & PR" style="height: 40px; width: auto; object-fit: contain;" class="brand-logo-text-img">
      </a>

      <!-- Desktop Navigation Menu -->
      <nav class="nav-menu">
        
        <!-- 1. Global Sourcing -->
        <div class="nav-item">
          <a href="<?php echo url('sourcing'); ?>" class="nav-link <?php echo is_active('sourcing', $current_script); ?>">
            <?php echo __('nav_global_sourcing', 'Global Sourcing'); ?>
          </a>
        </div>

        <!-- 2. Core Solutions (Dropdown) -->
        <?php 
          $is_solutions_active = in_array($current_page_slug, [
              'automotive', 'petrochemical', 'procurement', 'logistics', 'dg-cargo'
          ]);
        ?>
        <div class="nav-item">
          <a href="#" class="nav-link <?php echo $is_solutions_active ? 'active' : ''; ?>">
            <?php echo __('nav_core_solutions', 'Core Solutions'); ?>
            <span class="material-symbols-outlined" style="font-size: 18px;">expand_more</span>
          </a>
          <div class="dropdown-menu">
            <?php foreach ($core_solutions as $item): ?>
              <a href="<?php echo url($item['url']); ?>" class="dropdown-link <?php echo is_active($item['slug'], $current_script); ?>">
                <span class="material-symbols-outlined"><?php echo $item['icon']; ?></span>
                <?php echo __($item['key'], $item['title']); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- 3. Industries -->
        <div class="nav-item">
          <a href="<?php echo url('industries'); ?>" class="nav-link <?php echo is_active('industries', $current_script); ?>">
            <?php echo __('nav_industries', 'Industries'); ?>
          </a>
        </div>

        <!-- 4. Projects -->
        <div class="nav-item">
          <a href="<?php echo url('projects'); ?>" class="nav-link <?php echo is_active('projects', $current_script); ?>">
            <?php echo __('nav_projects', 'Projects'); ?>
          </a>
        </div>

        <!-- 5. About Us -->
        <div class="nav-item">
          <a href="<?php echo url('about'); ?>" class="nav-link <?php echo is_active('about', $current_script); ?>">
            <?php echo __('nav_about_us', 'About Us'); ?>
          </a>
        </div>

        <!-- 6. Contact -->
        <div class="nav-item">
          <a href="<?php echo url('contact'); ?>" class="nav-link <?php echo is_active('contact', $current_script); ?>">
            <?php echo __('nav_contact', 'Contact'); ?>
          </a>
        </div>

      </nav>

    </div>
  </header>

  <!-- Mobile Drawer -->
  <div class="drawer-overlay"></div>
  <aside class="mobile-drawer">
    <div class="drawer-header">
      <div class="brand-logo" style="display: flex; align-items: center; gap: 10px;">
        <img src="images/logo-icon.png" alt="Logo" style="height: 36px; width: auto;">
        <span class="brand-name" style="font-size: 0.9rem;">ALJAWDA ALFAKHERA</span>
      </div>
      <button class="drawer-close" style="background: none; border: none; font-size: 24px; cursor: pointer;">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <nav class="drawer-nav">
      <a href="<?php echo url('index'); ?>" class="drawer-link <?php echo is_active('index', $current_script); ?>"><?php echo __('nav_home', 'Home'); ?></a>
      <a href="<?php echo url('sourcing'); ?>" class="drawer-link <?php echo is_active('sourcing', $current_script); ?>"><?php echo __('nav_global_sourcing', 'Global Sourcing'); ?></a>
      
      <div style="margin-top: 8px;">
        <span style="font-size: 0.75rem; text-transform: uppercase; color: var(--color-text-light); font-weight: 700; padding: 0 14px;"><?php echo __('nav_core_solutions', 'Core Solutions'); ?></span>
        <div class="drawer-subnav">
          <?php foreach ($core_solutions as $item): ?>
            <a href="<?php echo url($item['url']); ?>" class="drawer-sublink <?php echo is_active($item['slug'], $current_script); ?>">
              • <?php echo __($item['key'], $item['title']); ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <a href="<?php echo url('industries'); ?>" class="drawer-link <?php echo is_active('industries', $current_script); ?>"><?php echo __('nav_industries', 'Industries'); ?></a>
      <a href="<?php echo url('projects'); ?>" class="drawer-link <?php echo is_active('projects', $current_script); ?>"><?php echo __('nav_projects', 'Projects'); ?></a>
      <a href="<?php echo url('about'); ?>" class="drawer-link <?php echo is_active('about', $current_script); ?>"><?php echo __('nav_about_us', 'About Us'); ?></a>
      <a href="<?php echo url('contact'); ?>" class="drawer-link <?php echo is_active('contact', $current_script); ?>"><?php echo __('nav_contact', 'Contact'); ?></a>
    </nav>
    <div style="margin-top: auto; padding-top: 20px; border-top: 1px solid var(--color-border);">
      <a href="https://wa.me/<?php echo SITE_WHATSAPP_RAW; ?>" target="_blank" class="btn btn-whatsapp btn-sm" style="width: 100%;">WhatsApp Direct</a>
    </div>
  </aside>
