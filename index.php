<?php include "header.php"?>

    <!-- ========== HERO SECTION (with slider) ========== -->
    <section class="home-hero">
      <!-- Slides wrapper -->
      <div class="home-hero__slides">
        <div
          class="home-hero__slide is-active"
          style="background-image: url('img/1.jpg')"
        ></div>

        <div
          class="home-hero__slide is-active"
          style="background-image: url('img/2.jpg')"
        ></div>

        <div
          class="home-hero__slide"
          style="background-image: url('img/3.jpg')"
        ></div>
      </div>

      <!-- Dark overlay -->
      <div class="home-hero__overlay"></div>

      <!-- Text content -->
      <div class="home-hero__content container">


        <!-- <a href="#products" class="home-hero__btn">READ MORE</a> -->
      </div>
    </section>

    <!-- ========== WHY INDUCTION SECTION ========== -->
    <section class="why-induction-pro" id="why-induction">
      <div class="container">
        <div class="why-induction-pro__inner">
          <!-- Left side: main message -->
          <div class="why-induction-pro__intro">
            <h2>Why Use Induction Heating?</h2>
            <p class="why-induction-pro__lead">
              Induction heating delivers fast, accurate, and contact-free
              heating for metals — with excellent energy efficiency and tight
              temperature control.
            </p>
            <p class="why-induction-pro__text">
              Because the heat is generated directly inside the workpiece, you
              get consistent results, less material waste, and shorter cycle
              times compared to traditional furnaces or gas heating.
            </p>
          </div>

          <!-- Right side: key reasons -->
          <div class="why-induction-pro__reasons">
            <article class="reason">
              <div class="reason__number">01</div>
              <div class="reason__icon">
                <i class="fa-solid fa-bolt"></i>
              </div>
              <div class="reason__content">
                <h3>Higher Energy Efficiency</h3>
                <p>
                  Power is focused only where it’s needed, significantly
                  reducing energy consumption per part and lowering operating
                  costs.
                </p>
              </div>
            </article>

            <article class="reason">
              <div class="reason__number">02</div>
              <div class="reason__icon">
                <i class="fa-solid fa-bullseye"></i>
              </div>
              <div class="reason__content">
                <h3>Precision &amp; Repeatability</h3>
                <p>
                  Digital control of power, temperature, and time gives
                  repeatable heating profiles for critical components and tight
                  tolerances.
                </p>
              </div>
            </article>

            <article class="reason">
              <div class="reason__number">03</div>
              <div class="reason__icon">
                <i class="fa-solid fa-droplet"></i>
              </div>
              <div class="reason__content">
                <h3>Cleaner, Safer Process</h3>
                <p>
                  No open flame, no direct contact, and minimal oxidation make
                  induction ideal for modern manufacturing environments.
                </p>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== PRODUCTS SECTION (NEW) ========== -->
    <section class="products-modern" id="products">
      <div class="container">
        <div class="products-modern__header">
          <h2 class="products-modern__title">Our Products</h2>
          <p class="products-modern__subtitle">
            Malhotra Technologies offers a complete range of induction heating
            solutions designed for precision, high efficiency, and industrial
            reliability.
          </p>
        </div>

        <div class="products-showcase">
          <!-- LEFT: Big feature card -->
          <div class="products-feature">
            <!-- Heating -->
            <article class="product-feature is-active" data-product="heating">
              <div class="product-feature__image">
                <img src="img/Induction.png" alt="Induction Heating Machine" />
              </div>
              <div class="product-feature__content">
                <span class="product-feature__tag">Heating</span>
                <h3>Induction Heating Machine</h3>
                <p>
                  Ideal for preheating, annealing, surface heating, and shrink
                  fitting. Provides fast, consistent heating with accurate
                  temperature control and high energy efficiency.
                </p>
                <ul class="product-feature__points">
                  <li>Fast & uniform heating</li>
                  <li>Excellent energy efficiency</li>
                  <li>Perfect for preheating & annealing</li>
                </ul>
                <a href="#" class="product-feature__btn">Read More</a>
              </div>
            </article>

            <!-- Forging -->
            <article class="product-feature" data-product="forging">
              <div class="product-feature__image">
                <img
                  src="img/Metal_Forging_New.jpg"
                  alt="Induction Forging Machine"
                />
              </div>
              <div class="product-feature__content">
                <span class="product-feature__tag">Forging</span>
                <h3>Induction Forging Machine</h3>
                <p>
                  Built for high-volume forging lines that require uniform
                  billet heating, shorter cycle times, reduced scale, and
                  excellent repeatability.
                </p>
                <ul class="product-feature__points">
                  <li>Uniform billet heating</li>
                  <li>Shorter cycle times</li>
                  <li>Reliable performance in production lines</li>
                </ul>
                <a href="#" class="product-feature__btn">Read More</a>
              </div>
            </article>

            <!-- Brazing -->
            <article class="product-feature" data-product="brazing">
              <div class="product-feature__image">
                <img src="img/Brazing.png" alt="Induction Brazing Machine" />
              </div>
              <div class="product-feature__content">
                <span class="product-feature__tag">Brazing</span>
                <h3>Induction Brazing Machine</h3>
                <p>
                  Clean and precise metal joining for pipe fittings, electrical
                  parts, and assemblies while minimizing heat-affected zones and
                  distortion.
                </p>
                <ul class="product-feature__points">
                  <li>Clean, precise joints</li>
                  <li>Low distortion & minimal HAZ</li>
                  <li>Ideal for pipes & electrical parts</li>
                </ul>
                <a href="#" class="product-feature__btn">Read More</a>
              </div>
            </article>

            <!-- Hardening -->
            <article class="product-feature" data-product="hardening">
              <div class="product-feature__image">
                <img
                  src="img/Induction_Hardening_Machine_New.png"
                  alt="Induction Hardening Machine"
                />
              </div>
              <div class="product-feature__content">
                <span class="product-feature__tag">Hardening</span>
                <h3>Induction Hardening Machine</h3>
                <p>
                  Designed for greater surface hardness and wear resistance on
                  shafts, gears, tools, and high-strength components with deep,
                  uniform hardening.
                </p>
                <ul class="product-feature__points">
                  <li>High surface hardness</li>
                  <li>Improved wear resistance</li>
                  <li>Perfect for shafts, gears & tools</li>
                </ul>
                <a href="#" class="product-feature__btn">Read More</a>
              </div>
            </article>
          </div>

          <!-- RIGHT: Vertical product selector -->
          <div class="products-list">
            <button class="product-mini is-active" data-target="heating">
              <div class="product-mini__thumb">
                <img src="img/Induction.png" alt="Induction Heating" />
              </div>
              <div class="product-mini__info">
                <span class="product-mini__label">01</span>
                <h4>Induction Heating</h4>
                <p>Preheating, annealing & surface heating.</p>
              </div>
            </button>

            <button class="product-mini" data-target="forging">
              <div class="product-mini__thumb">
                <img src="img/Metal_Forging_New.jpg" alt="Induction Forging" />
              </div>
              <div class="product-mini__info">
                <span class="product-mini__label">02</span>
                <h4>Induction Forging</h4>
                <p>High-volume billet heating for forging lines.</p>
              </div>
            </button>

            <button class="product-mini" data-target="brazing">
              <div class="product-mini__thumb">
                <img src="img/Brazing.png" alt="Induction Brazing" />
              </div>
              <div class="product-mini__info">
                <span class="product-mini__label">03</span>
                <h4>Induction Brazing</h4>
                <p>Clean metal joining for pipes & components.</p>
              </div>
            </button>

            <button class="product-mini" data-target="hardening">
              <div class="product-mini__thumb">
                <img
                  src="img/Induction_Hardening_Machine_New.png"
                  alt="Induction Hardening"
                />
              </div>
              <div class="product-mini__info">
                <span class="product-mini__label">04</span>
                <h4>Induction Hardening</h4>
                <p>Deep, uniform hardening of shafts & gears.</p>
              </div>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== INDUSTRIES SECTION ========== -->
    <section class="industries-alt" id="industries">
      <div class="container">
        <h2 class="industries-alt__title">Industries We Serve</h2>
        <p class="industries-alt__subtitle">
          Our induction solutions are trusted across multiple sectors where
          precision, reliability, and efficiency are critical.
        </p>

        <div class="industries-grid">
          <!-- 1️⃣ Automotive -->
          <div class="industry-card">
            <div class="industry-img">
              <img src="img/Automotive.jpg" alt="Automotive Industry" />
            </div>
            <div class="industry-info">
              <span class="industry-tag">01 — Automotive</span>
              <h3>Automotive Components & Drivetrain</h3>
              <p>
                Shafts, gears, and other critical power-train parts that demand
                controlled, repeatable heat treatment for durability and wear
                resistance.
              </p>
              <a href="#" class="industry-link">Explore Automotive</a>
            </div>
          </div>

          <!-- 2️⃣ Aerospace -->
          <div class="industry-card">
            <div class="industry-img">
              <img src="img/Aerospace.jpg" alt="Aerospace Industry" />
            </div>
            <div class="industry-info">
              <span class="industry-tag">02 — Aerospace</span>
              <h3>Aerospace & Precision Machining</h3>
              <p>
                Precision components requiring tight temperature control and
                uniform heating for demanding certification standards.
              </p>
              <a href="#" class="industry-link">Explore Aerospace</a>
            </div>
          </div>

          <!-- 3️⃣ Metal Forging -->
          <div class="industry-card">
            <div class="industry-img">
              <img src="img/MetalForging.jpg" alt="Metal Forging" />
            </div>
            <div class="industry-info">
              <span class="industry-tag">03 — Metal Forging</span>
              <h3>High-Volume Metal Forging</h3>
              <p>
                High-speed forging lines that rely on fast, uniform billet
                heating for stable metal flow and reduced cycle time.
              </p>
              <a href="#" class="industry-link">Explore Forging</a>
            </div>
          </div>

          <!-- 4️⃣ Electrical -->
          <div class="industry-card">
            <div class="industry-img">
              <img
                src="img/ElectricalComponents.jpg"
                alt="Electrical Components"
              />
            </div>
            <div class="industry-info">
              <span class="industry-tag">04 — Electrical</span>
              <h3>Electrical Connectors & Busbars</h3>
              <p>
                Accurate brazing and joining of terminals, connectors, and
                contacts with minimal thermal impact on nearby insulation.
              </p>
              <a href="#" class="industry-link">Explore Electrical</a>
            </div>
          </div>

          <!-- 5️⃣ Heavy Engineering -->
          <div class="industry-card">
            <div class="industry-img">
              <img src="img/HeavyEngineering.jpg" alt="Heavy Engineering" />
            </div>
            <div class="industry-info">
              <span class="industry-tag">05 — Heavy Engineering</span>
              <h3>Heavy Engineering & Construction</h3>
              <p>
                Hard-wearing components and weldments requiring deep, reliable
                hardening and stress relief for harsh environments.
              </p>
              <a href="#" class="industry-link">Explore Heavy Engineering</a>
            </div>
          </div>

          <!-- 6️⃣ Tool Manufacturing -->
          <div class="industry-card">
            <div class="industry-img">
              <img src="img/ToolManufacturing.png" alt="Tool Manufacturing" />
            </div>
            <div class="industry-info">
              <span class="industry-tag">06 — Tooling</span>
              <h3>Tool & Die Manufacturing</h3>
              <p>
                Precision-hardened tools and dies with engineered surface
                properties for consistent performance and long tool life.
              </p>
              <a href="#" class="industry-link">Explore Tooling</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== WHY CHOOSE MALHOTRA TECHNOLOGY ========== -->
    <section class="why-ribbon" id="why-choose">
      <div class="container">
        <div class="why-ribbon__header">
          <h2>Why Choose Malhotra Technology?</h2>
          <p>
            We combine innovation, reliability, and performance to deliver
            high-impact industrial heating solutions that you can depend on.
          </p>
        </div>

        <div class="why-ribbon__timeline">
          <!-- 1️⃣ Advanced Technology -->
          <div class="why-item">
            <div class="why-item__icon">
              <i class="fa-solid fa-microchip"></i>
            </div>
            <div class="why-item__card">
              <h3>Advanced Technology</h3>
              <p>
                Innovative engineering and control systems designed for maximum
                efficiency, consistent performance, and precise temperature
                management.
              </p>
            </div>
          </div>

          <!-- 2️⃣ Custom Solutions -->
          <div class="why-item">
            <div class="why-item__icon">
              <i class="fa-solid fa-gears"></i>
            </div>
            <div class="why-item__card">
              <h3>Custom Solutions</h3>
              <p>
                Machines tailored to your process flow, part geometry, and
                production targets — not one-size-fits-all, but built around
                your application.
              </p>
            </div>
          </div>

          <!-- 3️⃣ Durable & Reliable -->
          <div class="why-item">
            <div class="why-item__icon">
              <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="why-item__card">
              <h3>Durable &amp; Reliable</h3>
              <p>
                Heavy-duty components, robust cooling, and tested electronics
                for long service life, stable output, and minimal downtime.
              </p>
            </div>
          </div>

          <!-- 4️⃣ Energy Efficient -->
          <div class="why-item">
            <div class="why-item__icon">
              <i class="fa-solid fa-bolt"></i>
            </div>
            <div class="why-item__card">
              <h3>Energy Efficient</h3>
              <p>
                High efficiency power modules reduce operating costs and help
                you achieve a lower environmental footprint per part produced.
              </p>
            </div>
          </div>

          <!-- 5️⃣ Comprehensive Support -->
          <div class="why-item">
            <div class="why-item__icon">
              <i class="fa-solid fa-headset"></i>
            </div>
            <div class="why-item__card">
              <h3>Comprehensive Support</h3>
              <p>
                From application consulting and installation to training,
                maintenance, and spares — our team stays involved throughout the
                lifecycle.
              </p>
            </div>
          </div>

          <!-- 6️⃣ Global Standards -->
          <div class="why-item">
            <div class="why-item__icon">
              <i class="fa-solid fa-globe"></i>
            </div>
            <div class="why-item__card">
              <h3>Global Standards</h3>
              <p>
                International-quality machines built to global safety and
                performance benchmarks, trusted by customers across industries.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== OUR EXPERTISE SECTION ========== -->
    <section class="expertise-grid" id="expertise">
      <div class="container">
        <div class="expertise-grid__header">
          <h2>Our Expertise</h2>
          <p>
            With decades of experience in industrial heat treatment, we design
            induction systems that combine accuracy, efficiency, and repeatable
            performance for demanding manufacturing environments.
          </p>
        </div>

        <div class="expertise-grid__items">
          <!-- 1️⃣ Accurate Temperature Control -->
          <article class="exp-item">
            <span class="exp-item__number">01</span>
            <div class="exp-item__icon">
              <i class="fa-solid fa-temperature-half"></i>
            </div>
            <h3>Accurate Temperature Control</h3>
            <p>
              Advanced monitoring and automation ensure that every part follows
              the same precise heating profile — batch after batch.
            </p>
          </article>

          <!-- 2️⃣ Even Heating for Any Metal Type -->
          <article class="exp-item">
            <span class="exp-item__number">02</span>
            <div class="exp-item__icon">
              <i class="fa-solid fa-droplet"></i>
            </div>
            <h3>Even Heating for Any Metal Type</h3>
            <p>
              Optimized coil design delivers uniform heating across different
              alloys, geometries, and component sizes.
            </p>
          </article>

          <!-- 3️⃣ Energy-Efficient Operations -->
          <article class="exp-item">
            <span class="exp-item__number">03</span>
            <div class="exp-item__icon">
              <i class="fa-solid fa-bolt"></i>
            </div>
            <h3>Energy-Efficient Operations</h3>
            <p>
              High conversion efficiency and smart power control minimize energy
              usage without sacrificing throughput or quality.
            </p>
          </article>

          <!-- 4️⃣ Repeatable Industrial Performance -->
          <article class="exp-item">
            <span class="exp-item__number">04</span>
            <div class="exp-item__icon">
              <i class="fa-solid fa-arrows-rotate"></i>
            </div>
            <h3>Repeatable Industrial Performance</h3>
            <p>
              Robust system design and process consistency help you maintain the
              highest manufacturing standards over long production runs.
            </p>
          </article>
        </div>
      </div>
    </section>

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