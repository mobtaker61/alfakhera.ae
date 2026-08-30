<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Hero with Industrial Warehouse Background -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-23.jpeg');">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div class="breadcrumbs">
        <a href="./"><?php echo __('nav_home', 'Home'); ?></a>
        <span>/</span>
        <a href="#"><?php echo __('nav_core_solutions', 'Core Solutions'); ?></a>
        <span>/</span>
        <span style="color: #FFFFFF;"><?php echo __('nav_automotive', 'Automotive Solutions'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('auto_hero_badge', 'Automotive Procurement Division'); ?></span>
      <h1 class="hero-title"><?php echo __('auto_hero_title', 'Genuine OEM & Tier-1 Aftermarket Automotive Supply'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('auto_hero_subtitle', 'Precision VIN-verified automotive parts, crash repair body panels, powertrains, and next-generation Lithium EV battery modules sourced directly from authorized dealer networks.'); ?>
      </p>
    </div>
  </section>

  <!-- Overview & Capabilities -->
  <section class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag"><?php echo __('nav_automotive', 'Automotive Scope'); ?></span>
        <h2 class="section-title"><?php echo __('auto_scope_title', 'Comprehensive Automotive Sourcing Scope'); ?></h2>
        <p class="section-desc">
          <?php echo __('auto_scope_desc', 'From individual critical breakdown spares to high-volume containerized distributor supplies across Japanese, European, and Asian brands.'); ?>
        </p>
      </div>

      <div class="grid grid-2" style="gap: 30px;">
        
        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">directions_car</span></div>
          <h3 class="card-title"><?php echo __('auto_brand_toyota_t', 'Toyota & Lexus Genuine Parts'); ?></h3>
          <p class="card-desc"><?php echo __('auto_brand_toyota_d', 'Direct supplier relationships with authorized dealership networks. Sourcing genuine Land Cruiser, Hilux, Prado, and Lexus mechanical, electrical, and body parts with factory packaging.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">minor_crash</span></div>
          <h3 class="card-title"><?php echo __('auto_brand_suzuki_t', 'Suzuki & Maruti Suzuki Genuine'); ?></h3>
          <p class="card-desc"><?php echo __('auto_brand_suzuki_d', 'Authorized vendor channel access for Suzuki Jimny, Swift, Grand Vitara, and commercial vehicles with original factory warranties and barcoded boxes.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">precision_manufacturing</span></div>
          <h3 class="card-title"><?php echo __('auto_brand_euro_t', 'European Luxury & Commercial'); ?></h3>
          <p class="card-desc"><?php echo __('auto_brand_euro_d', 'Mercedes-Benz, BMW, Audi, Porsche, and Land Rover genuine assemblies, transmission modules, suspension air springs, and electronic ECUs.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="card-icon"><span class="material-symbols-outlined">battery_charging_full</span></div>
          <h3 class="card-title"><?php echo __('auto_brand_ev_t', 'EV & Hybrid Battery Modules'); ?></h3>
          <p class="card-desc"><?php echo __('auto_brand_ev_d', 'Original replacement Lithium-ion traction battery cells, battery management systems (BMS), and inverter units with full DG Class 9 shipping certification.'); ?></p>
        </div>

      </div>
    </div>
  </section>

  <!-- VIN Verification Guarantee Banner -->
  <section class="section section-dark" style="background-color: #0E1217;">
    <div class="container">
      <div class="grid grid-2" style="gap: 40px; align-items: center;">
        <div>
          <span class="badge badge-red" style="margin-bottom: 12px;">Zero Discrepancy Assurance</span>
          <h2 style="color: #FFFFFF; font-size: 1.8rem; margin-bottom: 16px;"><?php echo __('auto_vin_title', 'VIN-Verified Accuracy Guarantee'); ?></h2>
          <p style="color: var(--color-steel); font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
            <?php echo __('auto_vin_desc', 'Every automotive order is matched against OEM Electronic Parts Catalogs (EPC) using the vehicle 17-digit Chassis/VIN number to eliminate order discrepancies.'); ?>
          </p>
          <a href="contact?service=automotive" class="btn btn-secondary">
            <span class="material-symbols-outlined">upload_file</span>
            <?php echo __('btn_submit_rfq', 'Submit Automotive BOM with VIN List'); ?>
          </a>
        </div>

        <div>
          <div style="border-radius: var(--radius-sm); overflow: hidden; border: 1px solid var(--color-border); box-shadow: var(--shadow-lg);">
            <img src="images/alfakhera-img-1.jpeg" alt="Suzuki & Toyota Genuine Packaging" style="width: 100%; height: auto; display: block;">
          </div>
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
