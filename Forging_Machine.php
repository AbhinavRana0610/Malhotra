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

      /* ===== INLINE CONTENT IMAGE (FULL WIDTH, FIXED HEIGHT) ===== */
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
 
    <!-- ========== PRODUCT BANNER (same layout, forging content) ========== -->
    <section class="product-banner">
      <div class="product-banner__overlay"></div>
      <div class="container product-banner__inner">
        <div class="product-banner__left">
          <div class="product-breadcrumb">
            <a href="index.html"><i class="fa-solid fa-house"></i> Home</a>
            <span>/</span>
            <span>Products</span>
            <span>/</span>
            <span>Induction Forging Machine</span>
          </div>

          <h1>Induction Forging Machine</h1>
          <p class="product-banner__subtitle">
            High-speed, precise, and energy-efficient billet heating systems for
            modern forging lines.
          </p>

          <div class="product-banner__tags">
            <span
              ><i class="fa-solid fa-fire-flame-curved"></i> Forging
              Applications</span
            >
            <span><i class="fa-solid fa-industry"></i> Heavy Duty</span>
            <span><i class="fa-solid fa-bolt"></i> High Efficiency</span>
          </div>
        </div>

        <div class="product-banner__right">
          <div class="product-banner__image-wrap">
            <!-- Use your forging image here -->
            <img
              src="img/Metal_Forging_New.jpg"
              alt="Induction Forging Machine"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- ========== PRODUCT MAIN LAYOUT (same structure) ========== -->
    <main class="product-shell">
      <div class="container product-shell__grid">
        <!-- LEFT: STICKY SIDEBAR -->
        <aside class="product-shell__sidebar">
          <div class="product-summary-card">
            <h2>Product Overview</h2>
            <p class="product-summary-card__text">
              Induction Forging Machine designed to heat billets, rods, and bars
              with consistent temperature and high thermal efficiency before
              forging.
            </p>

            <ul class="product-summary-list">
              <li>
                <i class="fa-solid fa-fire-flame-curved"></i> Pre-heating
                billets, rods &amp; bars
              </li>
              <li>
                <i class="fa-solid fa-bolt"></i> High thermal efficiency, low
                oxidation
              </li>
              <li>
                <i class="fa-solid fa-gear"></i> Tailored to material &amp;
                production scale
              </li>
              <li>
                <i class="fa-solid fa-industry"></i> Suitable for automotive
                &amp; heavy industry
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
              <span>Hot Forging</span>
              <span>Upset Forging</span>
              <span>Automotive Parts</span>
              <span>Defense Components</span>
              <span>Aerospace Parts</span>
            </div>
          </div>
        </aside>

        <!-- RIGHT: MAIN CONTENT (YOUR TEXT, unchanged) -->
        <article class="product-shell__content">
          <!-- Section 1 -->
          <section class="product-section-block">
            <h2>Induction Forging Machine</h2>
            <h3>Induction Forging Machine Manufacturer in India</h3>

            <div class="content-image">
              <img
                src="Forging/MalhotraForging.png"
                alt="Induction forging machine manufacturing facility"
              />
            </div>

            <p>
              We are Malhotra Technology, a leading Induction Forging Machine
              manufacturer in India, providing world-class solutions that can
              handle the most demanding industrial needs. Our Induction Forging
              Machines are engineered to be precision-crafted and equipped with
              advanced technology for optimal heating performance and
              reliability for years to come. Our machines are specifically
              tailored to heat metal billets, rods, and bars prior to forging to
              ensure consistent temperature distribution and consistent
              metallurgical properties.
            </p>

            <p>
              Being a reputed name in the manufacturing sector, we know that
              forging demands precision, speed, and control. Our equipment
              provides high-speed, accurate, and energy-efficient heating to a
              wide range of materials such as steel, copper, aluminum, and
              brass. Our systems are designed to have maximum thermal efficiency
              with minimal oxidation, enabling manufacturers to enhance
              productivity without compromising material integrity. At Malhotra
              Technology, our emphasis is on innovation and long durability, so
              our machines not only comply with but also surpass global
              standards of quality.
            </p>
          </section>

          <!-- Section 2 -->
          <section class="product-section-block">
            <h3>Advantages of Induction Forging Machine</h3>

            <div class="content-image">
              <img
                src="Forging/MalhotraForging2.png"
                alt="Advantages of induction forging machine"
              />
            </div>

            <div class="product-benefits-grid">
              <div class="benefit-card">
                <h4>Quick Heating</h4>
                <p>
                  Quick Heating: Reaches the required forging temperature in
                  seconds, enhancing production efficiency.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Uniform Temperature Distribution</h4>
                <p>
                  Uniform Temperature Distribution: Provides uniform
                  metallurgical properties across the whole workpiece.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Energy Saving</h4>
                <p>
                  Energy Saving: Transforms maximum power into useful heat,
                  minimizing energy wastage and operational costs.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Environmentally Friendly</h4>
                <p>
                  Environmentally Friendly: Flameless and smokeless heating
                  process that supports a clean working environment.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Lower Scale Formation</h4>
                <p>
                  Lower Scale Formation: Accurate heating minimizes oxidation
                  and loss of materials.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Higher Production Rates</h4>
                <p>
                  Higher Production Rates: Reduced cycle times result in more
                  parts forged in less time.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Better Quality</h4>
                <p>
                  Better Quality: Ensures repeatable results and improves the
                  mechanical integrity of forged products.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Low Maintenance Costs</h4>
                <p>
                  Low Maintenance Costs: Constructed with high-grade components
                  that provide durability and lifespan.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Enhanced Safety</h4>
                <p>
                  Enhanced Safety: Eliminates the risks associated with open
                  flames and fuel-based heating systems.
                </p>
              </div>
            </div>
          </section>

          <!-- Section 3 -->
          <section class="product-section-block">
            <h3>Induction Forging Machine Supplier in India</h3>

            <div class="content-image">
              <img
                src="Forging/MalhotraForging3.png"
                alt="Induction forging machine supplier in India"
              />
            </div>

            <p>
              Being a prominent Induction Forging Machine supplier in India,
              Malhotra Technology caters to various industries including
              automotive, defence, aerospace, and metalworking. We offer
              tailor-made solutions depending on the size of the billet,
              production scale, and special application needs. Our extensive
              supply network guarantees timely delivery within India, aided by a
              dedicated technical team available for installation support,
              calibration, and training.
            </p>

            <p>
              Our machines have a simple user-friendly design, precise control
              systems, and rugged construction. We provide standalone as well as
              integrated induction forging systems, which can be easily
              installed in plants with automated production lines. Strong
              emphasis on customer satisfaction at Malhotra Technology means
              that each machine delivered provides high reliability, efficiency,
              and performance. Our solutions help small workshops to large-sized
              forging plants to attain consistent output and energy savings.
            </p>
          </section>

          <!-- Section 4 -->
          <section class="product-section-block">
            <h3>Main Induction Forging Machine Features</h3>

            <ul class="product-features-list">
              <li>
                Modular and compact structure for being used with many types of
                production facilities.
              </li>
              <li>
                High-frequency heating mechanism for accurate temperature
                control.
              </li>
              <li>
                PLC-based digital interface to facilitate easy monitoring and
                operation.
              </li>
              <li>
                Effective cooling mechanism to enable continuous and stable
                operation.
              </li>
              <li>
                Suitable for use with a broad variety of materials such as
                ferrous metals and non-ferrous metals.
              </li>
              <li>
                Power and frequency adjustable settings for versatile forging
                needs.
              </li>
              <li>
                Less scaling and material loss during the heating process.
              </li>
              <li>Heavy-duty design for long service life.</li>
              <li>Smooth integration with automatic handling systems.</li>
              <li>
                Optimized for constant 24/7 industrial operation with least
                downtime.
              </li>
            </ul>
          </section>
        </article>
      </div>
    </main>

    <!-- ========== FOOTER (same as home) ========== -->
  <?php include "footer.php"?>
   