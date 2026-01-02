  <footer class="site-footer">
      <div class="footer-top">
        <div class="container footer-grid">
          <!-- Column 1: Brand & intro -->
          <div class="footer-brand">
            <div class="footer-logo-row">
              <img src="img/Logo3.jpg" alt="Malhotra Technologies logo" />
              <div class="footer-brand-name">
                <h3>Malhotra Technologies</h3>
                <p>Induction Heating Solutions</p>
              </div>
            </div>

            <p class="footer-text">
              We deal in induction heating machine, annealing machine, brazing
              machine, forging heating machine, and all types of heat treatment
              machines.
            </p>

            <div class="footer-social">
              <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="#"><i class="fa-brands fa-twitter"></i></a>
              <a href="#"><i class="fa-brands fa-instagram"></i></a>
              <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
          </div>

          <!-- Column 2: Links -->
          <div class="footer-links">
            <div class="footer-links-block">
              <h4>Useful Links</h4>
              <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="#products">Products</a></li>
                <li><a href="#industries">Industries We Serve</a></li>
                <li><a href="gallery.html">Gallery</a></li>
                <li><a href="video.html">Videos</a></li>
                <li><a href="contact.html">Contact</a></li>
              </ul>
            </div>

            <div class="footer-links-block">
              <h4>Products</h4>
              <ul>
                <li>
                  <a href="#">Medium Frequency Induction Heating Machine</a>
                </li>
                <li>
                  <a href="#">High Frequency Induction Heating Machine</a>
                </li>
                <li>
                  <a href="#"
                    >Super Audio Frequency Induction Heating Machine</a
                  >
                </li>
                <li>
                  <a href="#">Ultra High Frequency Induction Heating Machine</a>
                </li>
                <li><a href="#">Special Purpose</a></li>
              </ul>
            </div>
          </div>

          <!-- Column 3: Location -->
          <div class="footer-location">
            <h4>Location</h4>
            <p class="footer-address">
              GR36A/2, Ganpati Dham Industrial Area,<br />
              Bahadurgarh – 124507 (Haryana), India
            </p>

            <div class="footer-contact-actions">
              <a href="tel:+918199000995" class="footer-btn footer-btn-light">
                <i class="fa-solid fa-phone"></i> +91-8199000995
              </a>
              <a
                href="mailto:info@malhotra-tech.com"
                class="footer-btn footer-btn-outline"
              >
                <i class="fa-solid fa-envelope"></i> Email Us
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="container footer-bottom-row">
          <span>
            © 2025 <strong>MALHOTRA TECHNOLOGIES</strong> | Designed And Managed By 
<a href="https://promopact.in/" style="font-weight: 900; color: #fff;">
  <b>Promopact Marketing India Pvt. Ltd. </b>
</a> 
 All Rights Reserved.

          </span>
        </div>
      </div>
    </footer>

    <!-- ========== SCRIPTS ========== -->
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        // Mobile nav toggle
        const hamburger = document.getElementById("hamburger");
        const navLinks = document.getElementById("navLinks");

        if (hamburger && navLinks) {
          hamburger.addEventListener("click", () => {
            navLinks.classList.toggle("nav-links--open");
          });
        }

        // Horizontal sliding hero
        const slidesWrapper = document.querySelector(".home-hero__slides");
        const slides = document.querySelectorAll(".home-hero__slide");

        if (slidesWrapper && slides.length > 1) {
          let current = 0;

          const goToSlide = (index) => {
            current = index;
            // ✅ move one full slide width each time
            slidesWrapper.style.transform = `translateX(-${current * 100}%)`;
          };

          // show first slide
          goToSlide(0);

          // auto-play
          setInterval(() => {
            const next = (current + 1) % slides.length;
            goToSlide(next);
          }, 2500);
        }
      });
    </script>

    <script>
      // ===== Products selector logic =====
      const miniButtons = document.querySelectorAll(".product-mini");
      const featureCards = document.querySelectorAll(".product-feature");

      miniButtons.forEach((btn) => {
        btn.addEventListener("click", () => {
          const target = btn.getAttribute("data-target");

          // update mini buttons
          miniButtons.forEach((b) => b.classList.remove("is-active"));
          btn.classList.add("is-active");

          // update big feature cards
          featureCards.forEach((card) => {
            if (card.getAttribute("data-product") === target) {
              card.classList.add("is-active");
            } else {
              card.classList.remove("is-active");
            }
          });
        });
      });
    </script>
  </body>
</html>
