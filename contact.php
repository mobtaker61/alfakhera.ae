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
        <span style="color: #FFFFFF;"><?php echo __('nav_contact', 'Contact Us & RFQ'); ?></span>
      </div>
      <span class="badge badge-red" style="margin-bottom: 12px;"><?php echo __('contact_hero_badge', 'Direct Procurement Inquiries'); ?></span>
      <h1 class="hero-title"><?php echo __('contact_hero_title', 'Connect with Our Global Procurement Desk'); ?></h1>
      <p class="hero-subtitle">
        <?php echo __('contact_hero_subtitle', 'Contact our Dubai Headquarters for formal quotations, supplier verification requests, or to schedule a meeting at the Frankfurt International Exhibition 2026.'); ?>
      </p>
    </div>
  </section>

  <!-- Contact & RFQ Grid -->
  <section class="section">
    <div class="container">
      <div class="grid grid-2" style="gap: 40px;">
        
        <!-- RFQ Form Column -->
        <div>
          <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 32px; box-shadow: var(--shadow-md);">
            <h2 style="font-size: 1.4rem; margin-bottom: 8px;"><?php echo __('contact_form_title', 'Submit Request for Quotation (RFQ)'); ?></h2>
            <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 24px;">
              <?php echo __('contact_form_desc', 'Fill out your project specifications. Our engineering and procurement team will respond within 24 hours with an initial evaluation.'); ?>
            </p>

            <form id="rfqForm" onsubmit="event.preventDefault(); window.submitRfqForm();">
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label"><?php echo __('contact_name', 'Full Name'); ?> *</label>
                  <input type="text" id="rfqName" class="form-control" placeholder="<?php echo __('contact_name_ph', 'e.g. John Doe'); ?>" required>
                </div>
                <div class="form-group">
                  <label class="form-label"><?php echo __('contact_company', 'Company Name'); ?> *</label>
                  <input type="text" id="rfqCompany" class="form-control" placeholder="<?php echo __('contact_company_ph', 'e.g. Industrial Solutions LLC'); ?>" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label"><?php echo __('contact_email', 'Corporate Email'); ?> *</label>
                  <input type="email" id="rfqEmail" class="form-control" placeholder="<?php echo __('contact_email_ph', 'e.g. procurement@company.com'); ?>" required>
                </div>
                <div class="form-group">
                  <label class="form-label"><?php echo __('contact_phone', 'Phone / WhatsApp'); ?> *</label>
                  <input type="text" id="rfqPhone" class="form-control" placeholder="<?php echo __('contact_phone_ph', 'e.g. +971 50 123 4567'); ?>" required>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label"><?php echo __('contact_service', 'Primary Service Required'); ?> *</label>
                <select id="rfqService" class="form-control" required>
                  <option value="automotive"><?php echo __('contact_service_opt1', 'Automotive Parts & Systems'); ?></option>
                  <option value="petrochemical"><?php echo __('contact_service_opt2', 'Petrochemical & Industrial Supply'); ?></option>
                  <option value="sourcing"><?php echo __('contact_service_opt3', 'Multi-Country Global Sourcing'); ?></option>
                  <option value="logistics"><?php echo __('contact_service_opt4', 'Logistics & Multimodal Transport'); ?></option>
                  <option value="dg-cargo"><?php echo __('contact_service_opt5', 'Dangerous Goods & Battery Logistics'); ?></option>
                  <option value="exhibition"><?php echo __('contact_service_opt6', 'Frankfurt Exhibition B2B Meeting'); ?></option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label"><?php echo __('contact_message', 'Bill of Materials (BOM) / Part Numbers / Details'); ?> *</label>
                <textarea id="rfqMessage" class="form-control" rows="4" placeholder="<?php echo __('contact_message_ph', 'Please specify part numbers, quantities, target origin, and destination port...'); ?>" required></textarea>
              </div>

              <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 24px;">
                <button type="submit" class="btn btn-secondary">
                  <span class="material-symbols-outlined">send</span>
                  <?php echo __('contact_btn_submit', 'Submit RFQ to Procurement Desk'); ?>
                </button>
                <button type="button" onclick="window.sendWhatsAppRfq();" class="btn btn-whatsapp">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.92-9.91-9.92z"/></svg>
                  <?php echo __('contact_btn_whatsapp', 'Submit via WhatsApp Directly'); ?>
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Corporate Contact Details Column -->
        <div>
          <div style="background-color: #10141D; border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 32px; color: #FFFFFF;">
            <span class="badge badge-red" style="margin-bottom: 12px;">Dubai Global HQ</span>
            <h3 style="font-size: 1.4rem; margin-bottom: 20px; color: #FFFFFF;"><?php echo SITE_NAME; ?></h3>

            <div style="display: flex; flex-direction: column; gap: 20px; font-size: 0.9375rem;">
              <div style="display: flex; gap: 14px; align-items: flex-start;">
                <span class="material-symbols-outlined" style="color: var(--color-secondary); font-size: 22px;">location_on</span>
                <div>
                  <strong style="display: block; color: #FFFFFF; margin-bottom: 4px;"><?php echo __('about_identity_hq', 'Global Headquarters'); ?></strong>
                  <span style="color: var(--color-steel); font-size: 0.875rem;"><?php echo SITE_ADDRESS; ?></span>
                </div>
              </div>

              <div style="display: flex; gap: 14px; align-items: flex-start;">
                <span class="material-symbols-outlined" style="color: var(--color-secondary); font-size: 22px;">person</span>
                <div>
                  <strong style="display: block; color: #FFFFFF; margin-bottom: 4px;"><?php echo __('about_identity_md', 'Managing Director'); ?></strong>
                  <span style="color: var(--color-steel); font-size: 0.875rem;"><?php echo SITE_DIRECTOR; ?></span>
                </div>
              </div>

              <div style="display: flex; gap: 14px; align-items: flex-start;">
                <span class="material-symbols-outlined" style="color: var(--color-secondary); font-size: 22px;">mail</span>
                <div>
                  <strong style="display: block; color: #FFFFFF; margin-bottom: 4px;"><?php echo __('contact_email', 'Corporate Email'); ?></strong>
                  <a href="mailto:<?php echo SITE_EMAIL; ?>" style="color: var(--color-secondary);"><?php echo SITE_EMAIL; ?></a>
                </div>
              </div>

              <div style="display: flex; gap: 14px; align-items: flex-start;">
                <span class="material-symbols-outlined" style="color: var(--color-secondary); font-size: 22px;">call</span>
                <div>
                  <strong style="display: block; color: #FFFFFF; margin-bottom: 4px;"><?php echo __('contact_phone', 'Phone & WhatsApp'); ?></strong>
                  <a href="tel:<?php echo str_replace(' ', '', SITE_PHONE); ?>" style="color: #FFFFFF;"><?php echo SITE_PHONE; ?></a><br>
                  <span style="font-size: 0.8125rem; color: var(--color-steel);">WhatsApp: <?php echo SITE_WHATSAPP; ?></span>
                </div>
              </div>

              <div style="display: flex; gap: 14px; align-items: flex-start;">
                <span class="material-symbols-outlined" style="color: var(--color-secondary); font-size: 22px;">schedule</span>
                <div>
                  <strong style="display: block; color: #FFFFFF; margin-bottom: 4px;"><?php echo __('contact_hours_title', 'Business Hours & Timezone'); ?></strong>
                  <span style="color: var(--color-steel); font-size: 0.875rem;"><?php echo __('contact_hours_val', 'Monday – Friday: 08:30 – 18:00 (GST / UTC+4)'); ?></span>
                </div>
              </div>
            </div>

            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
              <span class="badge badge-dark" style="margin-bottom: 8px;"><?php echo EXHIBITION_TITLE; ?></span>
              <p style="font-size: 0.8125rem; color: var(--color-steel); line-height: 1.6;">
                <?php echo EXHIBITION_DESC; ?>
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <script src="js/rfq.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
