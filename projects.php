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
        <span style="color: #FFFFFF;"><?php echo __('nav_projects', 'Projects & Capabilities'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('proj_hero_badge', 'Demonstrated Competence'); ?></span>
      <h1 class="hero-title"><?php echo __('proj_hero_title', 'Execution Case Studies & Operational Capabilities'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('proj_hero_subtitle', 'A documented track record of handling high-complexity multi-item BOMs, multi-country consolidation, urgent breakdown logistics, and DG battery supply.'); ?>
      </p>
    </div>
  </section>

  <!-- Confidentiality Notice -->
  <section style="background-color: var(--color-surface); border-bottom: 1px solid var(--color-border); padding: 18px 0;">
    <div class="container">
      <div style="display: flex; align-items: center; gap: 12px; font-size: 0.875rem; color: var(--color-text-muted);">
        <span class="material-symbols-outlined" style="color: var(--color-secondary);">lock</span>
        <span><?php echo __('proj_disclaimer', 'Client Non-Disclosure & Data Sanitization: In accordance with corporate confidentiality agreements, commercial purchase values, Proforma Invoice (PI) serials, and proprietary supplier identities have been sanitized while preserving genuine technical execution details.'); ?></span>
      </div>
    </div>
  </section>

  <!-- Projects Grid -->
  <section class="section">
    <div class="container">
      <div class="grid grid-2" style="gap: 30px;">
        
        <!-- Project 1 with Real Photo -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="project-card-img-wrap">
            <img src="images/alfakhera-img-1.jpeg" alt="Suzuki Genuine Export Crating" class="project-card-img">
            <span class="project-tag-badge">Automotive Fleet Supply</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('proj_1_title', 'Case 1: Multi-Origin Automotive Spare Parts Fleet Supply'); ?></h3>
            <p class="card-desc"><?php echo __('proj_1_desc', 'Consolidation of 450+ distinct genuine line items from Toyota Japan, Suzuki India, and German Tier-1 suppliers into three 40ft HQ containers with zero item mismatch.'); ?></p>
          </div>
        </div>

        <!-- Project 2 with Real Photo -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="project-card-img-wrap">
            <img src="images/alfakhera-img-3.jpeg" alt="API 6D Inconel Valves Loading" class="project-card-img">
            <span class="project-tag-badge">Emergency Petrochemical MRO</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('proj_2_title', 'Case 2: Emergency Refinery Shutdown Valve Procurement'); ?></h3>
            <p class="card-desc"><?php echo __('proj_2_desc', 'Fast-track sourcing of 18 API 6D Inconel ball valves from German and Italian inventory, chartered air freight to Dubai, and clearance within 72 hours.'); ?></p>
          </div>
        </div>

        <!-- Project 3 with Real Photo -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="project-card-img-wrap">
            <img src="images/alfakhera-img-16.jpeg" alt="Lithium Traction Battery Pack Packing" class="project-card-img">
            <span class="project-tag-badge">DG Class 9 Logistics</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('proj_3_title', 'Case 3: Lithium Battery (Class 9) EV Power Pack Supply'); ?></h3>
            <p class="card-desc"><?php echo __('proj_3_desc', 'UN-certified packaging and dangerous goods air freight of 60 Lithium-ion traction packs with UN 38.3 test certification and temperature-monitored transit.'); ?></p>
          </div>
        </div>

        <!-- Project 4 with Real Photo -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="project-card-img-wrap">
            <img src="images/alfakhera-img-11.jpeg" alt="Refinery Automation Control Modules" class="project-card-img">
            <span class="project-tag-badge">Industrial Automation</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('proj_4_title', 'Case 4: Petrochemical Automation Retrofit DCS Modules'); ?></h3>
            <p class="card-desc"><?php echo __('proj_4_desc', 'Procurement and verification of obsolete and active Yokogawa & Siemens PLC modules from specialized Japanese & European distributors with certificate of authenticity.'); ?></p>
          </div>
        </div>

      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
