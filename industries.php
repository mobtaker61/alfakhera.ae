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
        <span style="color: #FFFFFF;"><?php echo __('nav_industries', 'Industries'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('ind_hero_badge', 'Multi-Sector Industrial Expertise'); ?></span>
      <h1 class="hero-title"><?php echo __('ind_hero_title', 'Industrial Sectors & Specialized Markets Served'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('ind_hero_subtitle', 'Delivering precision procurement, genuine equipment, and tailored supply chain solutions to major industrial sectors worldwide.'); ?>
      </p>
    </div>
  </section>

  <!-- 10 Industries Grid -->
  <section class="section">
    <div class="container">
      <div class="grid grid-3" style="gap: 24px;">
        
        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">oil_barrel</span></div>
          <h3 class="card-title"><?php echo __('ind_1_title', 'Oil & Gas Upstream / Downstream'); ?></h3>
          <p class="card-desc"><?php echo __('ind_1_desc', 'Refinery valves, high-pressure piping, explosion-proof instrumentation, and turnaround MRO.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">directions_car</span></div>
          <h3 class="card-title"><?php echo __('ind_2_title', 'Automotive Fleets & Distributorships'); ?></h3>
          <p class="card-desc"><?php echo __('ind_2_desc', 'Genuine OEM and Tier-1 replacement parts for commercial fleets, dealerships, and workshops.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">construction</span></div>
          <h3 class="card-title"><?php echo __('ind_3_title', 'EPC & Heavy Construction'); ?></h3>
          <p class="card-desc"><?php echo __('ind_3_desc', 'Structural steel, piping assemblies, heavy mechanical actuators, and project site supplies.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">bolt</span></div>
          <h3 class="card-title"><?php echo __('ind_4_title', 'Power Generation & Utilities'); ?></h3>
          <p class="card-desc"><?php echo __('ind_4_desc', 'Turbine spares, transformer accessories, high-voltage switchgear, and control panels.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">science</span></div>
          <h3 class="card-title"><?php echo __('ind_5_title', 'Chemical & Petrochemical Processing'); ?></h3>
          <p class="card-desc"><?php echo __('ind_5_desc', 'Corrosion-resistant alloy valves, PTFE lined pipes, industrial pumps, and sensors.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">ev_station</span></div>
          <h3 class="card-title"><?php echo __('ind_6_title', 'Electric Mobility & Energy Storage'); ?></h3>
          <p class="card-desc"><?php echo __('ind_6_desc', 'EV battery packs, battery management systems (BMS), high-voltage contactors, and chargers.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">terrain</span></div>
          <h3 class="card-title"><?php echo __('ind_7_title', 'Mining & Heavy Minerals'); ?></h3>
          <p class="card-desc"><?php echo __('ind_7_desc', 'Crusher replacement parts, heavy hydraulic hoses, slurry valves, and conveyor components.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">sailing</span></div>
          <h3 class="card-title"><?php echo __('ind_8_title', 'Marine & Offshore Engineering'); ?></h3>
          <p class="card-desc"><?php echo __('ind_8_desc', 'Shipboard valves, marine engine spares, navigation electronics, and mooring hardware.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">precision_manufacturing</span></div>
          <h3 class="card-title"><?php echo __('ind_9_title', 'Manufacturing & Automation'); ?></h3>
          <p class="card-desc"><?php echo __('ind_9_desc', 'PLCs, robotics controllers, servo drives, sensors, and pneumatic actuators.'); ?></p>
        </div>

      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
