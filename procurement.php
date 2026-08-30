<?php
require_once __DIR__ . '/includes/header.php';
?>

  <!-- Page Hero -->
  <section class="page-hero hero-with-bg" style="background-image: url('images/alfakhera-img-11.jpeg');">
    <div class="hero-backdrop-glow"></div>
    <div class="hero-grid-pattern"></div>
    <div class="container">
      <div class="breadcrumbs">
        <a href="./"><?php echo __('nav_home', 'Home'); ?></a>
        <span>/</span>
        <a href="#"><?php echo __('nav_core_solutions', 'Core Solutions'); ?></a>
        <span>/</span>
        <span style="color: #FFFFFF;"><?php echo __('nav_procurement', '12-Step Procurement Process'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('proc_hero_badge', 'Systematic Quality Assurance Protocol'); ?></span>
      <h1 class="hero-title"><?php echo __('proc_hero_title', 'Our Proven 12-Step Procurement Methodology'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('proc_hero_subtitle', 'A transparent, structured, and auditable end-to-end purchasing process ensuring compliance, price optimization, physical verification, and secure cross-border delivery.'); ?>
      </p>
    </div>
  </section>

  <!-- 12-Step Timeline Grid -->
  <section class="section">
    <div class="container">
      <div class="section-header text-center">
        <span class="section-tag">Auditable Purchasing Protocol</span>
        <h2 class="section-title">The Complete A-to-Z Execution Workflow</h2>
      </div>

      <div class="grid grid-3" style="gap: 24px;">
        
        <div class="card card-machined">
          <div class="badge badge-red" style="margin-bottom: 12px;">Stage 01</div>
          <h3 class="card-title"><?php echo __('proc_stage_1', 'Stage 1: Technical Requirement Analysis & RFQ Review'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_1_d', 'Detailed analysis of client BOM, technical datasheets, OEM part numbers, and quality specifications.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 02</div>
          <h3 class="card-title"><?php echo __('proc_stage_2', 'Stage 2: Multi-Jurisdiction Supplier Sourcing'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_2_d', 'Cross-referencing requests across vetted manufacturers in UAE, China, Japan, Germany, India, Korea, and Turkey.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 03</div>
          <h3 class="card-title"><?php echo __('proc_stage_3', 'Stage 3: Commercial & Technical Evaluation'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_3_d', 'Comparative quote analysis, lead time benchmarking, and formulation of the best commercial proposal.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 04</div>
          <h3 class="card-title"><?php echo __('proc_stage_4', 'Stage 4: Proforma Invoice & Contract Issuance'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_4_d', 'Formal PI issuance detailing Incoterms (EXW, FOB, CIF, DDP), payment milestones, and technical specifications.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 05</div>
          <h3 class="card-title"><?php echo __('proc_stage_5', 'Stage 5: Secure Financial Escrow & Order Placement'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_5_d', 'Payment confirmation and binding production/procurement orders placed with authorized factories.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 06</div>
          <h3 class="card-title"><?php echo __('proc_stage_6', 'Stage 6: Factory Production & Milestone Monitoring'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_6_d', 'Active monitoring of manufacturing progress with milestone tracking and expediting.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 07</div>
          <h3 class="card-title"><?php echo __('proc_stage_7', 'Stage 7: Pre-Shipment Physical & Dimensional Inspection'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_7_d', 'Comprehensive on-site inspection, quantity check, visual defect audit, and Mill Certificate verification.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 08</div>
          <h3 class="card-title"><?php echo __('proc_stage_8', 'Stage 8: Export Packaging, Crating & DG Marking'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_8_d', 'Heavy-duty seaworthy wooden crating, UN hazardous packaging, barcoding, and weatherproof sealing.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 09</div>
          <h3 class="card-title"><?php echo __('proc_stage_9', 'Stage 9: Export Customs Clearance & Documentation'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_9_d', 'Issuance of Certificate of Origin, Commercial Invoice, Packing List, BL/AWB, and compliance certificates.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 10</div>
          <h3 class="card-title"><?php echo __('proc_stage_10', 'Stage 10: Multimodal Freight Execution'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_10_d', 'Dispatch via premium air freight carriers or top-tier ocean shipping lines with continuous GPS tracking.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-dark" style="margin-bottom: 12px;">Stage 11</div>
          <h3 class="card-title"><?php echo __('proc_stage_11', 'Stage 11: Destination Customs & Bonded Handling'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_11_d', 'Import clearance processing, tariff code filing, and bonded transit management.'); ?></p>
        </div>

        <div class="card card-machined">
          <div class="badge badge-red" style="margin-bottom: 12px;">Stage 12</div>
          <h3 class="card-title"><?php echo __('proc_stage_12', 'Stage 12: Final Handover & Inspection Sign-Off'); ?></h3>
          <p class="card-desc"><?php echo __('proc_stage_12_d', 'Safe physical delivery to client warehouse or jobsite with formal handover sign-off and warranty activation.'); ?></p>
        </div>

      </div>
    </div>
  </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
