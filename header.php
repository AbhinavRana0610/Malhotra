<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Malhotra Technologies</title>

    <!-- 🔹 Font Awesome for icons -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
      integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />

    <!-- Your CSS -->
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <!-- ========== HEADER ========== -->
    <header class="site-header">


      <!-- Main navbar -->
      <div class="navbar">
        <div class="logo">
          <img src="img/Logo3.jpg" alt="Malhotra Technologies logo" />
          <span>Malhotra Technologies</span>
        </div>

        <!-- Hamburger (mobile) -->
        <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
          <span></span>
          <span></span>
          <span></span>
        </button>

        <!-- Nav links -->
        <nav class="nav-links" id="navLinks">
          <a href="index.php">Home</a>
          <a href="about.php">About Us</a>

          <div class="dropdown">
            <button class="dropbtn">
              Products <i class="fa-solid fa-caret-down"></i>
            </button>
            <div class="dropdown-content">
              <a href="Heating_Machine.php">Induction Heating Machine</a>
              <a href="Forging_Machine.php">Induction Forging Machine</a>
              <a href="Brazing_Machine.php">Induction Brazing Machine</a>
              <a href="Hardening_Machine.php">Induction Hardening Machine</a>
              <a href="EndBar_Heating_Machine.php">End Bar Heating Machine</a>
            </div>
          </div>

          <a href="gallery.php">Gallery</a>
          <a href="video.php">Videos</a>
          <a href="contact.php">Contact Us</a>
        </nav>
      </div>
    </header>