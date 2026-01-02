<?php include "header.php"?>


    <!-- Gallery-specific CSS -->
    <style>
      /* ===== GALLERY HERO ===== */
      .sub-hero {
        position: relative;
        width: 100%;
        padding: 80px 0 90px;
        background: radial-gradient(
            circle at top left,
            rgba(79, 157, 252, 0.8),
            rgba(27, 59, 99, 0.98)
          ),
          url("img/BANNER12.png");
        background-size: cover;
        background-position: center;
        color: #f9fafb;
        text-align: center;
        overflow: hidden;
      }

      .sub-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(
          circle at top right,
          rgba(148, 163, 184, 0.15),
          transparent 55%
        );
        pointer-events: none;
      }

      .sub-hero .container {
        position: relative;
        z-index: 1;
      }

      .sub-hero-title {
        font-family: var(--heading);
        font-size: 2.3rem;
        margin-bottom: 10px;
      }

      .sub-hero-subtitle {
        font-family: var(--para);
        font-size: 0.98rem;
        max-width: 650px;
        margin: 0 auto;
        color: #e5e7eb;
      }

      .sub-hero-breadcrumb {
        margin-top: 18px;
        font-size: 0.85rem;
        color: #cbd5f5;
      }

      .sub-hero-breadcrumb a {
        color: #bfdbfe;
        text-decoration: none;
      }

      .sub-hero-breadcrumb a:hover {
        text-decoration: underline;
      }

      /* ===== GALLERY SECTION ===== */
      .gallery-section {
        background: #f5f7fb;
        padding: 70px 0 80px;
      }

      .gallery-header {
        text-align: center;
        max-width: 780px;
        margin: 0 auto 30px;
      }

      .gallery-header h2 {
        font-family: var(--heading);
        font-size: 2rem;
        color: var(--mt-text-dark);
        margin-bottom: 8px;
      }

      .gallery-header p {
        font-family: var(--para);
        font-size: 0.95rem;
        color: #4b5563;
        line-height: 1.7;
      }

      /* Filter buttons */
      .gallery-filters {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-bottom: 30px;
      }

      .gallery-filter-btn {
        border: 1px solid rgba(148, 163, 184, 0.8);
        background: #ffffff;
        padding: 7px 16px;
        border-radius: 999px;
        font-family: var(--heading);
        font-size: 0.82rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        cursor: pointer;
        color: #4b5563;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
      }

      .gallery-filter-btn i {
        font-size: 0.8rem;
      }

      .gallery-filter-btn:hover {
        border-color: #2563eb;
        color: #1d4ed8;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
        transform: translateY(-1px);
      }

      .gallery-filter-btn.is-active {
        background: linear-gradient(135deg, #38bdf8, #2563eb);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.5);
      }

      /* Gallery grid */
      .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 22px;
      }

      .gallery-item {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        background: #0f172a;
        box-shadow: 0 16px 35px rgba(15, 23, 42, 0.2);
        cursor: pointer;
        transform: translateY(0);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
      }

      .gallery-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 22px 45px rgba(15, 23, 42, 0.35);
      }

      .gallery-img-wrap {
        position: relative;
        width: 100%;
        padding-top: 65%; /* 16:10 aspect ratio */
        overflow: hidden;
      }

      .gallery-img-wrap img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
      }

      .gallery-item:hover .gallery-img-wrap img {
        transform: scale(1.08);
      }

      /* Overlay */
      .gallery-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
          to top,
          rgba(15, 23, 42, 0.92),
          rgba(15, 23, 42, 0.1)
        );
        opacity: 0;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 16px 18px;
        transition: opacity 0.25s ease;
      }

      .gallery-item:hover .gallery-overlay {
        opacity: 1;
      }

      .gallery-overlay-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        font-family: var(--heading);
        padding: 3px 10px;
        border-radius: 999px;
        border: 1px solid rgba(148, 163, 184, 0.7);
        color: #e5e7eb;
        margin-bottom: 6px;
      }

      .gallery-overlay h3 {
        font-family: var(--heading);
        font-size: 1rem;
        color: #ffffff;
        margin-bottom: 3px;
      }

      .gallery-overlay p {
        font-family: var(--para);
        font-size: 0.85rem;
        color: #cbd5e1;
        margin: 0;
      }

      .gallery-zoom-icon {
        position: absolute;
        top: 10px;
        right: 12px;
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(148, 163, 184, 0.7);
        font-size: 0.9rem;
        color: #e5f0ff;
        transform: scale(0.9);
        opacity: 0;
        transition: transform 0.2s ease, opacity 0.2s ease, box-shadow 0.2s ease,
          border-color 0.2s ease;
      }

      .gallery-item:hover .gallery-zoom-icon {
        opacity: 1;
        transform: scale(1);
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.7);
        border-color: #38bdf8;
      }

      /* Item footer strip */
      .gallery-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px 10px;
        background: #0b1220;
        border-top: 1px solid rgba(15, 23, 42, 0.9);
      }

      .gallery-meta span {
        font-size: 0.78rem;
        color: #a5b4fc;
        font-family: var(--para);
      }

      .gallery-meta i {
        font-size: 0.8rem;
        color: #60a5fa;
      }

      /* ===== LIGHTBOX ===== */
      .lightbox {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.9);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
      }

      .lightbox.is-open {
        display: flex;
      }

      .lightbox-inner {
        max-width: 1000px;
        width: 100%;
        max-height: 90vh;
        background: #020617;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.7);
        border: 1px solid rgba(148, 163, 184, 0.6);
        display: flex;
        flex-direction: column;
      }

      .lightbox-img-wrap {
        position: relative;
        background: #0b1120;
        padding-top: 55%;
        overflow: hidden;
      }

      .lightbox-img-wrap img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
      }

      .lightbox-caption {
        padding: 12px 16px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
      }

      .lightbox-caption-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
      }

      .lightbox-title {
        font-family: var(--heading);
        font-size: 1rem;
        color: #e5f0ff;
      }

      .lightbox-desc {
        font-family: var(--para);
        font-size: 0.85rem;
        color: #9ca3af;
      }

      .lightbox-close-btn {
        border: none;
        background: rgba(15, 23, 42, 0.85);
        border-radius: 999px;
        padding: 7px 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #e5f0ff;
        font-family: var(--heading);
        font-size: 0.78rem;
        cursor: pointer;
        border: 1px solid rgba(148, 163, 184, 0.8);
        transition: all 0.2s ease;
      }

      .lightbox-close-btn i {
        font-size: 0.85rem;
      }

      .lightbox-close-btn:hover {
        background: #dc2626;
        border-color: #fecaca;
      }

      /* ===== RESPONSIVE ===== */
      @media (max-width: 768px) {
        .sub-hero {
          padding: 60px 0 65px;
        }

        .sub-hero-title {
          font-size: 1.9rem;
        }

        .gallery-section {
          padding: 55px 0 65px;
        }

        .gallery-header h2 {
          font-size: 1.7rem;
        }
      }

      @media (max-width: 480px) {
        .gallery-meta {
          flex-direction: column;
          align-items: flex-start;
          gap: 4px;
        }
      }
    </style>
  </head>

  <body>
    <!-- ========== HEADER (same as home page) ========== -->
 

    <!-- ========== SUB HERO (Gallery Banner) ========== -->
    <section class="sub-hero">
      <div class="container">
        <h1 class="sub-hero-title">Awards &amp; Recognitions</h1>
        <p class="sub-hero-subtitle">
          Glimpses from national exhibitions, industry events, and felicitation
          ceremonies where Malhotra Technologies has been honoured for
          innovation and performance in induction heating solutions.
        </p>
        <p class="sub-hero-breadcrumb">
          <a href="index.html">Home</a> &raquo;
          <span>Awards &amp; Gallery</span>
        </p>
      </div>
    </section>

    <!-- ========== GALLERY SECTION ========== -->
    <section class="gallery-section">
      <div class="container">
        <div class="gallery-header">
          <h2>Celebrating Milestones &amp; Achievements</h2>
          <p>
            From prestigious industry expos to national recognition platforms,
            these moments capture the trust and appreciation received by
            Malhotra Technologies for its contribution to the machine tool and
            induction heating industry.
          </p>
        </div>

        <!-- Filter buttons (now event / awards themed) -->
        <div class="gallery-filters">
          <button class="gallery-filter-btn is-active" data-filter="all">
            <i class="fa-solid fa-border-all"></i> All
          </button>
          <button class="gallery-filter-btn" data-filter="ceremony">
            <i class="fa-solid fa-people-group"></i> Felicitation Events
          </button>
          <button class="gallery-filter-btn" data-filter="awards">
            <i class="fa-solid fa-award"></i> Trophies &amp; Awards
          </button>
          <button class="gallery-filter-btn" data-filter="certificates">
            <i class="fa-solid fa-certificate"></i> Certificates
          </button>
        </div>

        <!-- Gallery grid -->
        <div class="gallery-grid">
          <!-- 1: Felicitation group photo -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="Felicitation Ceremony with Industry Dignitaries"
            data-desc="Malhotra Technologies being honoured during an industrial event alongside distinguished guests."
            data-full="gallery/1.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/1.png"
                alt="Felicitation ceremony group photo"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-people-group"></i> Felicitation
              </span>
              <h3>Industry Felicitation Event</h3>
              <p>Recognition among peers and industry leaders.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-regular fa-calendar"></i> Event Highlight</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 2: Award handover photo -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="Award Presentation at Industry Platform"
            data-desc="Receiving a prestigious trophy in recognition of performance and customer satisfaction."
            data-full="gallery/2.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/2.png"
                alt="Award presentation with trophy and guests"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-award"></i> Felicitation
              </span>
              <h3>Award Handover Moment</h3>
              <p>Celebrating excellence with industry delegates.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-solid fa-microphone-lines"></i> Stage Moment</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 3: MachAuto Expo 2015 trophy -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="MachAuto Expo 2015 Award"
            data-desc="Recognition at MachAuto Expo 2015 for contribution to machine tools and automation."
            data-full="gallery/3.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/3.png" alt="MachAuto Expo 2015 trophy" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-trophy"></i> Award
              </span>
              <h3>MachAuto Expo 2015</h3>
              <p>Awarded for innovation in induction heating machines.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-regular fa-calendar"></i> 2015</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 4: MachAuto Expo 2020 trophies -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="MachAuto Expo 2020 Recognition"
            data-desc="Multiple trophies received at MachAuto Expo 2020 for high-performance induction systems."
            data-full="gallery/4.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/4.png" alt="MachAuto Expo 2020 awards" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-trophy"></i> Award
              </span>
              <h3>MachAuto Expo 2020</h3>
              <p>
                Honoured for quality, reliability and technology leadership.
              </p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-regular fa-calendar-check"></i> 2020 Expo</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 5: Golden trophy -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="Excellence Trophy for Performance"
            data-desc="A premium golden trophy symbolising consistent performance and customer trust."
            data-full="gallery/5.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/5.png" alt="Golden excellence trophy" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-medal"></i> Award
              </span>
              <h3>Excellence in Industry</h3>
              <p>Rewarding dedication to quality and service.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-star"></i> Excellence Award</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 6: AMTEX 2014 award -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="AMTEX 2014 Exhibition Award"
            data-desc="Awarded at AMTEX 2014 for participation and contribution to the Asian machine tool exhibition."
            data-full="gallery/6.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/6.png" alt="AMTEX 2014 award" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-trophy"></i> Award
              </span>
              <h3>AMTEX 2014</h3>
              <p>Recognised among leading machine tool manufacturers.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-regular fa-calendar"></i> 2014</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 7: India Expo trophy -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="India Expo Recognition Trophy"
            data-desc="Trophy received at an India industrial expo for innovation and reliable solutions."
            data-full="gallery/7.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/7.png" alt="India expo recognition trophy" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-trophy"></i> Award
              </span>
              <h3>India Expo Honour</h3>
              <p>Highlighting strong presence in national exhibitions.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-industry"></i> Expo Recognition</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 8: Make in India lion trophy -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="Make in India Themed Award"
            data-desc="A unique MachAuto award featuring the iconic 'Make in India' lion, symbolising manufacturing excellence."
            data-full="gallery/8.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/8.png" alt="Make in India lion trophy" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-lion"></i> Award
              </span>
              <h3>Make in India Recognition</h3>
              <p>Showcasing commitment to Indian manufacturing growth.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-flag"></i> MachAuto Honour</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 9: National Achievers award plate -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="National Achievers Award"
            data-desc="National Achievers Award for Induction Heating Machines & Technology presented to Malhotra Technologies."
            data-full="gallery/9.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/9.png" alt="National achievers award plate" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-medal"></i> Award
              </span>
              <h3>National Achievers Award</h3>
              <p>Recognising outstanding contribution to the industry.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-award"></i> National Level</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 10: Certificate of recognition -->
          <div
            class="gallery-item"
            data-category="certificates"
            data-title="India 5000 Best MSME Award Certificate"
            data-desc="Certificate of recognition presented to Malhotra Technologies for outstanding quality and customer satisfaction."
            data-full="gallery/10.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/10.png"
                alt="India 5000 Best MSME award certificate"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-certificate"></i> Certificate
              </span>
              <h3>India 5000 Best MSME</h3>
              <p>Recognised for excellence in quality and service.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-regular fa-circle-check"></i> Certification</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 11: India 5000 Best MSME Trophy (solo) -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="India 5000 Best MSME Awards Trophy"
            data-desc="Winner trophy presented to Malhotra Technologies under the India 5000 Best MSME Awards."
            data-full="gallery/11.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/11.png"
                alt="India 5000 Best MSME awards trophy"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-trophy"></i> Award
              </span>
              <h3>India 5000 Best MSME Trophy</h3>
              <p>
                Honouring performance and reliability in MSME manufacturing.
              </p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-regular fa-calendar"></i> Winner – 2017</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 12: India 5000 Trophy – alternate frame -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="India 5000 Best MSME Trophy Display"
            data-desc="Elegant display of the India 5000 Best MSME Awards trophy at the Malhotra Technologies office."
            data-full="gallery/12.png"
          >
            <div class="gallery-img-wrap">
              <img src="gallery/12.png" alt="India 5000 MSME trophy display" />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-trophy"></i> Award
              </span>
              <h3>Award Trophy Display</h3>
              <p>Showcasing national recognition in a proud office corner.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-building"></i> Office Display</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 13: Trophy + Certificate (small frame) -->
          <div
            class="gallery-item"
            data-category="certificates"
            data-title="India 5000 Award – Trophy & Certificate"
            data-desc="India 5000 Best MSME Awards trophy placed alongside the official certificate of recognition."
            data-full="gallery/13.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/13.png"
                alt="India 5000 MSME trophy with certificate"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-certificate"></i> Certificate
              </span>
              <h3>Trophy with Certificate</h3>
              <p>Symbolising trust, quality and consistent delivery.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-regular fa-circle-check"></i> Certified
                Winner</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 14: Trophy + Certificate + flowers (large frame) -->
          <div
            class="gallery-item"
            data-category="certificates"
            data-title="India 5000 Award – Full Recognition Setup"
            data-desc="Detailed view of the India 5000 Best MSME trophy and certificate with a floral arrangement at the Malhotra Technologies office."
            data-full="gallery/14.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/14.png"
                alt="India 5000 MSME trophy, certificate and flowers"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-award"></i> Recognition
              </span>
              <h3>India 5000 Best MSME Display</h3>
              <p>A proud corner celebrating national-level appreciation.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-star"></i> Best MSME Award</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 15: Exhibition Stall with Induction Machines -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="Exhibition Stall Showcasing Induction Heating Machines"
            data-desc="Malhotra Technologies stall at an industrial exhibition, displaying a full range of induction heating machines."
            data-full="gallery/15.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/15.png"
                alt="Exhibition stall of Malhotra Technologies with induction heating machines"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-store"></i> Exhibition
              </span>
              <h3>Live Expo Demonstration</h3>
              <p>Engaging visitors with live demos of heating solutions.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-industry"></i> Trade Expo Stall</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 16: National Achievers Forum – Certificate Moment -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="National Achievers Recognition Forum – Felicitation"
            data-desc="Receiving honour at the National Achievers Recognition Forum in the presence of distinguished dignitaries."
            data-full="gallery/16.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/16.png"
                alt="National Achievers Recognition Forum certificate handover"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-people-group"></i> Felicitation
              </span>
              <h3>National Achievers Felicitation</h3>
              <p>
                Celebrating contribution to the industrial and MSME ecosystem.
              </p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-regular fa-calendar"></i> Award Ceremony</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 17: National Achievers Forum – Group Photo -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="National Achievers Forum – Group Recognition"
            data-desc="Group photograph with awardees and chief guests at the National Achievers Recognition Forum."
            data-full="gallery/17.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/17.png"
                alt="Group photo at National Achievers Recognition Forum"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-users"></i> Felicitation
              </span>
              <h3>National Achievers Group Photo</h3>
              <p>
                A proud moment shared with fellow achievers and dignitaries.
              </p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-camera"></i> Group Capture</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 18: Stage Award with Certificate -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="Stage Felicitation with Industry Leaders"
            data-desc="On-stage award presentation, receiving a certificate and trophy from eminent guests and dignitaries."
            data-full="gallery/18.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/18.png"
                alt="Stage award ceremony with certificate presentation"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-award"></i> Ceremony
              </span>
              <h3>On-Stage Award Presentation</h3>
              <p>Recognising excellence in technology and entrepreneurship.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-solid fa-microphone-lines"></i> Stage
                Highlight</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 19: Medal & Certificate at National Achievers Forum -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="Medal of Honour at National Achievers Forum"
            data-desc="Receiving a medal and framed certificate at the National Achievers Recognition Forum."
            data-full="gallery/19.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/19.png"
                alt="Medal being awarded at National Achievers Forum"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-medal"></i> Honour
              </span>
              <h3>Medal of Recognition</h3>
              <p>Honoured for leadership and contribution to the industry.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-award"></i> National Honour</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 20: Networking & Industry Connect -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="Industry Networking & Recognition"
            data-desc="Candid moment with industry colleagues during an award and networking event."
            data-full="gallery/20.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/20.png"
                alt="Networking and candid photo with industry colleague"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-handshake"></i> Networking
              </span>
              <h3>Industry Connect</h3>
              <p>Building strong relationships beyond the awards stage.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-regular fa-face-smile"></i> Candid Moment</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 21: MACHMA Expo Group Felicitation -->
          <div
            class="gallery-item"
            data-category="ceremony"
            data-title="MACHMA Expo Felicitation with Delegates"
            data-desc="Group felicitation at MACHMA Expo, with industry delegates and organisers presenting a recognition memento to Malhotra Technologies."
            data-full="gallery/21.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/21.png"
                alt="Group felicitation photo at MACHMA Expo"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-store"></i> Expo Felicitation
              </span>
              <h3>MACHMA Expo Recognition</h3>
              <p>Honoured among peers at a leading industry exhibition.</p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span><i class="fa-solid fa-industry"></i> MACHMA Expo</span>
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- 22: National Achievers Forum – Award Plate & Certificate -->
          <div
            class="gallery-item"
            data-category="awards"
            data-title="National Achievers Recognition – Award Plate & Certificate"
            data-desc="Receiving the National Achievers Recognition Forum award plate and framed certificate for excellence in induction heating machines & technology."
            data-full="gallery/22.png"
          >
            <div class="gallery-img-wrap">
              <img
                src="gallery/22.png"
                alt="National Achievers award plate and certificate being presented"
              />
            </div>
            <div class="gallery-overlay">
              <span class="gallery-overlay-tag">
                <i class="fa-solid fa-medal"></i> National Award
              </span>
              <h3>National Achievers Honour</h3>
              <p>
                Awarded for outstanding contribution to the induction heating
                industry.
              </p>
              <div class="gallery-zoom-icon">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </div>
            </div>
            <div class="gallery-meta">
              <span
                ><i class="fa-regular fa-calendar"></i> Felicitation
                Ceremony</span
              >
              <span><i class="fa-regular fa-image"></i> Click to enlarge</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== LIGHTBOX MODAL ========== -->
    <div class="lightbox" id="lightbox">
      <div class="lightbox-inner">
        <div class="lightbox-img-wrap">
          <img src="" alt="Gallery image enlarged" id="lightboxImg" />
        </div>
        <div class="lightbox-caption">
          <div class="lightbox-caption-text">
            <div class="lightbox-title" id="lightboxTitle">Title</div>
            <div class="lightbox-desc" id="lightboxDesc">Description</div>
          </div>
          <button class="lightbox-close-btn" id="lightboxClose">
            <i class="fa-solid fa-xmark"></i> Close
          </button>
        </div>
      </div>
    </div>

    <!-- ========== FOOTER (same as home) ========== -->
  <?php include "footer.php"?>
 