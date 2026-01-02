
<?php include "header.php"?>

    <!-- Contact Page Styles -->
    <style>
      :root {
        --mt-blue: #4f9dfc;
        --mt-blue-soft: #98bad5;
        --mt-blue-dark: #304674;
        --mt-bg: #f5f7fb;
        --mt-text: #374151;
        --mt-heading: #111827;
        --card-border: rgba(148, 163, 184, 0.5);
      }

      * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
      }

      body {
        font-family: "Poppins", sans-serif;
        background: var(--mt-bg);
        color: var(--mt-text);
      }

      .container {
        width: 100%;
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 16px;
      }

      /* ===== CONTACT HERO (TOP SECTION) ===== */

      .contact-hero {
        position: relative;
        background: linear-gradient(
          120deg,
          var(--mt-blue-soft) 0%,
          var(--mt-blue) 40%,
          var(--mt-blue-dark) 100%
        );
        color: #f9fafb;
        padding: 90px 0 80px;
        overflow: hidden;
      }

      .contact-hero::before,
      .contact-hero::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        filter: blur(40px);
        opacity: 0.3;
      }

      .contact-hero::before {
        width: 260px;
        height: 260px;
        background: rgba(148, 163, 184, 0.6);
        top: -40px;
        right: -40px;
      }

      .contact-hero::after {
        width: 220px;
        height: 220px;
        background: rgba(15, 23, 42, 0.7);
        bottom: -60px;
        left: -40px;
      }

      .contact-hero-inner {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(0, 1.2fr);
        gap: 30px;
        align-items: center;
      }

      .contact-hero-title {
        font-size: 2.2rem;
        color: #ffffff;
        margin-bottom: 8px;
        text-shadow: 0 10px 26px rgba(0, 0, 0, 0.5);
      }

      .contact-hero-sub {
        font-size: 1rem;
        color: #e5f0ff;
        margin-bottom: 14px;
      }

      .contact-hero-text {
        font-size: 0.96rem;
        line-height: 1.8;
        max-width: 620px;
        color: #e5ebff;
        margin-bottom: 8px;
      }

      .contact-hero-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
      }

      .contact-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.78rem;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.35);
        border: 1px solid rgba(226, 232, 240, 0.65);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.8);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        transition: transform 0.16s ease, box-shadow 0.2s ease,
          border-color 0.2s ease;
      }

      .contact-hero-pill i {
        font-size: 0.8rem;
      }

      .contact-hero-pill:hover {
        transform: translateY(-2px);
        border-color: #bfdbfe;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.95);
      }

      .contact-hero-card {
        background: radial-gradient(
          circle at top left,
          rgba(148, 163, 184, 0.2),
          transparent 55%
        );
        border-radius: 22px;
        border: 1px solid rgba(226, 232, 240, 0.5);
        box-shadow: 0 24px 48px rgba(15, 23, 42, 0.9);
        padding: 18px 18px 20px;
        backdrop-filter: blur(12px);
        max-width: 380px;
        margin-left: auto;
        position: relative;
        overflow: hidden;
      }

      .contact-hero-card::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        border: 1px solid rgba(191, 219, 254, 0.4);
        opacity: 0;
        transition: opacity 0.25s ease;
      }

      .contact-hero-card:hover::before {
        opacity: 1;
      }

      .contact-hero-card-title {
        font-size: 0.98rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #f9fafb;
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .contact-hero-card-title i {
        font-size: 0.9rem;
        color: #bfdbfe;
      }

      .contact-hero-chip-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
      }

      .contact-hero-chip {
        font-size: 0.78rem;
        padding: 4px 9px;
        border-radius: 999px;
        border: 1px solid rgba(191, 219, 254, 0.9);
        background: rgba(15, 23, 42, 0.5);
        color: #e5f0ff;
        transition: transform 0.15s ease, background 0.18s ease,
          box-shadow 0.18s ease;
      }

      .contact-hero-chip:hover {
        transform: translateY(-1px);
        background: #2563eb;
        box-shadow: 0 10px 26px rgba(37, 99, 235, 0.85);
      }

      /* ===== MAIN CONTACT SECTION ===== */

      .contact-main {
        padding: 55px 0 80px;
        background: #f5f7fb;
      }

      .contact-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, 1.5fr);
        gap: 28px;
        align-items: flex-start;
      }

      /* LEFT: INFO CARDS */

      .contact-info-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
        margin-bottom: 18px;
      }

      .contact-info-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 14px 14px 16px;
        border: 1px solid var(--card-border);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        transition: transform 0.18s ease, box-shadow 0.18s ease,
          border-color 0.18s ease;
      }

      .contact-info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
        border-color: #4f9dfc;
      }

      .contact-info-icon {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        color: #ffffff;
        flex-shrink: 0;
        font-size: 1rem;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.7);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
      }

      .contact-info-card:hover .contact-info-icon {
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 14px 30px rgba(37, 99, 235, 0.9);
      }

      .contact-info-text h3 {
        font-size: 0.98rem;
        color: var(--mt-heading);
        margin-bottom: 2px;
      }

      .contact-info-text p {
        font-size: 0.88rem;
        color: #4b5563;
        line-height: 1.7;
      }

      .contact-info-text a {
        color: #2563eb;
        text-decoration: none;
        font-size: 0.88rem;
      }

      .contact-info-text a:hover {
        text-decoration: underline;
      }

      .contact-note {
        font-size: 0.85rem;
        color: #6b7280;
        margin-top: 4px;
      }

      .contact-badge-row {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
      }

      .contact-badge {
        font-size: 0.75rem;
        padding: 4px 8px;
        border-radius: 999px;
        background: #e5efff;
        color: #1d4ed8;
        border: 1px solid rgba(129, 140, 248, 0.7);
      }

      /* RIGHT: FORM */

      .contact-form-card {
        background: #ffffff;
        border-radius: 22px;
        padding: 20px 20px 22px;
        border: 1px solid var(--card-border);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
        position: relative;
        overflow: hidden;
      }

      .contact-form-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
          circle at top right,
          rgba(79, 159, 252, 0.15),
          transparent 55%
        );
        pointer-events: none;
      }

      .contact-form-inner {
        position: relative;
        z-index: 1;
      }

      .contact-form-title {
        font-size: 1.1rem;
        color: var(--mt-blue-dark);
        margin-bottom: 6px;
      }

      .contact-form-sub {
        font-size: 0.88rem;
        color: #6b7280;
        margin-bottom: 16px;
      }

      .form-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
      }

      .form-group {
        margin-bottom: 12px;
      }

      .form-label {
        font-size: 0.82rem;
        font-weight: 500;
        color: #4b5563;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
      }

      .form-label span {
        color: #ef4444;
        font-size: 0.78rem;
      }

      .form-control,
      .form-textarea,
      .form-select {
        width: 100%;
        padding: 9px 11px;
        border-radius: 10px;
        border: 1px solid rgba(148, 163, 184, 0.9);
        font-size: 0.9rem;
        font-family: inherit;
        color: var(--mt-text);
        background: #f9fafb;
        transition: border-color 0.16s ease, box-shadow 0.16s ease,
          background 0.16s ease, transform 0.12s ease;
      }

      .form-control:focus,
      .form-textarea:focus,
      .form-select:focus {
        outline: none;
        border-color: #2563eb;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.4);
        transform: translateY(-1px);
      }

      .form-textarea {
        min-height: 120px;
        resize: vertical;
      }

      .contact-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 8px;
        flex-wrap: wrap;
      }

      .contact-submit-btn {
        border: none;
        border-radius: 999px;
        padding: 10px 20px;
        font-size: 0.92rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 14px 32px rgba(37, 99, 235, 0.8);
        transition: transform 0.16s ease, box-shadow 0.2s ease,
          filter 0.16s ease;
      }

      .contact-submit-btn i {
        font-size: 0.9rem;
      }

      .contact-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 20px 44px rgba(37, 99, 235, 0.95);
        filter: brightness(1.05);
      }

      .contact-privacy {
        font-size: 0.78rem;
        color: #6b7280;
        max-width: 230px;
      }

      /* ===== RESPONSIVE ===== */

      @media (max-width: 992px) {
        .contact-hero-inner {
          grid-template-columns: minmax(0, 1.5fr) minmax(0, 1.1fr);
        }

        .contact-layout {
          grid-template-columns: minmax(0, 1.2fr) minmax(0, 1.5fr);
        }
      }

      @media (max-width: 768px) {
        .contact-hero {
          padding: 80px 0 65px;
        }

        .contact-hero-inner {
          grid-template-columns: 1fr;
        }

        .contact-hero-card {
          margin: 0 auto;
          max-width: 400px;
        }

        .contact-layout {
          grid-template-columns: 1fr;
        }

        .contact-form-card {
          margin-top: 8px;
        }

        .form-row {
          grid-template-columns: 1fr;
        }

        .contact-form-footer {
          flex-direction: column;
          align-items: flex-start;
        }
      }

      @media (max-width: 520px) {
        .contact-hero-title {
          font-size: 1.8rem;
        }

        .contact-hero-text {
          font-size: 0.9rem;
        }

        .contact-form-card {
          padding: 18px 14px 20px;
        }
      }
    </style>
  </head>

  <body>
    <!-- ========== HEADER (same as product/about pages) ========== -->
  

    <!-- ========= CONTACT HERO ========= -->
    <section class="contact-hero">
      <div class="container">
        <div class="contact-hero-inner">
          <div>
            <h1 class="contact-hero-title">Contact Us</h1>
            <p class="contact-hero-sub">
              Let’s talk about your induction heating requirements.
            </p>
            <p class="contact-hero-text">
              Whether you are planning a new production line, upgrading your
              existing heating system, or looking for a customized solution,
              Malhotra Technology is here to support you with reliable and
              efficient industrial heating systems.
            </p>
            <p class="contact-hero-text">
              Share your requirements with us and our team will get back to you
              with the right solution tailored to your application.
            </p>

            <div class="contact-hero-pills">
              <span class="contact-hero-pill">
                <i class="fa-solid fa-headset"></i> Technical Support
              </span>
              <span class="contact-hero-pill">
                <i class="fa-solid fa-file-signature"></i> Project Enquiries
              </span>
              <span class="contact-hero-pill">
                <i class="fa-solid fa-screwdriver-wrench"></i> After-Sales
                Service
              </span>
            </div>
          </div>

          <div class="contact-hero-card">
            <div class="contact-hero-card-title">
              <i class="fa-solid fa-phone-volume"></i>
              <span>Direct Assistance</span>
            </div>
            <div class="contact-hero-chip-grid">
              <span class="contact-hero-chip">+91-8199000995</span>
              <span class="contact-hero-chip">info@malhotra-tech.com</span>
              <span class="contact-hero-chip">Bahadurgarh, Haryana, India</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========= MAIN CONTACT SECTION ========= -->
    <section class="contact-main">
      <div class="container">
        <div class="contact-layout">
          <!-- LEFT: Contact Info -->
          <div>
            <div class="contact-info-grid">
              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <i class="fa-solid fa-phone"></i>
                </div>
                <div class="contact-info-text">
                  <h3>Call Us</h3>
                  <p>
                    For urgent queries and direct assistance related to
                    machines, installations, or service schedules.
                  </p>
                  <p><a href="tel:+918199000995">+91-8199000995</a></p>
                  <p class="contact-note">Mon – Sat · 9:30 AM – 6:30 PM</p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <i class="fa-solid fa-envelope"></i>
                </div>
                <div class="contact-info-text">
                  <h3>Email Us</h3>
                  <p>
                    Share your detailed requirements, RFQs, or technical
                    documents with our engineering team.
                  </p>
                  <p>
                    <a href="mailto:info@malhotra-tech.com">
                      info@malhotra-tech.com
                    </a>
                  </p>
                  <p class="contact-note">
                    We usually respond within 24 hours.
                  </p>
                </div>
              </div>

              <div class="contact-info-card">
                <div class="contact-info-icon">
                  <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="contact-info-text">
                  <h3>Visit Us</h3>
                  <p>
                    GR36A/2, Ganpati Dham Industrial Area,<br />
                    Bahadurgarh – 124507 (Haryana), India
                  </p>
                  <p class="contact-note">
                    Factory visits and demos can be scheduled on prior
                    appointment.
                  </p>
                </div>
              </div>
            </div>

            <div class="contact-badge-row">
              <span class="contact-badge">Induction Heating Solutions</span>
              <span class="contact-badge">Brazing · Forging · Hardening</span>
              <span class="contact-badge">Custom Industrial Applications</span>
            </div>
          </div>

          <!-- RIGHT: Contact Form -->
          <div class="contact-form-card">
            <div class="contact-form-inner">
              <h2 class="contact-form-title">Share Your Requirements</h2>
              <p class="contact-form-sub">
                Fill in the form below and our team will reach out with suitable
                solutions based on your application, process, and production
                needs.
              </p>

              <form action="#" method="post">
                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label">Full Name <span>*</span></label>
                    <input
                      type="text"
                      name="name"
                      class="form-control"
                      placeholder="Enter your name"
                      required
                    />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Company Name</label>
                    <input
                      type="text"
                      name="company"
                      class="form-control"
                      placeholder="Enter your company"
                    />
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label">Email <span>*</span></label>
                    <input
                      type="email"
                      name="email"
                      class="form-control"
                      placeholder="you@example.com"
                      required
                    />
                  </div>
                  <div class="form-group">
                    <label class="form-label"
                      >Phone Number <span>*</span></label
                    >
                    <input
                      type="tel"
                      name="phone"
                      class="form-control"
                      placeholder="+91-XXXXXXXXXX"
                      required
                    />
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Application / Category</label>
                  <select name="application" class="form-select">
                    <option value="">Select an option</option>
                    <option value="brazing">Brazing</option>
                    <option value="forging">Forging</option>
                    <option value="hardening">Hardening</option>
                    <option value="annealing">Annealing</option>
                    <option value="soldering">Soldering</option>
                    <option value="custom">Custom / Other</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label"
                    >Message / Requirements <span>*</span></label
                  >
                  <textarea
                    name="message"
                    class="form-textarea"
                    placeholder="Share details such as part type, material, production volume, required temperature, or any specific process requirement."
                    required
                  ></textarea>
                </div>

                <div class="contact-form-footer">
                  <button type="submit" class="contact-submit-btn">
                    <span>Send Message</span>
                    <i class="fa-solid fa-paper-plane"></i>
                  </button>
                  <p class="contact-privacy">
                    We respect your data. Your information is used only to
                    respond to your enquiry.
                  </p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== FOOTER (same as product/about pages) ========== -->
 
  <?php include "footer.php"?>
