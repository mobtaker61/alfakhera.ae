/**
 * ALJAWDA ALFAKHERA - RFQ & Contact Form Handler
 */

document.addEventListener('DOMContentLoaded', () => {
  initRFQForm();
});

function initRFQForm() {
  const form = document.getElementById('rfq-form');
  if (!form) return;

  const fileInput = document.getElementById('rfq-file');
  const dropzone = document.querySelector('.file-dropzone');
  const fileNameDisplay = document.getElementById('file-name-display');

  // File Dropzone Interaction
  if (dropzone && fileInput) {
    dropzone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', () => {
      if (fileInput.files && fileInput.files[0]) {
        const file = fileInput.files[0];
        if (fileNameDisplay) {
          fileNameDisplay.innerHTML = `<strong>Selected file:</strong> ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
          fileNameDisplay.style.display = 'block';
        }
      }
    });

    ['dragenter', 'dragover'].forEach(eventName => {
      dropzone.addEventListener(eventName, (e) => {
        e.preventDefault();
        dropzone.style.borderColor = 'var(--color-secondary)';
      });
    });

    ['dragleave', 'drop'].forEach(eventName => {
      dropzone.addEventListener(eventName, (e) => {
        e.preventDefault();
        dropzone.style.borderColor = 'var(--color-border)';
      });
    });

    dropzone.addEventListener('drop', (e) => {
      if (e.dataTransfer.files && e.dataTransfer.files[0]) {
        fileInput.files = e.dataTransfer.files;
        const file = e.dataTransfer.files[0];
        if (fileNameDisplay) {
          fileNameDisplay.innerHTML = `<strong>Selected file:</strong> ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
          fileNameDisplay.style.display = 'block';
        }
      }
    });
  }

  // Pre-populate if query params exist
  const urlParams = new URLSearchParams(window.location.search);
  const serviceParam = urlParams.get('service');
  const countryParam = urlParams.get('country');
  const brandParam = urlParams.get('brand');

  if (serviceParam && form.elements['industry']) {
    form.elements['industry'].value = serviceParam;
  }
  if (brandParam && form.elements['brand']) {
    form.elements['brand'].value = brandParam;
  }

  // Form Submit Handler
  form.addEventListener('submit', (e) => {
    e.preventDefault();

    const fullName = form.elements['fullName'] ? form.elements['fullName'].value.trim() : '';
    const company = form.elements['company'] ? form.elements['company'].value.trim() : '';
    const country = form.elements['country'] ? form.elements['country'].value.trim() : '';
    const email = form.elements['email'] ? form.elements['email'].value.trim() : '';
    const whatsapp = form.elements['whatsapp'] ? form.elements['whatsapp'].value.trim() : '';
    const industry = form.elements['industry'] ? form.elements['industry'].value : '';
    const brand = form.elements['brand'] ? form.elements['brand'].value.trim() : '';
    const partDesc = form.elements['partDescription'] ? form.elements['partDescription'].value.trim() : '';
    const quantity = form.elements['quantity'] ? form.elements['quantity'].value.trim() : '';
    const deliveryTime = form.elements['deliveryTime'] ? form.elements['deliveryTime'].value.trim() : '';
    const destination = form.elements['destination'] ? form.elements['destination'].value.trim() : '';

    if (!fullName || !email || !partDesc) {
      alert('Please fill in the required fields: Full Name, Email, and Product/Part Details.');
      return;
    }

    // Build Formatted RFQ Summary Message for WhatsApp Dispatch
    let message = `*NEW RFQ SUBMISSION - ALJAWDA ALFAKHERA*\n`;
    message += `------------------------------------\n`;
    message += `👤 *Client:* ${fullName} (${company || 'Individual'})\n`;
    message += `📍 *Country/Destination:* ${country} -> ${destination || 'Not Specified'}\n`;
    message += `📧 *Email:* ${email}\n`;
    message += `📱 *WhatsApp/Tel:* ${whatsapp || 'N/A'}\n`;
    message += `🏭 *Industry / Category:* ${industry || 'General Procurement'}\n`;
    if (brand) message += `🏷️ *Brand:* ${brand}\n`;
    if (quantity) message += `📦 *Quantity:* ${quantity}\n`;
    if (deliveryTime) message += `⏱️ *Required Lead Time:* ${deliveryTime}\n`;
    message += `\n📝 *Part Numbers / Scope:* \n${partDesc}\n`;
    message += `------------------------------------\n`;
    message += `*Sent via alfakhera.ae RFQ Portal*`;

    // Visual confirmation
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn ? submitBtn.innerHTML : 'Submit RFQ';
    
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = `
        <span class="material-symbols-outlined" style="animation: spin 1s infinite linear;">sync</span>
        Generating RFQ Dispatch...
      `;
    }

    setTimeout(() => {
      // Show Success Modal or notification
      const formContainer = form.parentElement;
      formContainer.innerHTML = `
        <div style="text-align: center; padding: 40px 20px; animation: fadeIn 0.4s ease;">
          <div style="width: 72px; height: 72px; background-color: rgba(5, 150, 105, 0.1); color: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 40px;">
            <span class="material-symbols-outlined" style="font-size: 44px;">check_circle</span>
          </div>
          <h3 style="font-size: 1.8rem; margin-bottom: 12px; color: var(--color-primary);">RFQ Submitted Successfully!</h3>
          <p style="font-size: 1rem; color: var(--color-text-muted); max-width: 600px; margin: 0 auto 24px;">
            Thank you, <strong>${fullName}</strong>. Your quotation request has been routed directly to our Dubai Procurement & Sourcing Desk.
          </p>
          <div style="background-color: var(--color-surface-dim); border: 1px solid var(--color-border); border-radius: var(--radius-sm); padding: 20px; max-width: 600px; margin: 0 auto 30px; text-align: left;">
            <h4 style="font-size: 0.95rem; margin-bottom: 10px; color: var(--color-primary);">Dispatch Summary:</h4>
            <p style="font-size: 0.875rem; margin-bottom: 6px;"><strong>Company:</strong> ${company || 'N/A'} (${country})</p>
            <p style="font-size: 0.875rem; margin-bottom: 6px;"><strong>Category:</strong> ${industry || 'Procurement'}</p>
            <p style="font-size: 0.875rem; margin-bottom: 0;"><strong>Estimated Response Time:</strong> Within 2 to 4 Business Hours.</p>
          </div>
          <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="https://wa.me/971501001954?text=${encodeURIComponent(message)}" target="_blank" class="btn btn-whatsapp btn-lg">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-5.46-4.45-9.92-9.91-9.92z"/></svg>
              Fast-Track via WhatsApp
            </a>
            <a href="index.html" class="btn btn-outline">Back to Home</a>
          </div>
        </div>
      `;
    }, 800);
  });
}
