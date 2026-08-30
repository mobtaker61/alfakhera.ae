<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Hero -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-17.jpeg');">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div class="breadcrumbs">
        <a href="./"><?php echo __('nav_home', 'Home'); ?></a>
        <span>/</span>
        <a href="#"><?php echo __('nav_core_solutions', 'Core Solutions'); ?></a>
        <span>/</span>
        <span style="color: #FFFFFF;"><?php echo __('nav_dg_cargo', 'DG & Special Cargo'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('dg_hero_badge', 'Hazardous Material Handling & Compliance'); ?></span>
      <h1 class="hero-title"><?php echo __('dg_hero_title', 'Dangerous Goods (DG Class 9) & Specialized Cargo'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('dg_hero_subtitle', 'Certified logistics management for Lithium batteries, chemical lubricants, hazardous materials, and oversized machinery in full compliance with IATA-DGR and IMO-IMDG regulations.'); ?>
      </p>
    </div>
  </section>

  <!-- DG Pillars Grid -->
  <section class="section">
    <div class="container">
      <div class="grid grid-3" style="gap: 30px;">
        
        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">battery_alert</span></div>
          <h3 class="card-title"><?php echo __('dg_battery_title', 'Lithium Battery Logistics (Class 9)'); ?></h3>
          <p class="card-desc"><?php echo __('dg_battery_desc', 'Complete logistics solutions for UN 3480 / UN 3481 (Lithium-ion) and UN 3090 / UN 3091 (Lithium-metal) batteries, EV battery packs, and energy storage systems.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">inventory_2</span></div>
          <h3 class="card-title"><?php echo __('dg_un_title', 'UN Certified Packaging & Crating'); ?></h3>
          <p class="card-desc"><?php echo __('dg_un_desc', 'Usage of UN-tested fiberboard boxes, thermal-insulating inner materials, non-conductive terminal protection, and heavy timber crates.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">verified_user</span></div>
          <h3 class="card-title"><?php echo __('dg_msds_title', 'MSDS & UN 38.3 Testing Protocol'); ?></h3>
          <p class="card-desc"><?php echo __('dg_msds_desc', 'Verification of Material Safety Data Sheets, UN 38.3 battery transport test summaries, and dangerous goods declarations prior to airline acceptance.'); ?></p>
        </div>

      </div>
    </div>
  </section>

  <!-- DG Inspection Showcase -->
  <section class="section section-dark" style="background-color: #0E1217;">
    <div class="container">
      <div class="grid grid-2" style="gap: 40px; align-items: center;">
        <div>
          <span class="badge badge-red" style="margin-bottom: 12px;">Certified Packaging Protocols</span>
          <h2 style="color: #FFFFFF; font-size: 1.8rem; margin-bottom: 16px;">Physical Verification & Specialized Timber Crating</h2>
          <p style="color: var(--color-steel); font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
            Every hazardous or fragile item is custom-crated in heat-treated ISPM-15 compliant timber, equipped with desiccant moisture barriers, shock indicators, and official UN hazard diamonds.
          </p>
          <a href="contact?service=dg-cargo" class="btn btn-secondary">
            <span class="material-symbols-outlined">shield</span>
            <?php echo __('btn_submit_rfq', 'Inquire About DG Transport'); ?>
          </a>
        </div>

        <div>
          <div style="border-radius: var(--radius-sm); overflow: hidden; border: 1px solid var(--color-border); box-shadow: var(--shadow-lg);">
            <img src="images/alfakhera-img-16.jpeg" alt="DG Cargo Crated" style="width: 100%; height: auto; display: block;">
          </div>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
