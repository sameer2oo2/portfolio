<!-- footer.php -->

<style>
  /* For dark theme */
body.dark-theme .footer {
  background-color: #1f1f1f; /* Dark background */
  color: #ffffff; /* Light text for dark theme */
}

body.dark-theme .footer a {
  color:rgb(255, 255, 255); /* Light link color in dark theme */
}

body.dark-theme .footer .credits, 
body.dark-theme .footer .sitename {
  color: #ffffff; /* White text for footer credits and sitename */
}

body.dark-theme .theme-toggle-footer button {
  color: white; /* White button text in dark theme */
}
</style>

<footer id="footer" class="footer light-background">
  <div class="container">
    <div class="copyright text-center">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Crazy Developers</strong> <span>All Rights Reserved</span></p>
    </div>
    <div class="social-links d-flex justify-content-center">
      <a href="https://www.facebook.com/people/Crazy-Developers/61560056626050/?mibextid=ZbWKwL"><i class="bi bi-facebook"></i></a>
      <a href="https://www.instagram.com/crazy.73.developer/?utm_source=qr&igsh=ZWVqMmplN3Y2aDlm"><i class="bi bi-instagram"></i></a>
      <a href="https://www.linkedin.com/in/samsameer18/"><i class="bi bi-linkedin"></i></a>
    </div>
    <div class="credits text-center">
      Designed by Sameer Shahid
    </div>
  </div>
</footer>



<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/php-email-form/validate.js"></script>
<script src="vendor/aos/aos.js"></script>
<script src="vendor/waypoints/noframework.waypoints.js"></script>
<script src="vendor/purecounter/purecounter_vanilla.js"></script>
<script src="vendor/swiper/swiper-bundle.min.js"></script>
<script src="vendor/glightbox/js/glightbox.min.js"></script>
<script src="vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="vendor/isotope-layout/isotope.pkgd.min.js"></script>

<!-- Main JS File -->
<script src="js/main.js"></script>

<script>
  // Footer Theme Toggle JavaScript
  document.addEventListener('DOMContentLoaded', function () {
    const themeToggleFooterButton = document.getElementById('theme-toggle-footer');
    
    // Check the user's stored theme preference from localStorage
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
      document.body.classList.add('dark-theme');
      themeToggleFooterButton.innerHTML = '<i class="bi bi-sun-fill"></i>'; // Change icon to sun for dark theme
    } else {
      document.body.classList.remove('dark-theme');
      themeToggleFooterButton.innerHTML = '<i class="bi bi-moon-fill"></i>'; // Change icon to moon for light theme
    }

    // Add event listener to toggle theme on button click
    themeToggleFooterButton.addEventListener('click', function () {
      document.body.classList.toggle('dark-theme'); // Toggle dark theme class on the body
      
      // Change the button icon based on the active theme
      if (document.body.classList.contains('dark-theme')) {
        themeToggleFooterButton.innerHTML = '<i class="bi bi-sun-fill"></i>'; // Sun icon for dark theme
        localStorage.setItem('theme', 'dark'); // Store dark theme preference in localStorage
      } else {
        themeToggleFooterButton.innerHTML = '<i class="bi bi-moon-fill"></i>'; // Moon icon for light theme
        localStorage.setItem('theme', 'light'); // Store light theme preference in localStorage
      }
    });
  });
</script>

</body>
</html>
