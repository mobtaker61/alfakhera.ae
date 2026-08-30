<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Hero -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-3.jpeg');">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div class="breadcrumbs">
        <a href="./"><?php echo __('nav_home', 'Home'); ?></a>
        <span>/</span>
        <a href="#"><?php echo __('nav_core_solutions', 'Core Solutions'); ?></a>
        <span>/</span>
        <span style="color: #FFFFFF;"><?php echo __('nav_petrochemical', 'Petrochemical & Industrial Supply'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('petro_hero_badge', 'Industrial & EPC Procurement'); ?></span>
      <h1 class="hero-title"><?php echo __('petro_hero_title', 'Petrochemical Equipment, Valves & Industrial Automation'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('petro_hero_subtitle', 'Procurement of critical API/ASME certified mechanical equipment, high-pressure piping, explosion-proof instrumentation, DCS/PLC systems, and turnaround maintenance supplies.'); ?>
      </p>
    </div>
  </section>

  <!-- Categories Grid -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag"><?php echo __('nav_petrochemical', 'Product Standards'); ?></span>
        <h2 class="section-title"><?php echo __('petro_scope_title', 'Industrial Product Categories & Standards'); ?></h2>
        <p class="section-desc">
          <?php echo __('petro_scope_desc', 'Engineered components designed for upstream oil & gas, downstream refineries, chemical plants, and heavy industrial manufacturing.'); ?>
        </p>
      </div>

      <div class="grid grid-2" style="gap: 30px;">
        
        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">valve</span></div>
          <h3 class="card-title"><?php echo __('petro_valves_t', 'Industrial Valves & Actuators'); ?></h3>
          <p class="card-desc"><?php echo __('petro_valves_d', 'API 6D Ball, Gate, Globe, Check, and Butterfly valves in carbon steel, stainless steel, and exotic alloys (Inconel, Monel, Duplex) with pneumatic/electric actuators.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">plumbing</span></div>
          <h3 class="card-title"><?php echo __('petro_piping_t', 'Piping, Flanges & Fittings'); ?></h3>
          <p class="card-desc"><?php echo __('petro_piping_d', 'Seamless ASTM/ASME pipes, forged flanges (ANSI Class 150 to 2500), butt-weld fittings, and high-pressure gasket sealing kits with Mill Test Certificates (EN 10204 3.1).'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">memory</span></div>
          <h3 class="card-title"><?php echo __('petro_auto_t', 'Automation, PLC & DCS Systems'); ?></h3>
          <p class="card-desc"><?php echo __('petro_auto_d', 'Industrial controllers, I/O modules, power supplies, and sensors from Siemens, Schneider Electric, ABB, Omron, Honeywell, and Yokogawa.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">cyclone</span></div>
          <h3 class="card-title"><?php echo __('petro_pumps_t', 'Heavy Pumps & Turbomachinery'); ?></h3>
          <p class="card-desc"><?php echo __('petro_pumps_d', 'Centrifugal process pumps (API 610), rotary positive displacement pumps, industrial mechanical seals, and compressor spare parts for continuous 24/7 plant operations.'); ?></p>
        </div>

      </div>
    </div>
  </section>

  <!-- MRO Shutdown Support -->
  <section class="section section-dark" style="background-color: #0E1217;">
    <div class="container">
      <div class="grid grid-2" style="gap: 40px; align-items: center;">
        <div>
          <span class="badge badge-red" style="margin-bottom: 12px;">Emergency Response Desk</span>
          <h2 style="color: #FFFFFF; font-size: 1.8rem; margin-bottom: 16px;"><?php echo __('petro_mro_title', 'Refinery Shutdown & Turnaround Support'); ?></h2>
          <p style="color: var(--color-steel); font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
            <?php echo __('petro_mro_desc', 'Emergency procurement desk with expedited air charter shipping for mission-critical shutdown parts to minimize unplanned plant downtime.'); ?>
          </p>
          <a href="contact?service=petrochemical" class="btn btn-secondary">
            <span class="material-symbols-outlined">engineering</span>
            <?php echo __('btn_submit_rfq', 'Request Petrochemical Quote'); ?>
          </a>
        </div>

        <div>
          <div style="border-radius: var(--radius-sm); overflow: hidden; border: 1px solid var(--color-border); box-shadow: var(--shadow-lg);">
            <img src="images/alfakhera-img-3.jpeg" alt="Petrochemical Equipment Crating" style="width: 100%; height: auto; display: block;">
          </div>
        </div>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
