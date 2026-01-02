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
  width: 100%;
  height: 380px;           /* 👈 same height as other pages */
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
  object-fit: cover;
  display: block;
  transition: transform 0.3s ease;
}

.content-image:hover img {
  transform: scale(1.06);
}

/* OPTIONAL: center section headings */
.product-section-block h2,
.product-section-block h3 {
  text-align: center;
}


    </style>
  </head>

  <body>
    <!-- ========== HEADER ========== -->
 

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
            <span>Induction Hardening Machine</span>
          </div>

          <h1>Induction Hardening Machine</h1>
          <p class="product-banner__subtitle">
            Precision induction hardening systems designed to improve surface
            hardness, wear resistance, and component life with controlled,
            localized heating.
          </p>

          <div class="product-banner__tags">
            <span
              ><i class="fa-solid fa-layer-group"></i> Surface Hardening</span
            >
            <span><i class="fa-solid fa-industry"></i> Industrial Use</span>
            <span><i class="fa-solid fa-bolt"></i> Energy Efficient</span>
          </div>
        </div>

        <div class="product-banner__right">
          <div class="product-banner__image-wrap">
            <!-- Replace with your hardening image -->
            <img
              src="img/Induction_Hardening_Machine_New.png"
              alt="Induction Hardening Machine"
            />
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
              Induction Hardening Machine engineered to enhance surface hardness
              while retaining core toughness, ideal for gears, shafts, rollers,
              and other critical components.
            </p>

            <ul class="product-summary-list">
              <li>
                <i class="fa-solid fa-layer-group"></i> Surface hardening with
                core toughness retained
              </li>
              <li>
                <i class="fa-solid fa-bolt"></i> High efficiency &amp; low
                energy loss
              </li>
              <li>
                <i class="fa-solid fa-gear"></i> Suitable for shafts, gears,
                crankshafts &amp; more
              </li>
              <li>
                <i class="fa-solid fa-industry"></i> Ideal for automotive,
                aerospace &amp; machinery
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
              <span>Shafts &amp; Gears</span>
              <span>Crankshafts</span>
              <span>Rollers &amp; Pins</span>
              <span>Automotive Parts</span>
              <span>Tooling Components</span>
            </div>
          </div>
        </aside>

        <!-- RIGHT: MAIN CONTENT -->
        <article class="product-shell__content">
          <!-- Section 1 -->
          <section class="product-section-block">
            <h2>Induction Hardening Machine Manufacturer in India</h2>


            <div class="content-image">
  <img
    src="hardening/hardeningimg.png"
    alt="Induction hardening machine manufacturing facility"
  />
</div>


            <p>
              At Malhotra Technology, we are a reliable Induction Hardening
              Machine manufacturer in India, committed to producing
              cutting-edge, energy-conserving, and high-precision hardening
              equipment for industrial use. Our Induction Hardening Machines are
              engineered to increase the surface hardness of metal parts while
              retaining the toughness of their core — leading to greater wear
              resistance and longer lifespan. Constructed with the latest
              induction technology, our machines support rapid, localized
              heating and controlled quenching for high-quality metallurgical
              performance.
            </p>

            <p>
              With decades of engineering knowledge, Malhotra Technology has
              mastered the process of induction hardening. Our equipment is
              perfect for hardening shafts, gears, crankshafts, rollers, pins,
              and other metal components utilized in industries like automotive,
              aerospace, machinery, and tool production. Our emphasis is on
              durability, reliability, and flexibility so that our systems
              become an integral part of standalone as well as automated
              production setups. Every unit is designed to provide consistent
              results, minimal distortion, and highest process efficiency.
            </p>
          </section>

          <!-- Section 2: Advantages -->
          <section class="product-section-block">
            <h3>Advantages of Induction Hardening Machine</h3>


            <div class="content-image">
  <img
    src="hardening/hardeningimg2.png"
    alt="Advantages of induction hardening machine"
  />
</div>


            <div class="product-benefits-grid">
              <div class="benefit-card">
                <h4>Accurate Heating</h4>
                <p>
                  Allows for localized heating without interfering with the core
                  material structure, ensuring optimal hardness where needed.
                </p>
              </div>

              <div class="benefit-card">
                <h4>High Efficiency</h4>
                <p>
                  Converts electrical energy directly into heat, minimizing
                  losses and enhancing overall power efficiency.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Quick Processing</h4>
                <p>
                  Delivers the desired hardness in seconds, significantly
                  boosting production rates and throughput.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Improved Surface Strength</h4>
                <p>
                  Enhances durability and wear resistance of components exposed
                  to friction, load, and repeated stress.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Less Distortion</h4>
                <p>
                  Regulated heating and controlled quenching help maintain
                  dimensional accuracy with minimal distortion.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Clean &amp; Safe Operation</h4>
                <p>
                  No open flames or dangerous emissions, making the process
                  cleaner, safer, and more environment-friendly.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Repeatable Results</h4>
                <p>
                  Provides consistent hardness profiles for high-quality,
                  repeatable production runs.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Low Maintenance Costs</h4>
                <p>
                  Durable components and robust construction offer long
                  operating life with reduced maintenance needs.
                </p>
              </div>

              <div class="benefit-card">
                <h4>Tailorable Settings</h4>
                <p>
                  Power, frequency, and heating time can be precisely controlled
                  for different materials and applications.
                </p>
              </div>
            </div>
          </section>

          <!-- Section 3: Supplier -->
          <section class="product-section-block">
            <h3>Induction Hardening Machine Supplier in India</h3>

            <div class="content-image">
  <img
    src="hardening/hardeningimg3.png"
    alt="Induction hardening machine supplier in India"
  />
</div>


            <p>
              Being a renowned Induction Hardening Machine manufacturer in
              India, Malhotra Technology offers complete solutions for various
              industrial needs. We offer a variety of hardening machines ranging
              from small bench models to high-frequency automatic machines. Our
              products are apt for small workshops and large-scale factories
              alike, offering precision and consistency at all production
              scales.
            </p>

            <p>
              We boast of providing turnkey solutions that encompass design,
              installation, operator training, and after-sales services. We have
              our supply chain covering the length and breadth of India, making
              delivery prompt and technical support close at hand. Whether you
              are hardening intricate geometries or typical components, Malhotra
              Technology provides you with a machine that improves productivity,
              lowers energy consumption, and is delivered to your very
              specifications.
            </p>
          </section>

          <!-- Section 4: Key Features -->
          <section class="product-section-block">
            <h3>Induction Hardening Machine Key Features</h3>

            <ul class="product-features-list">
              <li>
                A sophisticated digital control panel for controlled temperature
                and timing.
              </li>
              <li>
                High-frequency and medium-frequency units available for diverse
                applications.
              </li>
              <li>
                Compact, modular construction ideal for multiple production
                configurations.
              </li>
              <li>
                Consistent heating and controlled quenching for uniform
                hardness.
              </li>
              <li>Energy-efficient induction unit for low operating costs.</li>
              <li>
                Heavy-duty construction for long life and consistent
                performance.
              </li>
              <li>Ideal for a broad range of metals and part geometries.</li>
              <li>
                Programmable logic controller (PLC) for automated operation.
              </li>
              <li>Internal cooling system for continuous operation.</li>
              <li>Low noise and maintenance-free working conditions.</li>
            </ul>
          </section>
        </article>
      </div>
    </main>

    <!-- ========== FOOTER ========== -->
 
  <?php include "footer.php"?>
