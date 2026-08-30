/**
 * ALJAWDA ALFAKHERA - Interactive Global Sourcing Map Component
 * Hubs: UAE, China, Japan, India, Germany, South Korea, Turkey
 */

document.addEventListener('DOMContentLoaded', () => {
  initSourcingMap();
});

const SOURCING_HUBS = {
  uae: {
    name: 'United Arab Emirates (Dubai HQ)',
    coords: { top: '40.4%', left: '64.2%' },
    flag: '🇦🇪',
    role: 'Global Commercial HQ, Re-Export Hub & Customs Clearance',
    capabilities: [
      'Central Procurement & Financial Settlement',
      'JAFZA / DAFZA Bonded Warehousing & Consolidation',
      'Authorized Vendor Relations with Toyota & Suzuki Dealer Networks',
      'Air Freight Express via DXB & DWC, Ocean via Jebel Ali Port'
    ]
  },
  china: {
    name: 'China (Shenzhen, Ningbo, Shanghai)',
    coords: { top: '31.8%', left: '75.9%' },
    flag: '🇨🇳',
    role: 'OEM & Aftermarket Manufacturing, Electronics & Petrochemical Hardware',
    capabilities: [
      'High-Volume Automotive Aftermarket & OEM Body Parts',
      'Industrial Valves, Actuators & Switchgear Sourcing',
      'Lithium Battery & DG Certified Packaging Facilities',
      'Factory Audits, Pre-Shipment Inspection & Consolidation'
    ]
  },
  japan: {
    name: 'Japan (Tokyo, Nagoya, Osaka)',
    coords: { top: '29.9%', left: '85.5%' },
    flag: '🇯🇵',
    role: 'Genuine Japanese Automotive Parts & Precision Electronics',
    capabilities: [
      'Genuine Toyota, Lexus, Suzuki, Nissan, Honda OEM Sourcing',
      'VIN-Matched Engineering Components & Hybrid Inverters',
      'PLC & DCS Automation Systems (Omron, Mitsubishi, Yokogawa)',
      'Direct Factory Access & Strict Japanese Quality Standards'
    ]
  },
  germany: {
    name: 'Germany (Frankfurt, Stuttgart, Hamburg)',
    coords: { top: '20.4%', left: '51.9%' },
    flag: '🇩🇪',
    role: 'European Automotive OEM, Heavy Industrial & Petrochemical Instrumentation',
    capabilities: [
      'Genuine Mercedes-Benz, BMW, Porsche & VAG Components',
      'High-Precision Industrial Pumps, Turbines & Valves',
      'Refinery Instrumentation & Explosion-Proof Electrical Systems',
      'Direct Gateway for European EPC Contracts & Frankfurt Hub'
    ]
  },
  india: {
    name: 'India (Mumbai, Chennai, Pune)',
    coords: { top: '42.3%', left: '72.1%' },
    flag: '🇮🇳',
    role: 'Automotive Assemblies, Castings & Petrochemical Engineering Consumables',
    capabilities: [
      'Maruti Suzuki & Commercial Vehicle Spare Parts Sourcing',
      'Industrial Flanges, Forgings, Fasteners & Welded Assemblies',
      'Refinery Maintenance & Turnaround Consumables',
      'Cost-Optimized Heavy Mechanical Manufacturing'
    ]
  },
  korea: {
    name: 'South Korea (Seoul, Busan, Ulsan)',
    coords: { top: '31.2%', left: '83.2%' },
    flag: '🇰🇷',
    role: 'Hyundai/Kia Genuine Parts, Advanced Lithium Batteries & Marine Spares',
    capabilities: [
      'Genuine Mobis (Hyundai / Kia) Original Spare Parts',
      'Advanced Automotive Lithium Cells & Battery Modules',
      'Heavy Machinery & Industrial Shipbuilding Components',
      'Busan Ocean Port Direct Express Shipments'
    ]
  },
  turkey: {
    name: 'Turkey (Istanbul, Bursa, Izmir)',
    coords: { top: '29.4%', left: '58.6%' },
    flag: '🇹🇷',
    role: 'Eurasian Automotive Sub-assemblies, Commercial Truck Spares & Industrial Hoses',
    capabilities: [
      'Commercial Truck & Heavy Equipment Aftermarket Parts',
      'Hydraulic, Pneumatic & Industrial Hose Assemblies',
      'Fast-Transit Road & Multimodal Freight to Middle East / Europe',
      'Strategic Eurasian Supply Chain Bridge'
    ]
  }
};

function initSourcingMap() {
  const mapContainer = document.querySelector('.map-container');
  const detailsPanel = document.querySelector('.hub-details-panel');
  const hubButtons = document.querySelectorAll('[data-hub]');

  if (!mapContainer) return;

  // Function to highlight and display hub
  function selectHub(hubKey) {
    const data = SOURCING_HUBS[hubKey];
    if (!data) return;

    // Update active pin
    document.querySelectorAll('.map-pin').forEach(pin => {
      if (pin.getAttribute('data-hub') === hubKey) {
        pin.classList.add('active');
      } else {
        pin.classList.remove('active');
      }
    });

    // Update active button
    hubButtons.forEach(btn => {
      if (btn.getAttribute('data-hub') === hubKey) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });

    // Update details card if present
    if (detailsPanel) {
      detailsPanel.innerHTML = `
        <div class="card card-machined" style="animation: fadeIn 0.3s ease;">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; border-bottom: 1px solid var(--color-border); padding-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <span style="font-size: 2rem;">${data.flag}</span>
              <div>
                <h3 style="margin: 0; font-size: 1.3rem;">${data.name}</h3>
                <span style="font-size: 0.8125rem; color: var(--color-secondary); font-weight: 600; text-transform: uppercase;">${data.role}</span>
              </div>
            </div>
            <span class="badge badge-dark">Active Sourcing Channel</span>
          </div>
          <p style="font-size: 0.9375rem; color: var(--color-text-main); margin-bottom: 16px;">
            ALJAWDA ALFAKHERA maintains vetted direct relationships with verified factories, Tier-1 OEM suppliers, and certified distribution networks in this jurisdiction.
          </p>
          <h4 style="font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px; color: var(--color-primary);">Core Sourcing & Logistics Capabilities:</h4>
          <ul class="country-spec-list" style="margin-bottom: 20px;">
            ${data.capabilities.map(cap => `
              <li class="country-spec-item">
                <span class="material-symbols-outlined">check_circle</span>
                <span>${cap}</span>
              </li>
            `).join('')}
          </ul>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="contact.html?country=${hubKey}" class="btn btn-primary btn-sm">Request Sourcing Quote</a>
            <a href="https://wa.me/971501001954?text=${encodeURIComponent('Inquiry regarding sourcing from ' + data.name)}" target="_blank" class="btn btn-whatsapp btn-sm">
              WhatsApp Hub Desk
            </a>
          </div>
        </div>
      `;
    }
  }

  // Bind clicks
  document.querySelectorAll('.map-pin, [data-hub]').forEach(el => {
    el.addEventListener('click', (e) => {
      const hubKey = el.getAttribute('data-hub');
      if (hubKey) {
        selectHub(hubKey);
      }
    });
  });

  // Default select UAE / China
  selectHub('uae');
}
