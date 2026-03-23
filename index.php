<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>FSPTech | Data & Security Services</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* All previous CSS styles remain unchanged */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background: #fbfdff; color: #1e2a44; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 32px; }
    .navbar { display: flex; align-items: center; justify-content: space-between; padding: 24px 0; border-bottom: 1px solid #eef2fc; background: rgba(255,255,255,0.9); backdrop-filter: blur(8px); position: sticky; top: 0; z-index: 100; }
    .logo { font-size: 1.8rem; font-weight: 700; color: #0a2942; }
    .logo span { color: #2b6ef0; }
    .nav-links { display: flex; gap: 2rem; font-weight: 500; }
    .nav-links a { text-decoration: none; color: #1e2f44; transition: 0.2s; }
    .nav-links a:hover { color: #2b6ef0; }
    .btn-outline { border: 1.5px solid #2b6ef0; background: transparent; padding: 8px 22px; border-radius: 40px; font-weight: 600; color: #2b6ef0; transition: 0.2s; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-outline:hover { background: #2b6ef0; color: white; }
    .service-section { padding: 80px 0; border-bottom: 1px solid #eef2fc; }
    .section-title { font-size: 3rem; font-weight: 700; margin-bottom: 1.5rem; background: linear-gradient(135deg, #0a2942, #2b6ef0); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .intro-text { font-size: 1.2rem; color: #3f5579; max-width: 800px; margin-bottom: 2rem; }
    .service-desc { margin-bottom: 2.5rem; color: #2c3e5c; }
    .grid-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; margin: 2rem 0; }
    .card { background: white; border-radius: 28px; padding: 1.8rem; box-shadow: 0 15px 30px -12px rgba(0,0,0,0.05); border: 1px solid #eef2fc; transition: 0.2s; }
    .card h3 { font-size: 1.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 10px; }
    .card h3 i { color: #2b6ef0; font-size: 1.8rem; }
    .card ul { list-style: none; padding-left: 0; }
    .card li { margin-bottom: 0.7rem; display: flex; align-items: flex-start; gap: 10px; }
    .card li i { color: #2b6ef0; font-size: 1rem; margin-top: 0.2rem; }
    .process-steps { display: flex; flex-wrap: wrap; gap: 1.5rem; margin: 2rem 0; }
    .step { flex: 1; background: #f8fbff; border-radius: 24px; padding: 1.5rem; text-align: center; }
    .step .step-number { background: #2b6ef0; color: white; width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; border-radius: 60px; font-weight: bold; margin-bottom: 1rem; }
    .cta-button { display: inline-block; background: #0a1b30; color: white; padding: 14px 38px; border-radius: 60px; font-weight: 600; text-decoration: none; transition: 0.2s; margin-top: 1rem; border: none; cursor: pointer; }
    .cta-button:hover { background: #2b6ef0; transform: translateY(-2px); box-shadow: 0 12px 20px -8px #2b6ef0; }
    footer { background: #0d1d32; color: #b3cef0; padding: 40px 0; text-align: center; margin-top: 60px; }
    .footer-content { max-width: 800px; margin: 0 auto; }

    /* Modal styles */
    .modal-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(5px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        visibility: hidden;
        opacity: 0;
        transition: 0.2s;
    }
    .modal-overlay.active {
        visibility: visible;
        opacity: 1;
    }
    .modal-container {
        background: white;
        width: 90%;
        max-width: 550px;
        border-radius: 40px;
        padding: 28px 32px;
        box-shadow: 0 40px 50px rgba(0,0,0,0.2);
        transform: scale(0.95);
        transition: transform 0.2s;
    }
    .modal-overlay.active .modal-container {
        transform: scale(1);
    }
    .modal-container input, .modal-container textarea, .modal-container select {
        width: 100%;
        padding: 14px 18px;
        border: 1px solid #cfdef5;
        border-radius: 28px;
        margin: 10px 0;
        font-family: inherit;
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 14px;
        margin-top: 24px;
    }
    .toast-msg {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #1e2f44;
        color: white;
        padding: 12px 24px;
        border-radius: 60px;
        z-index: 1100;
        font-weight: 500;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        transition: 0.2s;
    }
    @media (max-width: 768px) {
        .grid-2col { grid-template-columns: 1fr; }
        .nav-links { display: none; }
    }
  </style>
</head>
<body>
  <div class="container">
    <nav class="navbar">
      <div class="logo">FSP<span>Tech</span></div>
      <div class="nav-links">
        <a href="#qlik">Qlik</a>
        <a href="#powerbi">Power BI</a>
        <a href="#security">Security</a>
        <a href="#contact">Contact</a>
      </div>
      <a href="#" class="btn-outline open-modal-btn">Talk to expert</a>
    </nav>
  </div>

  <main>
    <!-- Qlik Section (same as before) -->
    <section id="qlik" class="service-section"><div class="container"><h1 class="section-title">Qlik Services</h1><p class="intro-text">Unlock the full potential of your data with enterprise-grade Qlik analytics – from integration to actionable insights.</p><div class="service-desc">Our Qlik experts help you build a scalable, governed analytics environment that turns raw data into business value. Whether you are starting your Qlik journey or optimizing an existing deployment, we deliver robust data integration, high‑performance dashboards, and enterprise‑ready administration.</div><div class="grid-2col"><div class="card"><h3><i class="fas fa-layer-group"></i> Key Offerings</h3><ul><li><i class="fas fa-check-circle"></i> Data Integration (ETL) – seamless extraction, transformation, loading</li><li><i class="fas fa-check-circle"></i> Data Modeling – star schemas, associative models, optimized structures</li><li><i class="fas fa-check-circle"></i> Dashboard Development – interactive, story‑driven visualizations</li><li><i class="fas fa-check-circle"></i> Qlik Server (QMC) Administration – user management, security rules, distribution</li><li><i class="fas fa-check-circle"></i> NPrinting – automated pixel‑perfect reports & scheduling</li><li><i class="fas fa-check-circle"></i> Performance Optimization – app tuning, load balancing, hardware sizing</li><li><i class="fas fa-check-circle"></i> Maintenance & Support – 24/7 monitoring, upgrades, proactive health checks</li><li><i class="fas fa-check-circle"></i> Security & Governance – row‑level security, data lineage, audit trails</li></ul></div><div class="card"><h3><i class="fas fa-chart-line"></i> Business Benefits</h3><ul><li><i class="fas fa-chart-simple"></i> 360° view of business performance with real‑time insights</li><li><i class="fas fa-shield"></i> Enterprise‑grade security and compliance ready</li><li><i class="fas fa-rocket"></i> Faster decision‑making with self‑service analytics</li><li><i class="fas fa-coins"></i> Reduced TCO through performance tuning and efficient governance</li></ul></div></div><h3><i class="fas fa-cogs"></i> Our Qlik Process</h3><div class="process-steps"><div class="step"><div class="step-number">1</div><strong>Discovery & Assessment</strong><br>Evaluate current data landscape & business goals</div><div class="step"><div class="step-number">2</div><strong>Design & Architecture</strong><br>Plan data model, security, and scalability</div><div class="step"><div class="step-number">3</div><strong>Development & Testing</strong><br>Build dashboards, ETL pipelines, and validate</div><div class="step"><div class="step-number">4</div><strong>Deployment & Governance</strong><br>Configure QMC, NPrinting, and user training</div><div class="step"><div class="step-number">5</div><strong>Ongoing Support</strong><br>Monitor, optimize, and evolve with your business</div></div><a href="#" class="cta-button open-modal-btn">Request a Qlik consultation <i class="fas fa-arrow-right"></i></a></div></section>

    <!-- Power BI Section (same as before) -->
    <section id="powerbi" class="service-section"><div class="container"><h1 class="section-title">Power BI Services</h1><p class="intro-text">Turn your Microsoft data into a competitive advantage with enterprise‑grade Power BI solutions.</p><div class="service-desc">We help organizations harness the full power of Power BI – from connecting disparate data sources to delivering stunning, interactive reports that drive business agility. Our team integrates seamlessly with the Microsoft ecosystem to provide scalable, cloud‑ready analytics.</div><div class="grid-2col"><div class="card"><h3><i class="fas fa-cubes"></i> Key Offerings</h3><ul><li><i class="fas fa-check-circle"></i> Data Integration – connect to 100+ sources, dataflows, and Azure services</li><li><i class="fas fa-check-circle"></i> Data Modeling – DAX optimization, star schemas, row‑level security</li><li><i class="fas fa-check-circle"></i> Dashboard & Report Development – intuitive, mobile‑optimized visuals</li><li><i class="fas fa-check-circle"></i> Microsoft Ecosystem Integration – Teams, SharePoint, Power Apps, Excel</li><li><i class="fas fa-check-circle"></i> Deployment & Maintenance – workspaces, pipelines, refresh schedules</li><li><i class="fas fa-check-circle"></i> Scalable Cloud Solutions – Premium capacity, embedding, and high‑availability</li></ul></div><div class="card"><h3><i class="fas fa-chart-simple"></i> Business Benefits</h3><ul><li><i class="fas fa-clock"></i> Faster time‑to‑insight with self‑service analytics</li><li><i class="fas fa-cloud"></i> Cloud‑native scalability and pay‑as‑you‑grow model</li><li><i class="fas fa-laptop"></i> Seamless collaboration within Microsoft 365</li><li><i class="fas fa-chart-line"></i> Data‑driven culture with intuitive dashboards</li></ul></div></div><h3><i class="fas fa-cogs"></i> Our Power BI Process</h3><div class="process-steps"><div class="step"><div class="step-number">1</div><strong>Strategy & Planning</strong><br>Identify key metrics, data sources, and user personas</div><div class="step"><div class="step-number">2</div><strong>Data Preparation</strong><br>ETL, dataflows, and semantic model creation</div><div class="step"><div class="step-number">3</div><strong>Report & Dashboard Build</strong><br>Interactive visuals, custom measures, and UX design</div><div class="step"><div class="step-number">4</div><strong>Governance & Deployment</strong><br>Workspace setup, sensitivity labels, refresh cycles</div><div class="step"><div class="step-number">5</div><strong>Adoption & Support</strong><br>User training, monitoring, and continuous improvement</div></div><a href="#" class="cta-button open-modal-btn">Get Power BI expertise <i class="fas fa-arrow-right"></i></a></div></section>

    <!-- IT Security Section (same as before) -->
    <section id="security" class="service-section"><div class="container"><h1 class="section-title">IT Security Services</h1><p class="intro-text">Protect your digital assets with a modern, proactive security posture – from prevention to rapid response.</p><div class="service-desc">In today’s threat landscape, security is not a product but a continuous process. We deliver end‑to‑end cybersecurity services that safeguard your data, users, and infrastructure while ensuring regulatory compliance.</div><div class="grid-2col"><div class="card"><h3><i class="fas fa-shield-alt"></i> Key Offerings</h3><ul><li><i class="fas fa-check-circle"></i> Data Protection & Backup – encrypted backups, ransomware‑resistant storage</li><li><i class="fas fa-check-circle"></i> Vulnerability Management – continuous scanning, patch prioritization, remediation</li><li><i class="fas fa-check-circle"></i> File Integrity Monitoring (FIM) – real‑time detection of unauthorized changes</li><li><i class="fas fa-check-circle"></i> Firewall Management – next‑gen firewall policies, intrusion prevention, segmentation</li><li><i class="fas fa-check-circle"></i> Identity & Access Management (IAM) – MFA, least privilege, privileged access</li><li><i class="fas fa-check-circle"></i> Security Monitoring & Compliance – 24/7 SOC, SIEM, ISO/NIST alignment</li><li><i class="fas fa-check-circle"></i> Zero Trust Architecture – micro‑segmentation, continuous verification, least‑trust principles</li></ul></div><div class="card"><h3><i class="fas fa-chart-line"></i> Business Benefits</h3><ul><li><i class="fas fa-lock"></i> Reduce breach risk and business disruption</li><li><i class="fas fa-check-double"></i> Achieve compliance with industry regulations (GDPR, SOC2, HIPAA)</li><li><i class="fas fa-eye"></i> Full visibility across your security landscape</li><li><i class="fas fa-chart-simple"></i> Lower insurance premiums and protect brand reputation</li></ul></div></div><h3><i class="fas fa-cogs"></i> Our Security Approach</h3><div class="process-steps"><div class="step"><div class="step-number">1</div><strong>Assessment</strong><br>Risk analysis, asset inventory, current posture review</div><div class="step"><div class="step-number">2</div><strong>Design & Architecture</strong><br>Zero Trust blueprint, IAM framework, tool selection</div><div class="step"><div class="step-number">3</div><strong>Implementation</strong><br>Deploy controls, integrate monitoring, configure policies</div><div class="step"><div class="step-number">4</div><strong>Continuous Monitoring</strong><br>24/7 threat detection, vulnerability management, incident response</div><div class="step"><div class="step-number">5</div><strong>Governance & Evolution</strong><br>Regular audits, updates, and security awareness training</div></div><a href="#" class="cta-button open-modal-btn">Strengthen your security now <i class="fas fa-arrow-right"></i></a></div></section>

    <!-- Contact Section with modal trigger -->
    <section id="contact" class="service-section">
      <div class="container" style="text-align: center;">
        <h2 class="section-title" style="font-size: 2.5rem;">Ready to transform your IT?</h2>
        <p class="intro-text" style="margin: 0 auto;">Let’s discuss how our Qlik, Power BI, and Security services can drive your business forward.</p>
        <div style="margin-top: 2rem;">
          <a href="#" class="cta-button open-modal-btn" style="background: #2b6ef0;">Schedule a free consultation</a>
          <a href="#" class="btn-outline open-modal-btn" style="margin-left: 1rem;">Contact sales</a>
        </div>
      </div>
    </section>
  </main>

  <!-- MODAL -->
  <div id="consultModal" class="modal-overlay">
    <div class="modal-container">
      <h3 id="modalTitle">Request Consultation</h3>
      <form id="consultForm">
        <input type="text" name="name" placeholder="Full Name *" required>
        <input type="email" name="email" placeholder="Email *" required>
        <input type="tel" name="phone" placeholder="Phone Number">
        <select name="service_interest">
          <option value="">-- Select Service --</option>
          <option value="Qlik">Qlik Services</option>
          <option value="Power BI">Power BI Services</option>
          <option value="IT Security">IT Security Services</option>
        </select>
        <textarea name="message" rows="3" placeholder="Tell us about your requirements..."></textarea>
        <div class="form-actions">
          <button type="button" class="btn-outline" id="closeModalBtn">Cancel</button>
          <button type="submit" class="cta-button" style="margin:0; padding: 12px 28px;">Submit request</button>
        </div>
      </form>
    </div>
  </div>

  <footer>
    <div class="footer-content">
      <p>&copy; 2025 FSPTech – Empowering IT through Automation & Expertise</p>
      <p style="margin-top: 0.5rem;"><i class="fas fa-envelope"></i> info@fsptech.ae &nbsp;|&nbsp; <i class="fas fa-phone"></i> +971 56 159 8229</p>
    </div>
  </footer>

  <script>
    // Modal handling
    const modal = document.getElementById('consultModal');
    const openModalBtns = document.querySelectorAll('.open-modal-btn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const consultForm = document.getElementById('consultForm');

    function openModal() {
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
    function closeModal() {
      modal.classList.remove('active');
      document.body.style.overflow = '';
      consultForm.reset();
    }

    openModalBtns.forEach(btn => btn.addEventListener('click', (e) => {
      e.preventDefault();
      openModal();
    }));
    closeModalBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });

    // Form submission
    consultForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(consultForm);
      const submitBtn = consultForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerText;
      submitBtn.disabled = true;
      submitBtn.innerText = 'Sending...';

      try {
        const response = await fetch('public/api/submit_consultation.php', {
          method: 'POST',
          body: formData
        });
        const result = await response.json();

        // Smooth animation: show toast
        showToast(result.message, result.success);
        if (result.success) {
          closeModal();
          // optional: reset form
          consultForm.reset();
        }
      } catch (error) {
        showToast('Network error. Please try again.', false);
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerText = originalText;
      }
    });

    function showToast(msg, isSuccess = true) {
      const toast = document.createElement('div');
      toast.className = 'toast-msg';
      toast.innerHTML = `<i class="fas ${isSuccess ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i> ${msg}`;
      document.body.appendChild(toast);
      setTimeout(() => toast.remove(), 3000);
    }
  </script>
</body>
</html>