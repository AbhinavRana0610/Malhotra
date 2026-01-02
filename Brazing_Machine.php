<?php include "header.php"?>


    <style>
      /* ===== PRODUCT BANNER (TOP STRIP) ===== */

      .product-banner {
        position: relative;
        background: linear-gradient(
          120deg,
          #98bad5 0%,
          #4f9dfc 40%,
          #304674 100%
        );
        padding: 50px 0 55px;
        color: #f9fafb;
        overflow: hidden;
      }

      .product-banner__overlay {
        position: absolute;
        inset: 0;
        background: radial-gradient(
          circle at top right,
          rgba(148, 163, 184, 0.25),
          transparent 55%
        );
        pointer-events: none;
      }

      .product-banner__inner {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(0, 1.1fr);
        gap: 24px;
        align-items: center;
      }

      .product-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        font-size: 0.78rem;
        margin-bottom: 8px;
        color: #e5f0ff;
      }

      .product-breadcrumb a {
        color: #ffffff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
      }

      .product-breadcrumb a:hover {
        color: #bfdbfe;
      }

      .product-banner__left h1 {
        font-family: var(--heading);
        font-size: 2.1rem;
        margin-bottom: 6px;
        text-shadow: 0 10px 26px rgba(0, 0, 0, 0.5);
      }

      .product-banner__subtitle {
        font-family: var(--para);
        font-size: 0.96rem;
        max-width: 520px;
        line-height: 1.7;
        margin-bottom: 14px;
      }

      .product-banner__tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
      }

      .product-banner__tags span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-family: var(--heading);
        background: rgba(15, 23, 42, 0.35);
        border: 1px solid rgba(226, 232, 240, 0.7);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.7);
        transition: transform 0.15s ease, box-shadow 0.2s ease,
          border-color 0.2s ease;
      }

      .product-banner__tags span:hover {
        transform: translateY(-2px);
        border-color: #bfdbfe;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.85);
      }

      .product-banner__right {
        display: flex;
        justify-content: flex-end;
      }

      .product-banner__image-wrap {
        max-width: 340px;
        width: 100%;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(148, 163, 184, 0.8);
        box-shadow: 0 24px 48px rgba(15, 23, 42, 0.7);
        background: #0f172a;
        transform: translateY(0);
        transition: transform 0.25s ease, box-shadow 0.25s ease,
          border-color 0.25s ease;
      }

      .product-banner__image-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.03);
        transition: transform 0.6s ease;
      }

      .product-banner__image-wrap:hover {
        transform: translateY(-4px);
        box-shadow: 0 30px 64px rgba(15, 23, 42, 0.9);
        border-color: #4f9dfc;
      }

      .product-banner__image-wrap:hover img {
        transform: scale(1.08);
      }

      /* ===== PRODUCT MAIN SHELL (SIDEBAR LAYOUT) ===== */

      .product-shell {
        background: #f5f7fb;
        padding: 55px 0 80px;
      }

      .product-shell__grid {
        display: grid;
        grid-template-columns: minmax(0, 0.9fr) minmax(0, 2.1fr);
        gap: 26px;
        align-items: flex-start;
      }

      /* Sidebar */

      .product-shell__sidebar {
        position: sticky;
        top: 90px;
        display: flex;
        flex-direction: column;
        gap: 14px;
      }

      .product-summary-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 16px 16px 18px;
        border: 1px solid rgba(148, 163, 184, 0.7);
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease,
          border-color 0.2s ease;
      }

      .product-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 24px 44px rgba(15, 23, 42, 0.18);
        border-color: #4f9dfc;
      }

      .product-summary-card h2 {
        font-family: var(--heading);
        font-size: 1.1rem;
        margin-bottom: 6px;
        color: #111827;
      }

      .product-summary-card__text {
        font-family: var(--para);
        font-size: 0.9rem;
        color: #4b5563;
        margin-bottom: 10px;
      }

      .product-summary-list {
        list-style: none;
        padding: 0;
        margin: 0 0 12px;
      }

      .product-summary-list li {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.86rem;
        color: #374151;
        margin-bottom: 6px;
      }

      .product-summary-list i {
        font-size: 0.9rem;
        color: var(--mt-blue-dark);
      }

      .product-summary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 8px 14px;
        border-radius: 999px;
        text-decoration: none;
        font-family: var(--heading);
        font-size: 0.86rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(37, 99, 235, 0.8);
        margin-bottom: 8px;
        transition: transform 0.15s ease, box-shadow 0.2s ease,
          filter 0.15s ease;
      }

      .product-summary-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 20px 44px rgba(37, 99, 235, 0.95);
        filter: brightness(1.05);
      }

      .product-summary-contact {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.84rem;
        color: #4b5563;
      }

      .product-summary-contact i {
        font-size: 0.9rem;
        color: #16a34a;
      }

      .product-summary-card--tags h3 {
        font-family: var(--heading);
        font-size: 0.98rem;
        margin-bottom: 6px;
        color: #111827;
      }

      .product-chip-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
      }

      .product-chip-cloud span {
        font-size: 0.78rem;
        font-family: var(--heading);
        padding: 4px 10px;
        border-radius: 999px;
        border: 1px solid rgba(148, 163, 184, 0.9);
        background: #f9fafb;
        color: #111827;
        transition: background 0.18s ease, color 0.18s ease,
          transform 0.14s ease, box-shadow 0.18s ease;
      }

      .product-chip-cloud span:hover {
        background: #2563eb;
        color: #f9fafb;
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.6);
      }

      /* Content side */

      .product-shell__content {
        background: #ffffff;
        border-radius: 22px;
        padding: 22px 24px 28px;
        border: 1px solid rgba(148, 163, 184, 0.5);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
        position: relative;
        overflow: hidden;
      }

      .product-shell__content::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
          circle at top right,
          rgba(79, 159, 252, 0.16),
          transparent 55%
        );
        pointer-events: none;
      }

      .product-section-block + .product-section-block {
        margin-top: 22px;
      }

      .product-section-block h2 {
        font-family: var(--heading);
        font-size: 1.6rem;
        color: var(--mt-blue-dark);
        margin-bottom: 6px;
      }

      .product-section-block h3 {
        font-family: var(--heading);
        font-size: 1.08rem;
        color: #111827;
        margin-bottom: 10px;
      }

      .product-section-block p {
        font-family: var(--para);
        font-size: 0.95rem;
        line-height: 1.8;
        color: #374151;
        margin-bottom: 10px;
      }

      /* Benefits grid */

      .product-benefits-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
      }

      .benefit-card {
        position: relative;
        background: #f9fafb;
        border-radius: 16px;
        padding: 12px 14px 14px;
        border: 1px solid rgba(148, 163, 184, 0.6);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
        transition: transform 0.18s ease, box-shadow 0.2s ease,
          border-color 0.2s ease, background 0.2s ease;
      }

      .benefit-card::before {
        content: "";
        position: absolute;
        left: 10px;
        top: 10px;
        width: 24px;
        height: 3px;
        border-radius: 999px;
        background: linear-gradient(90deg, #4f9dfc, #38bdf8);
        opacity: 0.7;
      }

      .benefit-card h4 {
        font-family: var(--heading);
        font-size: 0.98rem;
        color: #111827;
        margin: 4px 0 4px 0;
        padding-left: 0;
      }

      .benefit-card p {
        font-size: 0.9rem;
        color: #4b5563;
        margin: 0;
      }

      .benefit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(15, 23, 42, 0.16);
        border-color: #4f9dfc;
        background: #ffffff;
      }

      /* Features list */

      .product-features-list {
        list-style: none;
        padding-left: 0;
        margin: 0;
      }

      .product-features-list li {
        position: relative;
        padding: 7px 10px 7px 28px;
        font-size: 0.92rem;
        font-family: var(--para);
        color: #374151;
        border-radius: 10px;
        margin-bottom: 4px;
        transition: background 0.18s ease, transform 0.14s ease;
      }

      .product-features-list li::before {
        content: "";
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: #2563eb;
      }

      .product-features-list li:hover {
        background: rgba(37, 99, 235, 0.04);
        transform: translateY(-1px);
      }

      /* ===== RESPONSIVE ===== */

      @media (max-width: 992px) {
        .product-banner__inner {
          grid-template-columns: minmax(0, 1.5fr) minmax(0, 1.1fr);
        }

        .product-shell__grid {
          grid-template-columns: minmax(0, 1fr) minmax(0, 2fr);
        }
      }

      @media (max-width: 768px) {
        .product-banner {
          padding: 45px 0 50px;
        }

        .product-banner__inner {
          grid-template-columns: 1fr;
        }

        .product-banner__right {
          justify-content: flex-start;
        }

        .product-banner__image-wrap {
          max-width: 320px;
          margin-top: 10px;
        }

        .product-shell__grid {
          grid-template-columns: 1fr;
        }

        .product-shell__sidebar {
          position: static;
          order: -1;
        }

        .product-benefits-grid {
          grid-template-columns: 1fr;
        }
      }

      @media (max-width: 520px) {
        .product-banner__left h1 {
          font-size: 1.8rem;
        }

        .product-shell__content {
          padding: 18px 16px 22px;
        }
      }

      /* ===== INLINE CONTENT IMAGE (COMPACT SIZE) ===== */
      .content-image {
        width: 100%; /* 👈 width reduced */
        height: 380px; /* 👈 height fixed */
        margin: 18px 0 24px;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(148, 163, 184, 0.5);
        background: #0f172a;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.18);
      }

      .content-image img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* 👈 maintains crop nicely */
        display: block;
        transition: transform 0.3s ease;
      }

      .content-image:hover img {
        transform: scale(1.06); /* very subtle */
      }

      /* ===== CENTER MAIN HEADING & SUBHEADING ===== */
      .product-section-block h2,
      .product-section-block h3 {
        text-align: center;
      }
    </style>
  </head>

  <body>
    <!-- ========== HEADER (same as home) ========== -->


    <!-- ========== PRODUCT BANNER ========== -->
    <section class="product-banner">
      <div class="product-banner__overlay"></div>
      <div class="container product-banner__inner">
        <div class="product-banner__left">
          <div class="product-breadcrumb">
            <a href="index.html"><i class="fa-solid fa-house"></i> Home</a>
            <span>/</span>
            <span>Products</span>
            <span>/</span>
            <span>Induction Brazing Machine</span>
          </div>

          <h1>Induction Brazing Machine</h1>
          <p class="product-banner__subtitle">
            High-precision, energy-efficient induction brazing systems for fast,
            clean, and reliable metal joining applications.
          </p>

          <div class="product-banner__tags">
            <span
              ><i class="fa-solid fa-fire-flame-curved"></i> Brazing
              Applications</span
            >
            <span><i class="fa-solid fa-industry"></i> Industrial Use</span>
            <span><i class="fa-solid fa-bolt"></i> High Efficiency</span>
          </div>
        </div>

        <div class="product-banner__right">
          <div class="product-banner__image-wrap">
            <!-- Replace with your brazing image -->
            <img src="img/Brazing.png" alt="Induction Brazing Machine" />
          </div>
        </div>
      </div>
    </section>

    <!-- ========== PRODUCT MAIN LAYOUT ========== -->
    <main class="product-shell">
      <div class="container product-shell__grid">
        <!-- LEFT: STICKY SIDEBAR -->
        <aside class="product-shell__sidebar">
          <div class="product-summary-card">
            <h2>Product Overview</h2>
            <p class="product-summary-card__text">
              Induction Brazing Machine designed for precise, localized, and
              energy-efficient heating to join metals with clean, strong, and
              repeatable brazed joints.
            </p>

            <ul class="product-summary-list">
              <li>
                <i class="fa-solid fa-fire-flame-curved"></i> Localized,
                controlled heating for brazed joints
              </li>
              <li>
                <i class="fa-solid fa-bolt"></i> High efficiency with reduced
                power consumption
              </li>
              <li>
                <i class="fa-solid fa-gear"></i> Suitable for various metals and
                joint designs
              </li>
              <li>
                <i class="fa-solid fa-industry"></i> Ideal for automotive,
                aerospace &amp; electronics
              </li>
            </ul>

            <a href="contact.html" class="product-summary-btn">
              <span>Request a Quote</span>
              <i class="fa-solid fa-arrow-right-long"></i>
            </a>

            <div class="product-summary-contact">
              <i class="fa-solid fa-phone-volume"></i>
              <span>+91-8199000995</span>
            </div>
          </div>

          <div class="product-summary-card product-summary-card--tags">
            <h3>Ideal For</h3>
            <div class="product-chip-cloud">
              <span>Metal Brazing</span>
              <span>Soldering</span>
              <span>Heat-Sensitive Components</span>
              <span>Automotive Parts</span>
              <span>Electronics &amp; Aerospace</span>
            </div>
          </div>
        </aside>

        <!-- RIGHT: MAIN CONTENT -->
        <article class="product-shell__content">
          <!-- Section 1 -->
          <section class="product-section-block">
            <h2>Induction Brazing Machine</h2>
            <h3>Induction Brazing Machine Manufacturer in India</h3>

            <div class="content-image">
              <img
                src="Brazing/MalhotraBrazing.png"
                alt="Induction brazing machine manufacturing facility"
              />
            </div>
            <p>
              At Malhotra Technology, we take pride in being one of India’s
              leading Induction Brazing Machine manufacturers, offering
              cutting-edge brazing solutions designed with precision,
              efficiency, and reliability. With extensive experience in
              industrial heating technologies, we provide a wide range of
              induction brazing machines suitable for joining metals with
              accuracy and speed. Our machines ensure uniform heating, reduced
              cycle times, and energy-efficient operation, making them ideal for
              any industrial brazing requirement.
            </p>

            <p>
              As a trusted manufacturer, we prioritize quality and innovation in
              every product. Each Induction Brazing Machine is engineered using
              advanced technology and premium materials to ensure longevity and
              consistent performance. Our dedicated R&amp;D team continually
              enhances machine designs to meet evolving industry standards and
              can provide customized solutions tailored to specific client
              needs. At Malhotra Technology, our mission is to deliver heating
              systems that improve production precision, efficiency, and overall
              productivity.
            </p>
          </section>

          <!-- Section 2: Benefits -->
          <section class="product-section-block">
            <h3>Benefits of Induction Brazing Machine</h3>

            <div class="content-image">
              <img
                src="Brazing/MalhotraBrazing2.png"
                alt="Benefits of induction brazing machine"
              />
            </div>

            <div class="product-benefits-grid">
              <div class="benefit-card">
                <h4>High Efficiency</h4>
                <p>
                  Converts more than 90% of energy into useful heat,
                  significantly reducing overall power consumption.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Precision Heating</h4>
                <p>
                  Enables accurate, localized heating for flawless brazed joints
                  without affecting surrounding areas or components.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Fast Operation</h4>
                <p>
                  Achieves desired brazing temperatures quickly, increasing
                  production speed and reducing cycle time.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Environment-Friendly</h4>
                <p>
                  Clean, flameless, and smoke-free process that promotes a safer
                  and greener work environment.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Consistent Results</h4>
                <p>
                  Ensures uniform heat distribution for high-quality, repeatable
                  brazing results across multiple components.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Low Maintenance</h4>
                <p>
                  Durable design and robust components reduce downtime and
                  minimize maintenance costs.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Operator Safety</h4>
                <p>
                  No open flames or harmful emissions, ensuring safe operation
                  for workers and surrounding equipment.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Cost-Effective</h4>
                <p>
                  Lowers production costs through energy savings, faster cycle
                  times, and reduced material wastage.
                </p>
              </div>
            </div>
          </section>

          <!-- Section 3: Supplier -->
          <section class="product-section-block">
            <h3>Induction Brazing Machine Supplier in India</h3>

            <div class="content-image">
              <img
                src="Brazing/MalhotraBrazing3.png"
                alt="Induction brazing machine supplier in India"
              />
            </div>

            <p>
              As a prominent Induction Brazing Machine supplier in India,
              Malhotra Technology guarantees timely delivery and excellent
              service nationwide. We cater to industries such as automotive,
              aerospace, electronics, and metal fabrication, providing induction
              brazing machines that can seamlessly integrate into existing
              production lines. Our equipment comes in various power ratings and
              capacities, suitable for both small-scale and mass production.
            </p>

            <p>
              Customer satisfaction is our priority. From initial consultation
              to after-sales support, our team ensures a seamless experience,
              offering technical guidance and maintenance services. Whether it’s
              a compact induction brazing unit or a high-frequency industrial
              system, Malhotra Technology ensures superior performance,
              reliability, and quality craftsmanship.
            </p>
          </section>

          <!-- Section 4: Features -->
          <section class="product-section-block">
            <h3>Major Features of Induction Brazing Machine</h3>

            <ul class="product-features-list">
              <li>Compact and space-saving design.</li>
              <li>
                Advanced digital control panel for precise temperature
                management.
              </li>
              <li>Rapid heating with adjustable frequency and power levels.</li>
              <li>Energy-efficient technology for low operational costs.</li>
              <li>Integrated cooling system for continuous operation.</li>
              <li>
                Heavy-duty construction using corrosion-resistant materials.
              </li>
              <li>Available in multiple capacity and power configurations.</li>
              <li>Easy installation with an intuitive user interface.</li>
              <li>
                Ideal for brazing, soldering, and joining various metals with
                precision.
              </li>
            </ul>
          </section>
        </article>
      </div>
    </main>

    <!-- ========== FOOTER (same as home) ========== -->
  <?php include "footer.php"?>
  