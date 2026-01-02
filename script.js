document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menu-toggle');
    const mainNav = document.getElementById('main-nav');
    const navLinks = mainNav.querySelectorAll('a');
    const currentYearSpan = document.getElementById('current-year');

    // 1. Mobile Menu Toggle Functionality
    menuToggle.addEventListener('click', function () {
        mainNav.classList.toggle('active');
        // Optional: Change icon (e.g., from ☰ to X)
        // menuToggle.textContent = mainNav.classList.contains('active') ? '✖' : '☰'; 
    });

    // 2. Close mobile menu when a link is clicked (for single-page sites)
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (mainNav.classList.contains('active')) {
                mainNav.classList.remove('active');
            }
        });
    });

    // 3. Set current year in the footer
    if (currentYearSpan) {
        currentYearSpan.textContent = new Date().getFullYear();
    }
});


    (function(){
      const track = document.getElementById('track');
      const slides = Array.from(track.querySelectorAll('.slide'));
      const total = slides.length;
      let index = 0;

      const INTERVAL = 3000; // ms per slide

      function show(index){
        track.style.transform = `translateX(-${index * 100}%)`;
      }

      setInterval(()=>{
        index = (index + 1) % total;
        show(index);
      }, INTERVAL);

      show(index);
    })();

    
  