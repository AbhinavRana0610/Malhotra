<?php include "header.php"?>


    <!-- About Page Styles -->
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

      /* ===== HERO / TOP SECTION ===== */

      .about-hero {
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

      .about-hero::before,
      .about-hero::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        filter: blur(40px);
        opacity: 0.3;
      }

      .about-hero::before {
        width: 260px;
        height: 260px;
        background: rgba(148, 163, 184, 0.6);
        top: -40px;
        right: -40px;
      }

      .about-hero::after {
        width: 220px;
        height: 220px;
        background: rgba(15, 23, 42, 0.7);
        bottom: -60px;
        left: -40px;
      }

      .about-hero-inner {
        position: relative;
        z-index: 1;
        display: grid;
        gap: 32px;
        grid-template-columns: minmax(0, 1.6fr) minmax(0, 1.2fr);
        align-items: center;
      }

      .about-hero-heading {
        font-size: 2.2rem;
        color: #ffffff;
        margin-bottom: 8px;
        text-shadow: 0 10px 26px rgba(0, 0, 0, 0.5);
      }

      .about-hero-tagline {
        font-size: 1.05rem;
        font-style: italic;
        color: #e5f0ff;
        margin-bottom: 16px;
        line-height: 1.8;
      }

      .about-hero-text {
        font-size: 0.96rem;
        line-height: 1.8;
        max-width: 620px;
        color: #e5ebff;
        margin-bottom: 10px;
      }

      .about-hero-pill-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 18px;
      }

      .about-hero-pill {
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

      .about-hero-pill i {
        font-size: 0.8rem;
      }

      .about-hero-pill:hover {
        transform: translateY(-2px);
        border-color: #bfdbfe;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.95);
      }

      .about-hero-card {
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
        max-width: 360px;
        margin-left: auto;
        position: relative;
        overflow: hidden;
      }

      .about-hero-card::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        border: 1px solid rgba(191, 219, 254, 0.4);
        opacity: 0;
        transition: opacity 0.25s ease;
      }

      .about-hero-card:hover::before {
        opacity: 1;
      }

      .about-hero-card-title {
        font-size: 0.98rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #f9fafb;
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .about-hero-card-title i {
        font-size: 0.9rem;
        color: #bfdbfe;
      }

      .about-hero-card-sub {
        font-size: 0.85rem;
        color: #e5ebff;
        margin-bottom: 10px;
      }

      .about-hero-chip-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 4px;
      }

      .about-hero-chip {
        font-size: 0.78rem;
        padding: 4px 9px;
        border-radius: 999px;
        border: 1px solid rgba(191, 219, 254, 0.9);
        background: rgba(15, 23, 42, 0.5);
        color: #e5f0ff;
        transition: transform 0.15s ease, background 0.18s ease,
          box-shadow 0.18s ease;
      }

      .about-hero-chip:hover {
        transform: translateY(-1px);
        background: #2563eb;
        box-shadow: 0 10px 26px rgba(37, 99, 235, 0.85);
      }

      /* ===== MAIN ABOUT SECTION ===== */

      .about-main {
        padding: 55px 0 80px;
        background: #f5f7fb;
      }

      .about-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(0, 1.2fr);
        gap: 26px;
        align-items: flex-start;
      }

      .about-card-main {
        background: #ffffff;
        border-radius: 22px;
        padding: 22px 24px 26px;
        border: 1px solid var(--card-border);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
        position: relative;
        overflow: hidden;
      }

      .about-card-main::before {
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

      .about-section-block {
        position: relative;
        z-index: 1;
        padding-left: 18px;
        border-left: 2px solid rgba(148, 163, 184, 0.7);
        margin-left: 6px;
        padding-bottom: 18px;
      }

      .about-section-block:last-child {
        padding-bottom: 0;
        border-left-color: transparent;
      }

      .about-section-block::before {
        content: "";
        position: absolute;
        left: -7px;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 999px;
        background: #ffffff;
        border: 2px solid #2563eb;
        box-shadow: 0 0 0 4px rgba(191, 219, 254, 0.6);
        transition: transform 0.2s ease, box-shadow 0.2s ease,
          background 0.2s ease;
      }

      .about-section-block:hover::before {
        transform: scale(1.05);
        background: #2563eb;
        box-shadow: 0 0 0 6px rgba(191, 219, 254, 0.7);
      }

      .about-section-block h3 {
        font-size: 1.08rem;
        color: var(--mt-blue-dark);
        margin-bottom: 6px;
      }

      .about-section-block p {
        font-size: 0.94rem;
        line-height: 1.85;
        color: var(--mt-text);
        margin-bottom: 8px;
      }

      .about-list {
        list-style: none;
        margin: 8px 0 4px;
        padding-left: 0;
      }

      .about-list li {
        position: relative;
        font-size: 0.93rem;
        padding: 6px 6px 6px 22px;
        border-radius: 12px;
        transition: background 0.18s ease, transform 0.14s ease,
          box-shadow 0.18s ease;
        color: var(--mt-text);
      }

      .about-list li::before {
        content: "";
        position: absolute;
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
        width: 7px;
        height: 7px;
        border-radius: 999px;
        background: #2563eb;
      }

      .about-list li:hover {
        background: rgba(37, 99, 235, 0.05);
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.05);
      }

      /* ===== SIDE PANEL (KEY HIGHLIGHTS) ===== */

      .about-side {
        position: sticky;
        top: 90px;
        display: flex;
        flex-direction: column;
        gap: 16px;
      }

      .about-side-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 16px 16px 18px;
        border: 1px solid var(--card-border);
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.12);
        transition: transform 0.18s ease, box-shadow 0.18s ease,
          border-color 0.18s ease;
      }

      .about-side-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 24px 44px rgba(15, 23, 42, 0.18);
        border-color: #4f9dfc;
      }

      .about-side-title {
        font-size: 0.98rem;
        font-weight: 600;
        color: var(--mt-heading);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .about-side-title i {
        font-size: 0.9rem;
        color: #2563eb;
      }

      .about-side-text {
        font-size: 0.88rem;
        color: #4b5563;
        margin-bottom: 8px;
      }

      .about-side-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
      }

      .about-side-tag {
        font-size: 0.78rem;
        padding: 4px 9px;
        border-radius: 999px;
        border: 1px solid rgba(148, 163, 184, 0.9);
        background: #f9fafb;
        color: #111827;
        transition: background 0.18s ease, color 0.18s ease,
          transform 0.14s ease, box-shadow 0.18s ease;
      }

      .about-side-tag:hover {
        background: #2563eb;
        color: #f9fafb;
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.6);
      }

      .about-side-cta {
        font-size: 0.9rem;
        margin-top: 8px;
        padding: 9px 14px;
        border-radius: 999px;
        border: none;
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        width: 100%;
        justify-content: center;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        box-shadow: 0 14px 32px rgba(37, 99, 235, 0.8);
        transition: transform 0.16s ease, box-shadow 0.2s ease,
          filter 0.16s ease;
      }

      .about-side-cta:hover {
        transform: translateY(-1px);
        box-shadow: 0 20px 44px rgba(37, 99, 235, 0.95);
        filter: brightness(1.05);
      }

      /* ===== RESPONSIVE ===== */

      @media (max-width: 992px) {
        .about-hero-inner {
          grid-template-columns: minmax(0, 1.4fr) minmax(0, 1.1fr);
        }
        .about-layout {
          grid-template-columns: minmax(0, 1.5fr) minmax(0, 1.1fr);
        }
      }

      @media (max-width: 768px) {
        .about-hero {
          padding: 80px 0 65px;
        }

        .about-hero-inner {
          grid-template-columns: 1fr;
        }

        .about-hero-card {
          margin: 0 auto;
          max-width: 380px;
        }

        .about-layout {
          grid-template-columns: 1fr;
        }

        .about-side {
          position: static;
          order: -1;
        }

        .about-card-main {
          padding: 20px 18px 22px;
        }
      }

      @media (max-width: 520px) {
        .about-hero-heading {
          font-size: 1.8rem;
        }

        .about-hero-text {
          font-size: 0.9rem;
        }

        .about-card-main {
          padding: 18px 14px 20px;
        }

        .about-section-block {
          margin-left: 2px;
          padding-left: 14px;
        }
      }
    </style>
  </head>

  <body>
    <!-- ========== HEADER (same as product page) ========== -->
 

    <!-- ========= ABOUT HERO ========= -->
    <section class="about-hero">
      <div class="container">
        <div class="about-hero-inner">
          <div>
            <h1 class="about-hero-heading">About us</h1>
            <p class="about-hero-tagline">
              “Leading the Way in Industrial Heating Solutions”
            </p>

            <p class="about-hero-text">
              Malhotra Technology specializes in creating innovative induction
              heating systems for a range of industrial uses. With an emphasis
              on accuracy, dependability, and creativity, we offer solutions
              that enable producers to attain increased productivity, improved
              quality, and lower operating expenses.
            </p>

            <p class="about-hero-text">
              We started out with a dedication to engineering excellence and
              have since developed into a reliable partner for companies looking
              for contemporary brazing, forging, induction heating, and
              hardening solutions.
            </p>

            <div class="about-hero-pill-row">
              <span class="about-hero-pill">
                <i class="fa-solid fa-microchip"></i> Precision
              </span>
              <span class="about-hero-pill">
                <i class="fa-solid fa-shield-halved"></i> Durability
              </span>
              <span class="about-hero-pill">
                <i class="fa-solid fa-bolt"></i> Efficiency
              </span>
            </div>
          </div>

          <div class="about-hero-card">
            <div class="about-hero-card-title">
              <i class="fa-solid fa-industry"></i>
              <span>You Can Trust Our Engineering Expertise</span>
            </div>
            <p class="about-hero-card-sub">Each system is designed to:</p>
            <div class="about-hero-chip-grid">
              <span class="about-hero-chip">Precision</span>
              <span class="about-hero-chip">Durability</span>
              <span class="about-hero-chip">Efficiency</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========= MAIN ABOUT CONTENT ========= -->
    <section class="about-main">
      <div class="container">
        <div class="about-layout">
          <!-- LEFT: Full content with timeline layout -->
          <article class="about-card-main">
            <!-- Section: You Can Trust Our Engineering Expertise -->
            <div class="about-section-block">
              <h3>You Can Trust Our Engineering Expertise</h3>
              <p>
                We provide machines that operate in the most demanding
                environments by fusing years of industry experience with ongoing
                technological innovation. Each system is designed to:
              </p>
              <ul class="about-list">
                <li>
                  Precision: Precise temperature regulation for reliable
                  outcomes
                </li>
                <li>
                  Durability: Constructed using premium materials for enduring
                  performance
                </li>
                <li>
                  Efficiency: Optimized energy use to lower operating expenses
                </li>
              </ul>
            </div>

            <!-- Section: Customized Solutions for All Sectors -->
            <div class="about-section-block">
              <h3>Customized Solutions for All Sectors</h3>
              <p>
                We provide specialized machinery made to satisfy your particular
                production needs because we recognize that every industry has
                different requirements. Our solutions are frequently utilized
                in:
              </p>
              <ul class="about-list">
                <li>Manufacturing of automobiles and aircraft</li>
                <li>The sectors of machining and metal processing</li>
                <li>Manufacturing of tools and electrical equipment</li>
                <li>Applications of heavy engineering</li>
              </ul>
            </div>

            <!-- Section: Dedication to Innovation and Quality -->
            <div class="about-section-block">
              <h3>Dedication to Innovation and Quality</h3>
              <p>
                Malhotra Technology never sacrifices on quality. Every step,
                from design and production to installation and support, is
                closely watched to ensure that it complies with international
                standards. By concentrating on research and development, we make
                sure that our machines remain at the forefront of technological
                advancement, offering clients dependable and forward-thinking
                solutions.
              </p>
            </div>

            <!-- Section: Customer-oriented methodology -->
            <div class="about-section-block">
              <h3>Customer-oriented methodology</h3>
              <p>
                The connections we make with our clients define our work. To
                guarantee smooth operation and optimal productivity, we offer
                full support, which includes installation, training, and
                maintenance services.
              </p>
              <p>
                We make an effort to comprehend the difficulties that our
                clients encounter and provide solutions that not only satisfy
                their needs but also improve cost-effectiveness and operational
                efficiency.
              </p>
            </div>

            <!-- Section: Promoting Industrial Efficiency -->
            <div class="about-section-block">
              <h3>Promoting Industrial Efficiency</h3>
              <p>
                Malhotra Technology has assisted industries in achieving the
                following through ingenuity and careful engineering:
              </p>
              <ul class="about-list">
                <li>Reduced production cycle times</li>
                <li>Better consistency and quality of the product</li>
                <li>Lower operating costs and energy savings</li>
                <li>Improved machine dependability and longevity</li>
              </ul>
            </div>

            <!-- Section: Combine teams with Malhotra Technology -->
            <div class="about-section-block">
              <h3>Combine teams with Malhotra Technology</h3>
              <p>
                Selecting Malhotra Technology means working with a reliable
                partner in the industrial heating solutions market. Because of
                the performance, dependability, and energy efficiency of our
                machines, manufacturers can maintain their competitiveness in a
                rapidly changing industrial environment.
              </p>
              <p>
                📞 Contact us to learn more about our selection of induction
                heating options and to get a firsthand look at precision-driven
                manufacturing.
              </p>
            </div>
          </article>

          <!-- RIGHT: Highlight / summary side cards -->
          <aside class="about-side">
            <div class="about-side-card">
              <div class="about-side-title">
                <i class="fa-solid fa-gear"></i>
                <span>You Can Trust Our Engineering Expertise</span>
              </div>
              <p class="about-side-text">
                We provide machines that operate in the most demanding
                environments by fusing years of industry experience with ongoing
                technological innovation.
              </p>
              <div class="about-side-tags">
                <span class="about-side-tag">Precision</span>
                <span class="about-side-tag">Durability</span>
                <span class="about-side-tag">Efficiency</span>
              </div>
            </div>

            <div class="about-side-card">
              <div class="about-side-title">
                <i class="fa-solid fa-industry"></i>
                <span>Customized Solutions for All Sectors</span>
              </div>
              <p class="about-side-text">
                Our solutions are frequently utilized in:
              </p>
              <div class="about-side-tags">
                <span class="about-side-tag">
                  Manufacturing of automobiles and aircraft
                </span>
                <span class="about-side-tag">
                  The sectors of machining and metal processing
                </span>
                <span class="about-side-tag">
                  Manufacturing of tools and electrical equipment
                </span>
                <span class="about-side-tag">
                  Applications of heavy engineering
                </span>
              </div>
            </div>

            <div class="about-side-card">
              <div class="about-side-title">
                <i class="fa-solid fa-bolt"></i>
                <span>Promoting Industrial Efficiency</span>
              </div>
              <p class="about-side-text">
                Malhotra Technology has assisted industries in achieving the
                following through ingenuity and careful engineering:
              </p>
              <div class="about-side-tags">
                <span class="about-side-tag"
                  >Reduced production cycle times</span
                >
                <span class="about-side-tag">
                  Better consistency and quality of the product
                </span>
                <span class="about-side-tag">
                  Lower operating costs and energy savings
                </span>
                <span class="about-side-tag">
                  Improved machine dependability and longevity
                </span>
              </div>

              <button class="about-side-cta">
                <span>📞 Contact us to learn more</span>
                <i class="fa-solid fa-arrow-right-long"></i>
              </button>
            </div>
          </aside>
        </div>
      </div>
    </section>

    <!-- ========== FOOTER (same as product page) ========== -->
  <?php include "footer.php"?>
  