<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Hero with Global Map Background -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-10.jpeg');">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div class="breadcrumbs">
        <a href="./"><?php echo __('nav_home', 'Home'); ?></a>
        <span>/</span>
        <span style="color: #FFFFFF;"><?php echo __('nav_global_sourcing', 'Global Sourcing Network'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('sourcing_hero_badge', '7 Strategic Sourcing Jurisdictions'); ?></span>
      <h1 class="hero-title"><?php echo __('sourcing_hero_title', 'Direct Factory Access Across Key Global Manufacturing Hubs'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('sourcing_hero_subtitle', 'We bridge international clients directly to vetted manufacturing plants, certified OEM channels, and official distribution networks across UAE, China, Japan, Germany, India, South Korea, and Turkey.'); ?>
      </p>
    </div>
  </section>

  <!-- Interactive World Map Section -->
  <section class="section section-dark" style="padding-bottom: 60px; background-color: #0B0E14;">
    <div class="container">
      <div class="section-header text-center" style="margin-bottom: 32px;">
        <span class="section-tag" style="color: var(--color-secondary);"><?php echo __('sourcing_map_tag', 'Interactive Hub Explorer'); ?></span>
        <h2 class="section-title"><?php echo __('sourcing_map_title', 'Global Procurement Topology'); ?></h2>
        <p class="section-desc">
          <?php echo __('sourcing_map_desc', 'Click any country pin or hub button below to inspect our localized sourcing channels, factory partnerships, and export corridors.'); ?>
        </p>
      </div>

      <!-- Quick Hub Selector Buttons -->
      <div style="display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-bottom: 24px;">
        <button class="btn btn-sm btn-outline-white active" data-hub="uae">🇦🇪 UAE (Dubai HQ)</button>
        <button class="btn btn-sm btn-outline-white" data-hub="china">🇨🇳 China</button>
        <button class="btn btn-sm btn-outline-white" data-hub="japan">🇯🇵 Japan</button>
        <button class="btn btn-sm btn-outline-white" data-hub="germany">🇩🇪 Germany</button>
        <button class="btn btn-sm btn-outline-white" data-hub="india">🇮🇳 India</button>
        <button class="btn btn-sm btn-outline-white" data-hub="korea">🇰🇷 South Korea</button>
        <button class="btn btn-sm btn-outline-white" data-hub="turkey">🇹🇷 Turkey</button>
      </div>

      <!-- Sourcing Map Container -->
      <div class="sourcing-map-wrapper">
        <div class="map-container">
          
          <!-- Embedded High-Precision Styled Vector World Map -->
          <?php 
            if (file_exists(__DIR__ . '/images/world-styled.svg')) {
              include __DIR__ . '/images/world-styled.svg';
            }
          ?>

          <!-- Exact Geographically Calculated Interactive Pins -->
          <div class="map-pin active" data-hub="uae" style="top: 40.37%; left: 64.22%;">
            <div class="pin-pulse"></div>
            <div class="pin-core" style="background-color: #C8102E; transform: scale(1.3);"></div>
            <div class="pin-label">🇦🇪 Dubai HQ</div>
          </div>

          <div class="map-pin" data-hub="china" style="top: 31.84%; left: 75.86%;">
            <div class="pin-pulse"></div>
            <div class="pin-core"></div>
            <div class="pin-label">🇨🇳 China</div>
          </div>

          <div class="map-pin" data-hub="japan" style="top: 29.90%; left: 85.47%;">
            <div class="pin-pulse"></div>
            <div class="pin-core"></div>
            <div class="pin-label">🇯🇵 Japan</div>
          </div>

          <div class="map-pin" data-hub="germany" style="top: 20.44%; left: 51.88%;">
            <div class="pin-pulse"></div>
            <div class="pin-core"></div>
            <div class="pin-label">🇩🇪 Germany</div>
          </div>

          <div class="map-pin" data-hub="india" style="top: 42.28%; left: 72.08%;">
            <div class="pin-pulse"></div>
            <div class="pin-core"></div>
            <div class="pin-label">🇮🇳 India</div>
          </div>

          <div class="map-pin" data-hub="korea" style="top: 31.21%; left: 83.24%;">
            <div class="pin-pulse"></div>
            <div class="pin-core"></div>
            <div class="pin-label">🇰🇷 South Korea</div>
          </div>

          <div class="map-pin" data-hub="turkey" style="top: 29.36%; left: 58.63%;">
            <div class="pin-pulse"></div>
            <div class="pin-core"></div>
            <div class="pin-label">🇹🇷 Turkey</div>
          </div>

        </div>

        <div class="hub-details-panel" style="margin-top: 24px;"></div>
      </div>
    </div>
  </section>

  <!-- Sourcing RFQ CTA Section -->
  <section class="section-alt section" style="text-align: center;">
    <div class="container" style="max-width: 800px;">
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('sourcing_hero_badge', 'Multi-Country Sourcing Request'); ?></span>
      <h2 style="margin-bottom: 16px;"><?php echo __('sourcing_rfq_title', 'Need to Source Items Across Multiple Jurisdictions?'); ?></h2>
      <p style="font-size: 1.05rem; margin-bottom: 24px; color: var(--color-text-muted);">
        <?php echo __('sourcing_rfq_desc', 'Provide your Bill of Materials (BOM) or part specification list. Our sourcing team will cross-reference availability across our 7 hubs to optimize price, origin, and lead-time.'); ?>
      </p>
      <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="contact" class="btn btn-secondary btn-lg">
          <span class="material-symbols-outlined">inventory</span>
          <?php echo __('btn_submit_rfq', 'Submit BOM for Sourcing'); ?>
        </a>
        <a href="https://wa.me/<?php echo SITE_WHATSAPP_RAW; ?>?text=Hello%20ALJAWDA%20ALFAKHERA,%20I%20have%20a%20global%20sourcing%20inquiry." target="_blank" class="btn btn-whatsapp btn-lg">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.92-9.91-9.92z"/></svg>
          <?php echo __('btn_chat_whatsapp', 'WhatsApp Sourcing Desk'); ?>
        </a>
      </div>
    </div>
  </section>

  <script src="js/sourcing-map.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
