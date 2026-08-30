<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Hero Section with Real Industrial Background & Stylish Frosted Overlay -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-2.jpeg'); padding: 110px 0 100px;">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div style="max-width: 880px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
          <span class="badge badge-red"><?php echo __('hero_badge_partner', 'Global Sourcing & Logistics Partner'); ?></span>
          <span class="badge badge-dark"><?php echo __('hero_badge_exhibition', 'Frankfurt International Exhibition 2026'); ?></span>
          <span class="badge badge-light" style="background: rgba(255,255,255,0.15); color: #FFF; border: 1px solid rgba(255,255,255,0.2);">
            <span class="material-symbols-outlined" style="font-size: 14px; vertical-align: middle;">verified</span>
            <?php echo __('hero_badge_dubai', 'Dubai Registered HQ'); ?>
          </span>
        </div>
        
        <h1 class="hero-title">
          <?php echo __('hero_title', 'Global Procurement, Export & Logistics Solutions'); ?>
        </h1>
        
        <p class="hero-subtitle" style="font-size: 1.15rem; line-height: 1.6; max-width: 800px;">
          <?php echo __('hero_subtitle', 'From Factory to Final Destination. A to Z Sourcing, Technical Verification, Purchasing, Export Management, and Door-to-Door Delivery from UAE, China, Japan, Germany, India, Korea, and Turkey.'); ?>
        </p>

        <!-- Key Value Proposition Pill -->
        <div style="display: inline-flex; align-items: center; gap: 12px; background: rgba(15, 23, 42, 0.75); border: 1px solid rgba(255, 255, 255, 0.2); padding: 12px 20px; border-radius: var(--radius-xs); margin-bottom: 32px; backdrop-filter: blur(8px); flex-wrap: wrap;">
          <span class="material-symbols-outlined" style="color: var(--color-secondary);">verified</span>
          <span style="font-size: 0.95rem; color: #FFFFFF; font-weight: 600;">
            <?php echo __('hero_core_message', 'One Partner • One Contact • One Complete Supply Chain Solution'); ?>
          </span>
        </div>

        <div style="display: flex; gap: 16px; flex-wrap: wrap;">
          <a href="contact" class="btn btn-secondary btn-lg">
            <span class="material-symbols-outlined">request_quote</span>
            <?php echo __('hero_btn_quote', 'Request a Quotation'); ?>
          </a>
          <a href="sourcing" class="btn btn-outline-white btn-lg">
            <span class="material-symbols-outlined">public</span>
            <?php echo __('hero_btn_explore', 'Explore Sourcing Network'); ?>
          </a>
          <a href="https://wa.me/<?php echo SITE_WHATSAPP_RAW; ?>" target="_blank" class="btn btn-whatsapp btn-lg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.92-9.91-9.92z"/></svg>
            <?php echo __('hero_btn_whatsapp', 'WhatsApp Us'); ?>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Key Metrics Strip -->
  <section style="background-color: var(--color-surface); border-bottom: 1px solid var(--color-border); padding: 30px 0;">
    <div class="container">
      <div class="grid grid-4" style="gap: 20px;">
        <div class="stat-box">
          <div class="stat-number">7+</div>
          <div class="stat-label"><?php echo __('metric_hubs', 'Global Sourcing Hubs'); ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-number">100%</div>
          <div class="stat-label"><?php echo __('metric_tracking', 'End-to-End Tracking'); ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-number">12-Step</div>
          <div class="stat-label"><?php echo __('metric_steps', 'Quality Verified Process'); ?></div>
        </div>
        <div class="stat-box">
          <div class="stat-number">A to Z</div>
          <div class="stat-label"><?php echo __('metric_delivery', 'Door-to-Door Delivery'); ?></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Pillars Section -->
  <section class="section">
    <div class="container">
      <div class="section-header text-center">
        <span class="section-tag"><?php echo __('home_solutions_tag', 'Enterprise Capabilities'); ?></span>
        <h2 class="section-title"><?php echo __('home_solutions_title', 'Integrated Industrial Procurement & Supply Chain'); ?></h2>
        <p class="section-desc">
          <?php echo __('home_solutions_desc', 'We eliminate intermediary inefficiencies by acting as your dedicated global procurement department, managing supplier verification, consolidation, technical inspection, and customs clearance.'); ?>
        </p>
      </div>

      <div class="grid grid-3">
        
        <!-- Automotive Card with Real Thumbnail -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="operation-img-container" style="height: 180px;">
            <img src="images/alfakhera-img-5.jpeg" alt="Automotive Sourcing & Parts" class="operation-img">
            <span class="operation-badge">Automotive</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('home_sol_auto_title', 'Automotive Parts & Systems'); ?></h3>
            <p class="card-desc">
              <?php echo __('home_sol_auto_desc', 'Sourcing of Genuine, OEM, and Aftermarket components for Toyota, Suzuki, Mercedes-Benz, BYD, GAC, Land Rover, and Kia. VIN-based accurate identification and multi-item project orders.'); ?>
            </p>
            <div style="margin-top: 16px;">
              <a href="automotive" class="btn btn-outline btn-sm" style="width: 100%;">
                <?php echo __('btn_view_more', 'Explore Automotive'); ?>
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Petrochemical Card with Real Thumbnail -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="operation-img-container" style="height: 180px;">
            <img src="images/alfakhera-img-3.jpeg" alt="Petrochemical Equipment Loading" class="operation-img">
            <span class="operation-badge">Petrochemical</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('home_sol_petro_title', 'Petrochemical & Industrial Supply'); ?></h3>
            <p class="card-desc">
              <?php echo __('home_sol_petro_desc', 'Instrumentation, PLC & DCS automation systems, heavy industrial valves, pumps, compressors, switchgear, explosion-proof cables, and MRO shutdown turnaround support.'); ?>
            </p>
            <div style="margin-top: 16px;">
              <a href="petrochemical" class="btn btn-outline btn-sm" style="width: 100%;">
                <?php echo __('btn_view_more', 'Explore Petrochemical'); ?>
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Global Sourcing Card with Real Thumbnail -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="operation-img-container" style="height: 180px;">
            <img src="images/alfakhera-img-10.jpeg" alt="Global Sourcing & Consolidation" class="operation-img">
            <span class="operation-badge">Global Hubs</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('home_sol_sourcing_title', 'Multi-Country Global Sourcing'); ?></h3>
            <p class="card-desc">
              <?php echo __('home_sol_sourcing_desc', 'Direct access to manufacturers and authorized distributor networks across the UAE, China, Japan, Germany, India, South Korea, and Turkey with consolidated multi-origin shipping.'); ?>
            </p>
            <div style="margin-top: 16px;">
              <a href="sourcing" class="btn btn-outline btn-sm" style="width: 100%;">
                <?php echo __('btn_view_more', 'View Sourcing Hubs'); ?>
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Logistics Card with Real Thumbnail -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="operation-img-container" style="height: 180px;">
            <img src="images/alfakhera-img-15.jpeg" alt="Freight & Logistics" class="operation-img">
            <span class="operation-badge">Multimodal</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('home_sol_logistics_title', 'Air, Sea, Rail & Road Freight'); ?></h3>
            <p class="card-desc">
              <?php echo __('home_sol_logistics_desc', 'Comprehensive multimodal transportation: Ocean FCL/LCL, express air freight, cross-border road logistics, bonded warehousing in Dubai, and seamless customs documentation.'); ?>
            </p>
            <div style="margin-top: 16px;">
              <a href="logistics" class="btn btn-outline btn-sm" style="width: 100%;">
                <?php echo __('btn_view_more', 'View Freight Solutions'); ?>
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>

        <!-- DG & Special Cargo with Real Thumbnail -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="operation-img-container" style="height: 180px;">
            <img src="images/alfakhera-img-16.jpeg" alt="DG Cargo Crated" class="operation-img">
            <span class="operation-badge">DG & Special</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('home_sol_dg_title', 'DG & Hazardous Special Cargo'); ?></h3>
            <p class="card-desc">
              <?php echo __('home_sol_dg_desc', 'Certified handling of Lithium & EV automotive batteries, chemical lubricants, hazardous materials, and oversized sensitive industrial machinery with full IATA/IMDG compliance.'); ?>
            </p>
            <div style="margin-top: 16px;">
              <a href="dg-cargo" class="btn btn-outline btn-sm" style="width: 100%;">
                <?php echo __('btn_view_more', 'Special Cargo Protocols'); ?>
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>

        <!-- 12-Step Procurement with Real Thumbnail -->
        <div class="card card-machined" style="overflow: hidden; padding: 0;">
          <div class="operation-img-container" style="height: 180px;">
            <img src="images/alfakhera-img-11.jpeg" alt="Quality Verified Crating" class="operation-img">
            <span class="operation-badge">12-Step Audit</span>
          </div>
          <div style="padding: 24px;">
            <h3 class="card-title"><?php echo __('home_sol_proc_title', 'A to Z Door-to-Door Delivery'); ?></h3>
            <p class="card-desc">
              <?php echo __('home_sol_proc_desc', 'Our structured 12-step procurement timeline guarantees factory audits, technical inspection, strict export paperwork, and transparent shipment monitoring from inception to arrival.'); ?>
            </p>
            <div style="margin-top: 16px;">
              <a href="procurement" class="btn btn-outline btn-sm" style="width: 100%;">
                <?php echo __('btn_view_more', '12-Step Workflow'); ?>
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Real Operational Showcase & Video Highlights -->
  <section class="section section-dark" style="background-color: #0E1217;">
    <div class="container">
      <div class="section-header text-center">
        <span class="section-tag" style="color: var(--color-secondary);"><?php echo __('home_ops_tag', 'Operational Ground Truth'); ?></span>
        <h2 class="section-title"><?php echo __('home_ops_title', 'Live Field Operations, Crating & Logistics Execution'); ?></h2>
        <p class="section-desc">
          <?php echo __('home_ops_desc', 'Real photographic evidence of container stuffing, heavy fabrication rigging, authorized dealer parts packaging, and export consolidation.'); ?>
        </p>
      </div>

      <!-- Real Field Photos Grid -->
      <div class="operations-gallery" style="margin-bottom: 48px;">
        
        <div class="operation-item">
          <div class="operation-img-container">
            <img src="images/alfakhera-img-2.jpeg" alt="Industrial Fabrication Crane Rigging" class="operation-img">
            <span class="operation-badge">Heavy Industry</span>
          </div>
          <div class="operation-body">
            <h4 class="operation-title">Heavy Equipment Crane Rigging</h4>
            <p class="operation-desc">Heavy frame rigging & 40ft container stuffing at specialized global storage fabrication plant.</p>
          </div>
        </div>

        <div class="operation-item">
          <div class="operation-img-container">
            <img src="images/alfakhera-img-1.jpeg" alt="Suzuki Genuine Export Packaging" class="operation-img">
            <span class="operation-badge">OEM Genuine</span>
          </div>
          <div class="operation-body">
            <h4 class="operation-title">Suzuki Genuine Parts Export</h4>
            <p class="operation-desc">Factory-sealed Suzuki original parts with specialized glass & fragile cargo protective wrap.</p>
          </div>
        </div>

        <div class="operation-item">
          <div class="operation-img-container">
            <img src="images/alfakhera-img-21.jpeg" alt="GAC Motor OEM Parts Pallet" class="operation-img">
            <span class="operation-badge">Pallet Sorting</span>
          </div>
          <div class="operation-body">
            <h4 class="operation-title">GAC OEM Component Palletizing</h4>
            <p class="operation-desc">Quality audit and export palletization of electronic & mechanical vehicle assemblies.</p>
          </div>
        </div>

        <div class="operation-item">
          <div class="operation-img-container">
            <img src="images/alfakhera-img-14.jpeg" alt="Express Air Freight Packages" class="operation-img">
            <span class="operation-badge">Air Express</span>
          </div>
          <div class="operation-body">
            <h4 class="operation-title">Barcoded Express Freight</h4>
            <p class="operation-desc">Air express package tracking tags and secure weather-sealed transit wrapping.</p>
          </div>
        </div>

      </div>

      <!-- Video Presentation Box -->
      <div class="grid grid-2" style="align-items: center; gap: 40px;">
        <div>
          <span class="badge badge-red" style="margin-bottom: 12px;">Live Operational Media</span>
          <h3 style="color: #FFFFFF; font-size: 1.8rem; margin-bottom: 16px;">High-Standard Consolidation & Factory Verification in Action</h3>
          <p style="color: var(--color-steel); font-size: 0.95rem; line-height: 1.7; margin-bottom: 20px;">
            Watch our on-site team verify container loading, cargo securing, and structural bracing. We ensure every shipment leaves the origin facility completely weatherproofed and secured for rough international transit.
          </p>
          <ul style="display: flex; flex-direction: column; gap: 12px; font-size: 0.875rem; color: var(--color-steel); margin-bottom: 24px;">
            <li style="display: flex; gap: 10px; align-items: center;">
              <span class="material-symbols-outlined" style="color: var(--color-secondary);">check_circle</span>
              <span>100% Pre-Shipment Visual & Dimensional Inspection</span>
            </li>
            <li style="display: flex; gap: 10px; align-items: center;">
              <span class="material-symbols-outlined" style="color: var(--color-secondary);">check_circle</span>
              <span>Heavy-Duty Crate Reinforcement for Sea & Air Cargo</span>
            </li>
            <li style="display: flex; gap: 10px; align-items: center;">
              <span class="material-symbols-outlined" style="color: var(--color-secondary);">check_circle</span>
              <span>Direct Photo & Video Verification Logs Sent to Client</span>
            </li>
          </ul>
          <a href="procurement" class="btn btn-secondary">
            <span class="material-symbols-outlined">verified</span>
            Explore Our 12-Step Audit
          </a>
        </div>

        <div>
          <div class="video-showcase-box">
            <div class="video-container">
              <video controls preload="metadata" poster="images/alfakhera-img-2.jpeg">
                <source src="images/alfakhera-video-1.mp4" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
            <div class="video-meta">
              <div style="font-size: 0.875rem; color: #FFFFFF; font-weight: 600;">
                <span class="material-symbols-outlined" style="font-size: 18px; color: var(--color-secondary); vertical-align: middle; margin-right: 4px;">play_circle</span>
                Container Stuffing & Fabrication Loading
              </div>
              <span class="badge badge-dark">Field Video</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Vendor Compliance & Brand Notice Bar -->
  <section class="section-alt" style="padding: 40px 0;">
    <div class="container">
      <div class="vendor-compliance-banner" style="margin-bottom: 0;">
        <span class="material-symbols-outlined compliance-icon">shield</span>
        <div class="compliance-text">
          <h4><?php echo __('vendor_compliance_title', 'Authorized Vendor Relationships & Sourcing Integrity'); ?></h4>
          <p>
            <?php echo __('vendor_compliance_text', 'ALJAWDA ALFAKHERA is registered as a supplier/vendor with authorized Toyota and Suzuki dealer networks and maintains active direct sourcing channels with vetted manufacturers, OEM suppliers, and certified distributors in China, Japan, India, Germany, and the UAE.'); ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner -->
  <section class="section" style="background-color: var(--color-surface); text-align: center; border-bottom: 1px solid var(--color-border);">
    <div class="container" style="max-width: 800px;">
      <span class="badge badge-red" style="margin-bottom: 12px;">Ready to Streamline Your Procurement?</span>
      <h2 style="margin-bottom: 16px;">Request a Direct Quotation or Schedule a Consultation</h2>
      <p style="font-size: 1.05rem; margin-bottom: 24px; color: var(--color-text-muted);">
        Submit your part lists, BOM spreadsheets, or technical drawings for an immediate factory-backed quote and lead-time analysis.
      </p>
      <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="contact" class="btn btn-secondary btn-lg">
          <span class="material-symbols-outlined">description</span>
          <?php echo __('btn_submit_rfq', 'Open RFQ Portal'); ?>
        </a>
        <a href="https://wa.me/<?php echo SITE_WHATSAPP_RAW; ?>?text=Hello%20ALJAWDA%20ALFAKHERA,%20I%20would%20like%20to%20request%20a%20quotation." target="_blank" class="btn btn-whatsapp btn-lg">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.92-9.91-9.92z"/></svg>
          <?php echo __('btn_chat_whatsapp', 'Direct WhatsApp Desk'); ?>
        </a>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
