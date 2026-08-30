<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Hero -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-2.jpeg');">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div class="breadcrumbs">
        <a href="./"><?php echo __('nav_home', 'Home'); ?></a>
        <span>/</span>
        <span style="color: #FFFFFF;"><?php echo __('nav_about_us', 'About Us'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('about_hero_badge', 'Corporate Profile & Governance'); ?></span>
      <h1 class="hero-title"><?php echo __('about_hero_title', 'Institutional Procurement & Supply Chain Leadership'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('about_hero_subtitle', 'Headquartered in Dubai, UAE, ALJAWDA ALFAKHERA provides international institutional procurement, multi-origin factory sourcing, technical audit, and door-to-door export management for global enterprises.'); ?>
      </p>
    </div>
  </section>

  <!-- Corporate Identity & Legal Grid -->
  <section class="section">
    <div class="container">
      <div class="grid grid-2" style="gap: 40px; align-items: center;">
        
        <div>
          <span class="section-tag"><?php echo __('about_identity_title', 'Corporate Identity & Licensing'); ?></span>
          <h2 class="section-title"><?php echo SITE_NAME; ?></h2>
          <p class="section-desc" style="margin-bottom: 24px;">
            <?php echo __('about_mission_desc', 'To bridge global manufacturing hubs directly to end-users and industrial operators, guaranteeing product authenticity, transparent pricing, stringent technical verification, and flawless cross-border delivery.'); ?>
          </p>

          <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 24px;">
            <ul style="display: flex; flex-direction: column; gap: 14px; font-size: 0.9375rem;">
              <li style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-border); padding-bottom: 10px;">
                <span style="color: var(--color-text-muted); font-weight: 600;"><?php echo __('about_identity_legal', 'Legal Entity'); ?>:</span>
                <span style="font-weight: 700; color: var(--color-primary);"><?php echo SITE_NAME; ?></span>
              </li>
              <li style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-border); padding-bottom: 10px;">
                <span style="color: var(--color-text-muted); font-weight: 600;"><?php echo __('about_identity_reg', 'Commercial Registration'); ?>:</span>
                <span style="font-weight: 700; color: var(--color-secondary);"><?php echo __('about_identity_reg_val', 'Dubai Department of Economy & Tourism (DET)'); ?></span>
              </li>
              <li style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-border); padding-bottom: 10px;">
                <span style="color: var(--color-text-muted); font-weight: 600;"><?php echo __('about_identity_md', 'Managing Director'); ?>:</span>
                <span style="font-weight: 700; color: var(--color-primary);"><?php echo SITE_DIRECTOR; ?></span>
              </li>
              <li style="display: flex; flex-direction: column; gap: 4px;">
                <span style="color: var(--color-text-muted); font-weight: 600;"><?php echo __('about_identity_hq', 'Global Headquarters'); ?>:</span>
                <span style="font-weight: 600; color: var(--color-primary); font-size: 0.875rem;"><?php echo SITE_ADDRESS; ?></span>
              </li>
            </ul>
          </div>
        </div>

        <div>
          <div style="border-radius: var(--radius-sm); overflow: hidden; border: 1px solid var(--color-border); box-shadow: var(--shadow-lg);">
            <img src="images/alfakhera-img-2.jpeg" alt="ALJAWDA ALFAKHERA Dubai Operations" style="width: 100%; height: auto; display: block;">
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 4 Core Pillars Section -->
  <section class="section section-dark" style="background-color: #0E1217;">
    <div class="container">
      <div class="section-header text-center">
        <span class="section-tag" style="color: var(--color-secondary);"><?php echo __('about_mission_title', 'Mission & Strategic Focus'); ?></span>
        <h2 class="section-title"><?php echo __('about_pillars_title', 'Four Core Institutional Pillars'); ?></h2>
        <p class="section-desc">
          <?php echo __('hero_core_message', 'One Partner • One Contact • One Complete Supply Chain Solution'); ?>
        </p>
      </div>

      <div class="grid grid-4" style="gap: 20px;">
        
        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">factory</span></div>
          <h3 class="card-title"><?php echo __('about_pillar_1_t', '1. Verified Factory Sourcing'); ?></h3>
          <p class="card-desc"><?php echo __('about_pillar_1_d', 'Direct relationships with authorized dealer networks and OEM factories in 7 key nations, bypassing intermediaries.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">verified</span></div>
          <h3 class="card-title"><?php echo __('about_pillar_2_t', '2. Technical Quality Audit'); ?></h3>
          <p class="card-desc"><?php echo __('about_pillar_2_d', 'Rigorous inspection of VIN numbers, ASME/API certs, UN packaging marks, and mill test certificates before dispatch.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">account_balance</span></div>
          <h3 class="card-title"><?php echo __('about_pillar_3_t', '3. Financial & Contract Security'); ?></h3>
          <p class="card-desc"><?php echo __('about_pillar_3_d', 'Secure commercial execution through Dubai banking channels with flexible LC, Escrow, and milestone-based payments.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">local_shipping</span></div>
          <h3 class="card-title"><?php echo __('about_pillar_4_t', '4. Door-to-Door Logistics'); ?></h3>
          <p class="card-desc"><?php echo __('about_pillar_4_d', 'Multimodal air, ocean, and road freight with bonded warehouse consolidation and full customs clearance.'); ?></p>
        </div>

      </div>
    </div>
  </section>

  <!-- Vendor Compliance Notice -->
  <section class="section-alt" style="padding: 40px 0;">
    <div class="container">
      <div class="vendor-compliance-banner" style="margin-bottom: 0;">
        <span class="material-symbols-outlined compliance-icon">shield</span>
        <div class="compliance-text">
          <h4><?php echo __('vendor_compliance_title', 'Authorized Vendor Relationships & Sourcing Integrity'); ?></h4>
          <p><?php echo __('vendor_compliance_text', 'ALJAWDA ALFAKHERA is registered as a supplier/vendor with authorized Toyota and Suzuki dealer networks and maintains active direct sourcing channels with vetted manufacturers, OEM suppliers, and certified distributors in China, Japan, India, Germany, and the UAE.'); ?></p>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
