<?php include "header.php"?>


    <!-- VIDEO PAGE CSS -->
    <style>
      /* ===== HERO ===== */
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

      /* ===== VIDEO SECTIONS WRAPPER ===== */
      .video-section {
        background: #f5f7fb;
        padding: 70px 0 80px;
      }

      .video-intro {
        text-align: center;
        max-width: 780px;
        margin: 0 auto 40px;
      }

      .video-intro h2 {
        font-family: var(--heading);
        font-size: 2rem;
        color: var(--mt-text-dark);
        margin-bottom: 8px;
      }

      .video-intro p {
        font-family: var(--para);
        font-size: 0.95rem;
        color: #4b5563;
        line-height: 1.7;
      }

      /* Each block (one heading + its videos) */
      .video-block {
        margin-bottom: 50px;
      }

      .video-block-header {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 15px;
      }

      .video-block-title {
        font-family: var(--heading);
        font-size: 1.5rem;
        color: #0f172a;
      }

      .video-count-pill {
        font-family: var(--para);
        font-size: 0.8rem;
        padding: 4px 10px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
      }

      /* Grid & cards (4 per row on desktop) */
      .video-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
      }

      /* Tablet: 2 per row */
      @media (max-width: 1024px) {
        .video-grid {
          grid-template-columns: repeat(2, minmax(0, 1fr));
        }
      }

      /* Mobile: 1 per row */
      @media (max-width: 640px) {
        .video-grid {
          grid-template-columns: 1fr;
        }
      }

      .video-item {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        background: #0f172a;
        box-shadow: 0 16px 35px rgba(15, 23, 42, 0.2);
        cursor: pointer;
        transform: translateY(0);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
      }

      .video-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 22px 45px rgba(15, 23, 42, 0.35);
      }

      .video-thumb-wrap {
        position: relative;
        width: 100%;
        padding-top: 60%; /* 16:9-ish */
        overflow: hidden;
      }

      .video-thumb-wrap img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
      }

      .video-item:hover .video-thumb-wrap img {
        transform: scale(1.08);
      }

      /* Play icon */
      .video-play-icon {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
      }

      .video-play-icon span {
        width: 60px;
        height: 60px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.85);
        border: 2px solid rgba(148, 163, 184, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #e5f0ff;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.8);
        transition: transform 0.2s ease, box-shadow 0.2s ease,
          border-color 0.2s ease;
      }

      .video-item:hover .video-play-icon span {
        transform: scale(1.06);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.95);
        border-color: #38bdf8;
      }

      /* Overlay text */
      .video-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
          to top,
          rgba(15, 23, 42, 0.9),
          rgba(15, 23, 42, 0.1)
        );
        opacity: 0;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 16px 18px;
        transition: opacity 0.25s ease;
      }

      .video-item:hover .video-overlay {
        opacity: 1;
      }

      .video-overlay-tag {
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

      .video-overlay h3 {
        font-family: var(--heading);
        font-size: 1rem;
        color: #ffffff;
        margin-bottom: 3px;
      }

      .video-overlay p {
        font-family: var(--para);
        font-size: 0.85rem;
        color: #cbd5e1;
        margin: 0;
      }

      .video-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px 10px;
        background: #0b1220;
        border-top: 1px solid rgba(15, 23, 42, 0.9);
      }

      .video-meta span {
        font-size: 0.78rem;
        color: #a5b4fc;
        font-family: var(--para);
      }

      .video-meta i {
        font-size: 0.8rem;
        color: #60a5fa;
      }

      /* ===== LIGHTBOX (video player) ===== */
      .video-lightbox {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.9);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
      }

      .video-lightbox.is-open {
        display: flex;
      }

      .video-lightbox-inner {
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

      .video-lightbox-player {
        background: #0b1120;
      }

      .video-lightbox-player video {
        width: 100%;
        height: auto;
        max-height: 70vh;
        display: block;
        outline: none;
      }

      .video-lightbox-caption {
        padding: 12px 16px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
      }

      .video-lightbox-caption-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
      }

      .video-lightbox-title {
        font-family: var(--heading);
        font-size: 1rem;
        color: #e5f0ff;
      }

      .video-lightbox-desc {
        font-family: var(--para);
        font-size: 0.85rem;
        color: #9ca3af;
      }

      .video-lightbox-close-btn {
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

      .video-lightbox-close-btn i {
        font-size: 0.85rem;
      }

      .video-lightbox-close-btn:hover {
        background: #dc2626;
        border-color: #fecaca;
      }

      /* ===== FIX YOUTUBE VIDEO SIZE ===== */
      .video-lightbox-player {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9; /* 🔥 THIS IS THE KEY */
        background: #000;
      }

      .video-lightbox-player iframe,
      .video-lightbox-player video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: none;
      }

      /* ===== RESPONSIVE ===== */
      @media (max-width: 768px) {
        .sub-hero {
          padding: 60px 0 65px;
        }

        .sub-hero-title {
          font-size: 1.9rem;
        }

        .video-section {
          padding: 55px 0 65px;
        }

        .video-block-header {
          flex-direction: column;
          align-items: flex-start;
        }
      }

      @media (max-width: 480px) {
        .video-meta {
          flex-direction: column;
          align-items: flex-start;
          gap: 4px;
        }
      }
    </style>
  </head>

  <body>
    <!-- ========== HEADER (same as other pages) ========== -->

    <!-- ========== HERO ========== -->
    <section class="sub-hero">
      <div class="container">
        <h1 class="sub-hero-title">Video Gallery</h1>
        <p class="sub-hero-subtitle">
          Watch Malhotra Technologies induction machines in real action – from
          heating and brazing to hardening and forging applications.
        </p>
        <p class="sub-hero-breadcrumb">
          <a href="index.html">Home</a> &raquo;
          <span>Video Gallery</span>
        </p>
      </div>
    </section>

    <!-- ========== VIDEO SECTIONS (4 headings) ========== -->
    <section class="video-section">
      <div class="container">
        <div class="video-intro">
          <h2>Machines, Processes &amp; Live Demos</h2>
          <p>
            All videos are arranged section-wise as per machine type so your
            customers can quickly find the exact process they’re interested in.
          </p>
        </div>

        <!-- 1. Induction Heating Machine (8 videos) -->
        <div class="video-block" id="heating-videos">
          <div class="video-block-header">
            <h3 class="video-block-title">Induction Heating Machine</h3>
            <span class="video-count-pill">8 Videos</span>
          </div>

          <div class="video-grid">
            <!-- 1 -->
            <div
              class="video-item"
              data-title="Induction Heating Machine Demo"
              data-desc="Live demonstration of the induction heating machine in action."
              data-youtube-id="KFoeTvFVf8c"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/KFoeTvFVf8c/hqdefault.jpg"
                  alt="Induction Heating Machine Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>
                  Live demonstration of the induction heating machine in action.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:48 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 2 -->
            <div
              class="video-item"
              data-title="Advanced Induction Heating Demo"
              data-desc="Watch this advanced induction heating process in action."
              data-youtube-id="bycQ8Cl1cXY"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/bycQ8Cl1cXY/hqdefault.jpg"
                  alt="Advanced Induction Heating Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>Watch this advanced induction heating process in action.</p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:23 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 3 -->
            <div
              class="video-item"
              data-title="Induction Heating & Brazing Demo"
              data-desc="Live induction heating and brazing demonstration from our factory."
              data-youtube-id="ILkwrRFCRGA"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/ILkwrRFCRGA/hqdefault.jpg"
                  alt="Induction Heating & Brazing Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>
                  Live induction heating and brazing demonstration from our
                  factory.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:14 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 4 -->
            <div
              class="video-item"
              data-title="Induction Heating Demo"
              data-desc="Watch the precise induction heating process in action."
              data-youtube-id="ssDJoF9wKz0"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/ssDJoF9wKz0/hqdefault.jpg"
                  alt="Induction Heating Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>Watch the precise induction heating process in action.</p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:16 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 5 -->
            <div
              class="video-item"
              data-title="Induction Process Demo"
              data-desc="Live demonstration of induction heating application."
              data-youtube-id="gBDhoWtnXDU"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/gBDhoWtnXDU/hqdefault.jpg"
                  alt="Induction Process Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>Live demonstration of induction heating application.</p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:57 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 6 -->
            <div
              class="video-item"
              data-title="Induction Heating Demo 10"
              data-desc="Industrial induction heating process demonstration."
              data-youtube-id="wNZGPJ-51lY"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/wNZGPJ-51lY/hqdefault.jpg"
                  alt="Induction Heating Demo 10"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>Stable and repeatable heating cycle.</p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:22 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>
            <!-- 7 -->
            <div
              class="video-item"
              data-title="Induction Heating Demo 9"
              data-desc="Live induction heating process demonstration."
              data-youtube-id="ENZWzvgaRHo"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/ENZWzvgaRHo/hqdefault.jpg"
                  alt="Induction Heating Demo 9"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>Uniform and controlled heating process.</p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:36 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 8 -->
            <div
              class="video-item"
              data-title="Induction Heating Demo 8"
              data-desc="Short description of heating video 8."
              data-youtube-id="GBB90WkH2BU"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/GBB90WkH2BU/hqdefault.jpg"
                  alt="Gold Silver Melting Furnace Video"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Heating Machine Demo</h3>
                <p>
                  Live demonstration of the induction heating machine in action.
                </p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:25 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Induction Brazing Machine (8 videos) -->
        <div class="video-block" id="brazing-videos">
          <div class="video-block-header">
            <h3 class="video-block-title">Induction Brazing Machine</h3>
            <span class="video-count-pill">8 Videos</span>
          </div>

          <div class="video-grid">
            <!-- 1 -->
            <div
              class="video-item"
              data-title="Induction Heating Operational Demo"
              data-desc="Step-by-step induction heating machine operation demonstration."
              data-youtube-id="Q_nLqHL55So"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/Q_nLqHL55So/hqdefault.jpg"
                  alt="Induction Heating Operational Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>
                  Step-by-step induction heating machine operation
                  demonstration.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~1:00 min</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 2 -->
            <div
              class="video-item"
              data-title="Industrial Heating & Process Demo"
              data-desc="Watch this detailed industrial heating and process demonstration."
              data-youtube-id="R_un6kqyChI"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/R_un6kqyChI/hqdefault.jpg"
                  alt="Industrial Heating & Process Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>
                  Watch this detailed industrial heating and process
                  demonstration.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:10 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 3 -->
            <div
              class="video-item"
              data-title="Advanced Induction Heating Equipment Demo"
              data-desc="Watch this advanced induction heating equipment demo in action."
              data-youtube-id="_9NKdf9xzIY"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/_9NKdf9xzIY/hqdefault.jpg"
                  alt="Advanced Induction Heating Equipment Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>
                  Watch this advanced induction heating equipment demo in
                  action.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:35 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 4 -->
            <div
              class="video-item"
              data-title="Induction Heating Process Overview"
              data-desc="Detailed overview of the induction heating process in action."
              data-youtube-id="O9Bik7iqeUo"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/O9Bik7iqeUo/hqdefault.jpg"
                  alt="Induction Heating Process Overview"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>
                  Detailed overview of the induction heating process in action.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:34 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 5 -->
            <div
              class="video-item"
              data-title="Brazing Demo 5"
              data-desc="Short description of brazing video 5."
              data-video="Brazing_Machine/DIOMAND SEGMENT BRASS BRAZING.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Brazing
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~1:49 min</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 6 -->
            <div
              class="video-item"
              data-title="Brazing Demo 6"
              data-desc="Short description of brazing video 6."
              data-video="Brazing_Machine/Copper Tube Brazing.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Brazing
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:08 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 7 -->
            <div
              class="video-item"
              data-title="Brazing Demo 7"
              data-desc="Short description of brazing video 7."
              data-video="Brazing_Machine/Copper Heating hand held brazing machine.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Brazing
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~0:17 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 8 -->
            <div
              class="video-item"
              data-title="Brazing Demo 8"
              data-desc="Short description of brazing video 8."
              data-video="Brazing_Machine/brazing.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Brazing
                </span>
                <h3>Induction Brazing Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:34 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>


          </div>
        </div>

        <!-- 3. Induction Hardening Machine (8 videos) -->
        <div class="video-block" id="hardening-videos">
          <div class="video-block-header">
            <h3 class="video-block-title">Induction Hardening Machine</h3>
            <span class="video-count-pill">8 Videos</span>
          </div>

          <div class="video-grid">
            <!-- 1 -->
            <div
              class="video-item"
              data-title="Induction Heating Demo"
              data-desc="A detailed induction heating demonstration from our process videos."
              data-youtube-id="Kme0JmiPb-k"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/Kme0JmiPb-k/hqdefault.jpg"
                  alt="Induction Heating Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  A detailed induction heating demonstration from our process
                  videos.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:34 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 2 -->
            <div
              class="video-item"
              data-title="Induction Heating Demo"
              data-desc="Watch this induction heating demo showcasing performance and uniform heating."
              data-youtube-id="JotsOu2YeOk"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/JotsOu2YeOk/hqdefault.jpg"
                  alt="Induction Heating Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  Watch this induction heating demo showcasing performance and
                  uniform heating.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~1:15 min</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 3–13: generic demos -->
            <!-- 3 -->
            <div
              class="video-item"
              data-title="Induction Heating Demonstration"
              data-desc="Experience this real induction heating demonstration in action."
              data-youtube-id="f5WYdgkVVdo"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/f5WYdgkVVdo/hqdefault.jpg"
                  alt="Induction Heating Demonstration"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  Experience this real induction heating demonstration in
                  action.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:35 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 4 -->
            <div
              class="video-item"
              data-title="Induction Heating Video Demo"
              data-desc="Watch this induction heating demonstration showcasing precise temperature control."
              data-youtube-id="IggHsELwa-g"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/IggHsELwa-g/hqdefault.jpg"
                  alt="Induction Heating Video Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  Watch this induction heating demonstration showcasing precise
                  temperature control.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:38 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 5 -->
            <div
              class="video-item"
              data-title="Induction Heating Demonstration"
              data-desc="Watch this induction heating demo showing performance and uniform heating."
              data-youtube-id="orB0yJ1nStQ"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/orB0yJ1nStQ/hqdefault.jpg"
                  alt="Induction Heating Demonstration"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  Watch this induction heating demo showing performance and
                  uniform heating.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:34 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 6 -->
            <div
              class="video-item"
              data-title="Induction Heating Machine Demonstration"
              data-desc="An induction heating machine in action — precise heating demo."
              data-youtube-id="ytu91jxWN3A"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/ytu91jxWN3A/hqdefault.jpg"
                  alt="Induction Heating Machine Demonstration"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  An induction heating machine in action — precise heating demo.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:26 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 7 -->
            <div
              class="video-item"
              data-title="Induction Heating Process Demo"
              data-desc="See this induction heating process demonstration with precision and performance."
              data-youtube-id="JmRajPNNVwM"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/JmRajPNNVwM/hqdefault.jpg"
                  alt="Induction Heating Process Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  See this induction heating process demonstration with
                  precision and performance.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:11 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 8 -->
            <div
              class="video-item"
              data-title="Induction Heating Performance Demo"
              data-desc="Watch this performance induction heating demonstration in action."
              data-youtube-id="zhB2gDkhLSk"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/zhB2gDkhLSk/hqdefault.jpg"
                  alt="Induction Heating Performance Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Hardening Machine Demo</h3>
                <p>
                  Watch this performance induction heating demonstration in
                  action.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:51 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

   

       

         




          </div>
        </div>

        <!-- 4. Induction Forging Machine (8 videos) -->
        <div class="video-block" id="forging-videos">
          <div class="video-block-header">
            <h3 class="video-block-title">Induction Forging Machine</h3>
            <span class="video-count-pill">8 Videos</span>
          </div>

          <div class="video-grid">
            <!-- 1 -->
            <div
              class="video-item"
              data-title="Induction Heating Demo"
              data-desc="Live induction heating demonstration with precise control."
              data-youtube-id="V9XT26tQjfQ"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/V9XT26tQjfQ/hqdefault.jpg"
                  alt="Induction Heating Demo"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>
                  Live induction heating demonstration with precise control.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:51 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 2 -->
            <div
              class="video-item"
              data-title="Induction Heating Process Overview"
              data-desc="Detailed overview of induction heating process demonstration."
              data-youtube-id="Tc4DOpIipN0"
            >
              <div class="video-thumb-wrap">
                <img
                  src="https://img.youtube.com/vi/Tc4DOpIipN0/hqdefault.jpg"
                  alt="Induction Heating Process Overview"
                />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>

              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-simple"></i> Heating
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>
                  Detailed overview of induction heating process demonstration.
                </p>
              </div>

              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~1:30 min</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 3 -->
            <div
              class="video-item"
              data-title="Forging Demo 3"
              data-desc="Short description of forging video 3."
              data-video="Forging_Machine/Bolt Forging Induction Heating Machine.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-curved"></i> Forging
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:32 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 4 -->
            <div
              class="video-item"
              data-title="Forging Demo 4"
              data-desc="Short description of forging video 4."
              data-video="Forging_Machine/brass forging video.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-curved"></i> Forging
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~ 00:54 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 5 -->
            <div
              class="video-item"
              data-title="Forging Demo 5"
              data-desc="Short description of forging video 5."
              data-video="Forging_Machine/end forging.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-curved"></i> Forging
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~2:01 min</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 6 -->
            <div
              class="video-item"
              data-title="Forging Demo 6"
              data-desc="Short description of forging video 6."
              data-video="Forging_Machine/end heating and punch press.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-curved"></i> Forging
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~00:55 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 7 -->
            <div
              class="video-item"
              data-title="Forging Demo 7"
              data-desc="Short description of forging video 7."
              data-video="Forging_Machine/end heating forging round.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-curved"></i> Forging
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~00:12 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>

            <!-- 8 -->
            <div
              class="video-item"
              data-title="Forging Demo 8"
              data-desc="Short description of forging video 8."
              data-video="Forging_Machine/end heating high frequency heating machine.mp4"
            >
              <div class="video-thumb-wrap">
                <img data-auto-thumb alt="Video thumbnail" />

                <div class="video-play-icon">
                  <span><i class="fa-solid fa-play"></i></span>
                </div>
              </div>
              <div class="video-overlay">
                <span class="video-overlay-tag">
                  <i class="fa-solid fa-fire-flame-curved"></i> Forging
                </span>
                <h3>Induction Forging Machine Demo</h3>
                <p>Replace with your own description.</p>
              </div>
              <div class="video-meta">
                <span><i class="fa-regular fa-clock"></i> ~00:58 sec</span>
                <span><i class="fa-solid fa-video"></i> Tap to play</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== VIDEO LIGHTBOX MODAL ========== -->
    <div class="video-lightbox" id="videoLightbox">
      <div class="video-lightbox-inner">
        <div class="video-lightbox-player">
          <video id="lightboxVideo" controls></video>
        </div>
        <div class="video-lightbox-caption">
          <div class="video-lightbox-caption-text">
            <div class="video-lightbox-title" id="videoLightboxTitle"></div>
            <div class="video-lightbox-desc" id="videoLightboxDesc"></div>
          </div>
          <button class="video-lightbox-close-btn" id="videoLightboxClose">
            <i class="fa-solid fa-xmark"></i> Close
          </button>
        </div>
      </div>
    </div>
    <!-- ========== CALLBACK / FOOTER SECTION ========== -->
    <section class="callback-cta">
      <div class="container">
        <div class="callback-cta__inner">
          <!-- LEFT: message + bullets -->
          <div class="callback-cta__content">
            <p class="callback-cta__eyebrow">Talk to Our Experts</p>
            <h2>When It Comes to Reliability,<br />We Are the One You Need.</h2>

            <p class="callback-cta__text">
              Get the right induction heating solution tailored to your
              application, production volume, and quality requirements.
            </p>

            <ul class="callback-cta__points">
              <li>
                <i class="fa-solid fa-check"></i> Application-specific guidance
              </li>
              <li>
                <i class="fa-solid fa-check"></i> Optimized for energy &amp;
                cycle time
              </li>
              <li>
                <i class="fa-solid fa-check"></i> Support from design to
                commissioning
              </li>
            </ul>

            <a href="#products" class="callback-cta__secondary-btn">
              <span>Know More</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>

          <!-- RIGHT: glassmorphism call-back form -->
          <div class="callback-cta__card">
            <h3>Request a Callback</h3>
            <p class="callback-cta__card-text">
              Share a few details and our team will get back to you with the
              best-fit solution for your process.
            </p>

            <form class="callback-form">
              <div class="callback-form__row">
                <div class="field">
                  <label>Your Name</label>
                  <input type="text" placeholder="Enter your name" />
                </div>
              </div>

              <div class="callback-form__row callback-form__row--two">
                <div class="field">
                  <label>Your Email</label>
                  <input type="email" placeholder="you@example.com" />
                </div>
                <div class="field">
                  <label>Confirm Email</label>
                  <input type="email" placeholder="Re-enter email" />
                </div>
              </div>

              <div class="callback-form__row callback-form__row--two">
                <div class="field">
                  <label>Contact No</label>
                  <input type="text" placeholder="+91-" />
                </div>
                <div class="field">
                  <label>Purpose of Contact</label>
                  <input type="text" placeholder="e.g. Hardening line" />
                </div>
              </div>

              <div class="callback-form__row">
                <div class="field">
                  <label>Your Message</label>
                  <textarea
                    rows="3"
                    placeholder="Tell us briefly about your requirement"
                  ></textarea>
                </div>
              </div>

              <button type="submit" class="callback-cta__primary-btn">
                <span>Request Call</span>
                <i class="fa-solid fa-phone-volume"></i>
              </button>

              <p class="callback-cta__small-note">
                We usually respond within <strong>24 working hours.</strong>
              </p>
            </form>
          </div>
        </div>

        <!-- BOTTOM CONTACT STRIP -->
        <div class="callback-cta__strip">
          <div class="strip-left">
            <span class="strip-label">We’re here to help – Call us today</span>
            <span class="strip-address">
              Address: GR36A/2, Ganpati Dham Industrial Area, Bahadurgarh –
              124507 (Haryana)
            </span>
          </div>

          <a href="tel:+918199000995" class="strip-phone">
            <i class="fa-solid fa-phone"></i>
            <span>+91-8199000995</span>
            <i class="fa-solid fa-arrow-right-long strip-arrow"></i>
          </a>
        </div>
      </div>
    </section>

  <?php include "footer.php"?>
  