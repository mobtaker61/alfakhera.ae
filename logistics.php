<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Hero -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-15.jpeg');">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div class="breadcrumbs">
        <a href="./"><?php echo __('nav_home', 'Home'); ?></a>
        <span>/</span>
        <a href="#"><?php echo __('nav_core_solutions', 'Core Solutions'); ?></a>
        <span>/</span>
        <span style="color: #FFFFFF;"><?php echo __('nav_logistics', 'Logistics Solutions'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('log_hero_badge', 'Multimodal Freight & Consolidation'); ?></span>
      <h1 class="hero-title"><?php echo __('log_hero_title', 'Global Multimodal Logistics & Dubai Bonded Hub'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('log_hero_subtitle', 'Seamless international transportation combining air express, ocean container shipping, cross-border trucking, and JAFZA/DAFZA bonded warehouse consolidation.'); ?>
      </p>
    </div>
  </section>

  <!-- 4 Logistics Pillars -->
  <section class="section">
    <div class="container">
      <div class="grid grid-2" style="gap: 30px;">
        
        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">flight_takeoff</span></div>
          <h3 class="card-title"><?php echo __('log_air_title', 'Air Freight Express'); ?></h3>
          <p class="card-desc"><?php echo __('log_air_desc', 'Direct scheduled and chartered air cargo connections via Dubai International (DXB) and Al Maktoum (DWC) for time-critical project shipments.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">directions_boat</span></div>
          <h3 class="card-title"><?php echo __('log_ocean_title', 'Ocean Freight (FCL & LCL)'); ?></h3>
          <p class="card-desc"><?php echo __('log_ocean_desc', 'Full Container Load (20ft/40ft/HQ/Flat Rack) and Less than Container Load services via Jebel Ali Port, connecting Asia, Europe, and Middle East.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">warehouse</span></div>
          <h3 class="card-title"><?php echo __('log_bonded_title', 'Dubai Free Zone Bonded Consolidation'); ?></h3>
          <p class="card-desc"><?php echo __('log_bonded_desc', 'Duty-free storage, multi-country order consolidation, quality inspection, repackaging, and re-export without local import taxes.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">gavel</span></div>
          <h3 class="card-title"><?php echo __('log_customs_title', 'Customs Brokerage & Compliance'); ?></h3>
          <p class="card-desc"><?php echo __('log_customs_desc', 'End-to-end documentation: Chamber of Commerce certified Certificates of Origin, SASO/SABER conformity, EUR.1, and HS Code classification.'); ?></p>
        </div>

      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
