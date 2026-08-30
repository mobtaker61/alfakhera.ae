<?php
require_once __DIR__ . '/config.php';
?>
  <!-- Global Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        
        <!-- Brand Summary -->
        <div class="footer-brand">
          <div class="brand-logo" style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <img src="images/logo-icon.png" alt="ALJAWDA ALFAKHERA Emblem" style="height: 42px; width: auto;">
            <div class="brand-text">
              <span class="brand-name" style="color: #FFFFFF;">ALJAWDA ALFAKHERA</span>
              <span class="brand-tagline" style="color: var(--color-steel);">FOR MARKETING & PR L.L.C.</span>
            </div>
          </div>
          <p>
            <?php echo __('footer_about_text', 'International Procurement, Export & Supply Chain Solutions. Headquartered in Downtown Dubai, connecting international buyers with verified manufacturers and OEM supply channels worldwide.'); ?>
          </p>
          <div style="font-size: 0.8125rem; color: var(--color-steel-light);">
            <strong><?php echo __('footer_md_label', 'Managing Director'); ?>:</strong> <?php echo SITE_DIRECTOR; ?>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h4 class="footer-heading"><?php echo __('nav_core_solutions', 'Navigation'); ?></h4>
          <ul class="footer-links">
            <li><a href="<?php echo url('index'); ?>" class="footer-link"><?php echo __('nav_home', 'Home'); ?></a></li>
            <li><a href="<?php echo url('about'); ?>" class="footer-link"><?php echo __('nav_about_us', 'About Us'); ?></a></li>
            <li><a href="<?php echo url('sourcing'); ?>" class="footer-link"><?php echo __('nav_global_sourcing', 'Global Sourcing Network'); ?></a></li>
            <li><a href="<?php echo url('industries'); ?>" class="footer-link"><?php echo __('nav_industries', 'Industries Served'); ?></a></li>
            <li><a href="<?php echo url('projects'); ?>" class="footer-link"><?php echo __('nav_projects', 'Projects & Capabilities'); ?></a></li>
            <li><a href="<?php echo url('contact'); ?>" class="footer-link"><?php echo __('nav_contact', 'Contact & RFQ'); ?></a></li>
          </ul>
        </div>

        <!-- Solutions Links -->
        <div>
          <h4 class="footer-heading"><?php echo __('nav_core_solutions', 'Solutions'); ?></h4>
          <ul class="footer-links">
            <li><a href="<?php echo url('automotive'); ?>" class="footer-link"><?php echo __('nav_automotive', 'Automotive Solutions'); ?></a></li>
            <li><a href="<?php echo url('petrochemical'); ?>" class="footer-link"><?php echo __('nav_petrochemical', 'Petrochemical & Industrial'); ?></a></li>
            <li><a href="<?php echo url('procurement'); ?>" class="footer-link"><?php echo __('nav_procurement', '12-Step Procurement'); ?></a></li>
            <li><a href="<?php echo url('logistics'); ?>" class="footer-link"><?php echo __('nav_logistics', 'Logistics Solutions'); ?></a></li>
            <li><a href="<?php echo url('dg-cargo'); ?>" class="footer-link"><?php echo __('nav_dg_cargo', 'DG & Special Cargo'); ?></a></li>
          </ul>
        </div>

        <!-- Contact Coordinates -->
        <div>
          <h4 class="footer-heading">Dubai Head Office</h4>
          <div class="footer-contact-item">
            <span class="material-symbols-outlined">location_on</span>
            <div>
              <?php echo SITE_ADDRESS; ?>
            </div>
          </div>
          <div class="footer-contact-item">
            <span class="material-symbols-outlined">mail</span>
            <div>
              <a href="mailto:<?php echo SITE_EMAIL; ?>" style="color: #FFFFFF;"><?php echo SITE_EMAIL; ?></a>
            </div>
          </div>
          <div class="footer-contact-item">
            <span class="material-symbols-outlined">call</span>
            <div>
              <a href="tel:<?php echo str_replace(' ', '', SITE_PHONE); ?>" style="color: #FFFFFF;"><?php echo SITE_PHONE; ?></a><br>
              <span style="font-size: 0.75rem; color: var(--color-steel);">WhatsApp: <?php echo SITE_WHATSAPP; ?></span>
            </div>
          </div>
        </div>

      </div>

      <!-- Legal Compliance Box -->
      <div class="footer-disclaimer-box">
        <strong>Vendor Status & Compliance Notice:</strong> <?php echo __('vendor_disclaimer_note', 'ALJAWDA ALFAKHERA FOR MARKETING & PR L.L.C. is an independent international procurement and supply chain management company registered in Dubai, UAE. The company is registered as a supplier/vendor with authorized Toyota and Suzuki dealer networks and maintains active sourcing channels with manufacturers, OEM suppliers, and distributors in China, Japan, India, Germany, and the UAE. All brand names, trademarks, and logos are the property of their respective owners and are referenced solely for technical parts identification.'); ?>
      </div>

      <!-- Bottom Bar -->
      <div class="footer-bottom">
        <div class="container">
          <div>
            &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?> <?php echo __('footer_rights', 'All rights reserved.'); ?>
          </div>
          <div style="display: flex; gap: 16px;">
            <span><?php echo __('footer_license', 'Dubai Commercial License Registered'); ?></span>
            <span>•</span>
            <span><?php echo EXHIBITION_TITLE; ?></span>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Floating WhatsApp CTA -->
  <a href="https://wa.me/<?php echo SITE_WHATSAPP_RAW; ?>?text=Hello%20ALJAWDA%20ALFAKHERA,%20I%20would%20like%20to%20inquire%20about%20your%20services." target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp">
    <div class="whatsapp-tooltip"><?php echo __('btn_chat_whatsapp', 'Chat with Procurement Desk'); ?></div>
    <svg viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.92-9.91-9.92z"/></svg>
  </a>

  <!-- JavaScript -->
  <script src="js/main.js"></script>
</body>
</html>
