<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Crazy Developers</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="img/CD_logo.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="vendor/aos/aos.css" rel="stylesheet">
  <link href="vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="css/main.css" rel="stylesheet">
  <style>
    /* Light theme colors */
    body.light-theme {
      background-color: #ffffff;
      color: #333;
    }

    body.light-theme .header {
      background-color: #f0f0f0;
    }

    body.light-theme a {
      color: #007bff;
    }

    body.light-theme .btn {
      background-color: #007bff;
      color: #fff;
    }

    body.light-theme .footer {
      background-color: rgb(255, 255, 255);
    }

    /* Dark theme colors */
    body.dark-theme {
      background-color: #121212;
      color: rgb(255, 255, 255);
    }

    body.dark-theme .header {
      background-color: #333;
    }

    body.dark-theme a {
      color: #bb86fc;
    }

    body.dark-theme .btn {
      background-color: #bb86fc;
      color: #121212;
    }

    body.dark-theme .footer {
      background-color: #1f1f1f;
    }

    /* Specific styling for icons in dark theme */
    body.dark-theme .theme-toggle i {
      color: #fff;
    }

    body.dark-theme a, 
    body.dark-theme .header a,
    body.dark-theme .footer a {
      color: #fff;
    }

    body.dark-theme .logo img {
      filter: brightness(0) invert(1);
    }

    /* Dropdown menu items in dark theme */
    body.dark-theme .navmenu .dropdown-menu {
      background-color: #333;
    }

    body.dark-theme .navmenu .dropdown-menu a {
      color: #ffffff;
    }

    body.dark-theme .navmenu .dropdown-menu a:hover {
      color: #bb86fc;
      background-color: #444;
    }

    /* Hide the theme toggle button on mobile screens */
    @media (max-width: 992px) {
      .theme-toggle {
        display: none; /* Hide the button on small screens */
      }
    }

    /* Show the theme toggle button on larger screens (Desktop) */
    @media (min-width: 993px) {
      .theme-toggle {
        display: block; /* Show the button on larger screens */
      }
    }
  </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center light-background sticky-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="img/CD_logo.png" alt="CD_logo" style="height: 100px;">
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
          <li><a href="about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a></li>
          <li><a href="portfolio.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'portfolio.php' ? 'active' : ''; ?>">Portfolio</a></li>
          <li class="dropdown">
            <a href="services.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">
              Services 
              <span class="dropdown-arrow">&#9660;</span>
            </a>
            <!-- Dropdown menu -->
            <ul class="dropdown-menu">
              <li><a href="websites.php"><i class="fas fa-laptop-code"></i> Website</a></li>
              <li><a href="logo_designing.php"><i class="fas fa-paint-brush"></i> Designing</a></li>
              <li><a href="video_pic_edit.php"><i class="fas fa-video"></i> Editing</a></li>
              <li><a href="autocad_demo.php"><i class="fas fa-drafting-compass"></i> AutoCAD</a></li>
              <li><a href="resume_demo.php"><i class="fas fa-file-alt"></i> Resume</a></li>
              <li><a href="content_writing_demo.php"><i class="fas fa-pen"></i> Content Writing</a></li>
            </ul>
          </li>
          <li><a href="contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>

          <!-- Theme Toggle Button -->
          <li class="theme-toggle">
            <button id="theme-toggle" class="btn btn-sm">
              <i class="bi bi-moon-fill"></i> <!-- Initial Dark Mode Icon -->
            </button>
          </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <div class="header-social-links">
        <a href="https://www.facebook.com/people/Crazy-Developers/61560056626050/?mibextid=ZbWKwL" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/crazy.73.developer/?utm_source=qr&igsh=ZWVqMmplN3Y2aDlm" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://www.linkedin.com/in/samsameer18/" class="linkedin"><i class="bi bi-linkedin"></i></a>
      </div>
    </div>
  </header>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const themeToggleButton = document.getElementById('theme-toggle');
      
      // Check the user's stored theme preference from localStorage
      const savedTheme = localStorage.getItem('theme');
      if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
        themeToggleButton.innerHTML = '<i class="bi bi-sun-fill"></i>'; // Change icon to sun for dark theme
      } else {
        document.body.classList.remove('dark-theme');
        themeToggleButton.innerHTML = '<i class="bi bi-moon-fill"></i>'; // Change icon to moon for light theme
      }

      // Add event listener to toggle theme on button click
      themeToggleButton.addEventListener('click', function () {
        document.body.classList.toggle('dark-theme'); // Toggle dark theme class on the body
        
        // Change the button icon based on the active theme
        if (document.body.classList.contains('dark-theme')) {
          themeToggleButton.innerHTML = '<i class="bi bi-sun-fill"></i>'; // Sun icon for dark theme
          localStorage.setItem('theme', 'dark'); // Store dark theme preference in localStorage
        } else {
          themeToggleButton.innerHTML = '<i class="bi bi-moon-fill"></i>'; // Moon icon for light theme
          localStorage.setItem('theme', 'light'); // Store light theme preference in localStorage
        }
      });
    });
  </script>
</body>

</html>
