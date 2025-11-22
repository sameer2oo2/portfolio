<?php
  // Include the header
  include('header.php');
?>

<style>
  /* Default Navbar Styles for Light Mode */
  .navbar {
    background-color: #ffffff; /* Light background for navbar */
    color: #333; /* Dark text color */
  }

  .navbar .navbar-nav .nav-link {
    color: #333; /* Dark links in navbar */
  }

  .navbar-toggler-icon {
    background-color: #333; /* Dark icon color */
  }

  /* Dark Mode Navbar Styles */
  @media (prefers-color-scheme: dark) {
    .navbar {
      background-color: #121212; /* Dark background for navbar in dark mode */
      color: white; /* White text color in dark mode */
    }

    .navbar .navbar-nav .nav-link {
      color: white; /* White text color for links in dark mode */
    }

    .navbar-toggler-icon {
      background-color: white; /* White toggle icon in dark mode */
    }

    /* Optional: Change the hover color of the links */
    .navbar .navbar-nav .nav-link:hover {
      color: #34b7a7; /* Change hover color for links */
    }

    /* Optional: Navbar items active state */
    .navbar .navbar-nav .nav-link.active {
      color: #34b7a7; /* Active link color */
    }
  }

  /* Hero Text Animation */
  #hero-title span {
    display: inline-block;
    opacity: 0; /* Initially hidden */
    transform: translateY(20px); /* Start with a small upward offset */
    animation: fadeInUp 1.5s ease forwards;
  }

  /* Animation for each span */
  #hero-title span:nth-child(1) {
    animation-delay: 0.3s;
  }
  #hero-title span:nth-child(2) {
    animation-delay: 0.3s;
  }
  #hero-title span:nth-child(3) {
    animation-delay: 0.4s;
  }
  #hero-title span:nth-child(4) {
    animation-delay: 0.5s;
  }
  #hero-title span:nth-child(5) {
    animation-delay: 0.6s;
  }
  #hero-title span:nth-child(6) {
    animation-delay: 0.7s;
  }
  #hero-title span:nth-child(7) {
    animation-delay: 0.8s;
  }
  #hero-title span:nth-child(8) {
    animation-delay: 0.9s;
  }
  #hero-title span:nth-child(9) {
    animation-delay: 0.8s;
  }
  #hero-title span:nth-child(10) {
    animation-delay: 0.9s;
  }
  #hero-title span:nth-child(11) {
    animation-delay: 1s;
  }
  #hero-title span:nth-child(12) {
    animation-delay: 1.1s;
  }
  #hero-title span:nth-child(13) {
    animation-delay: 1.2s;
  }
  #hero-title span:nth-child(14) {
    animation-delay: 1.3s;
  }
  #hero-title span:nth-child(15) {
    animation-delay: 1.4s;
  }
  #hero-title span:nth-child(16) {
    animation-delay: 1.5s;
  }

  /* Define the fadeInUp animation */
  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive Styles */
  /* Hero Section Adjustments */
  #hero {
    padding-top: 60px;
    background-position: center;
    background-size: cover;
  }

  @media (max-width: 767px) {
    #hero {
      height: auto; /* Allow the hero section to adjust its height on small screens */
      padding: 20px;
      text-align: center;
    }

    #hero-title {
      font-size: 2.5rem; /* Smaller font size on mobile */
    }

    #hero p {
      font-size: 16px; /* Smaller paragraph font */
    }

    .cta-buttons a {
      font-size: 14px;
      padding: 12px 24px;
      margin: 10px 0;
    }
  }

  /* About Section Adjustments */
  @media (max-width: 767px) {
    #about .section-title h2 {
      font-size: 2rem;
    }

    #about p {
      font-size: 14px;
    }

    .cta-buttons a {
      font-size: 14px;
      padding: 12px 24px;
      margin: 10px 0;
    }
  }

  /* Services Section Adjustments */
  @media (max-width: 767px) {
    .service-item {
      padding: 20px;
      margin-bottom: 20px;
      text-align: center;
    }

    .service-item .icon {
      font-size: 40px;
    }

    .service-item h3 {
      font-size: 1.2rem;
    }

    .service-item p {
      font-size: 14px;
    }
  }

  /* Button styles */
  .cta-buttons a {
    border-radius: 30px;
  }
</style>

<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section" style="position: relative; height: 100vh; background: url('img/banner2.jpg') no-repeat center center; background-size: cover; display: flex; justify-content: center; align-items: center; text-align: center; color: white; padding-top: 60px;" data-aos="fade-up">
    <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);"></div> <!-- Overlay to darken the background image -->

    <div class="container" data-aos="fade-up">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <!-- Main Branding Text -->
          <h1 class="display-4 fw-bold" id="hero-title" style="z-index: 2; color: white;">
            <span>C</span><span>R</span><span>A</span><span>Z</span><span>Y</span>
            <span> </span><span>D</span><span>E</span><span>V</span><span>E</span><span>L</span><span>O</span><span>P</span><span>E</span><span>R</span><span>S</span>
          </h1>
          <p class="lead" style="font-weight: 500; z-index: 2; color: white; font-size: 18px;">Innovating the future with cutting-edge software solutions. Bringing your ideas to life through technology.</p>

          <!-- Call to Action Buttons -->
          <div class="cta-buttons mt-4">
            <a href="contact.php" class="btn btn-primary py-3 px-5" data-aos="fade-up" style="background-color: #34b7a7; border: solid white; border-radius: 30px;">Get in Touch</a>
          
          </div>
        </div>
      </div>
    </div>
  </section><!-- /Hero Section -->

  <!-- About Us Section -->
  <section id="about" class="about section py-5" style="background-color: #f8f9fa;" data-aos="fade-up">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <div class="section-title" data-aos="fade-up">
            <h2>About Us</h2>
          </div><!-- End Section Title -->
          <p>We are a passionate software development company focused on delivering innovative and affordable solutions. Our team of developers is dedicated to helping businesses succeed with cutting-edge technologies.</p>
          <a href="about.php" class="btn btn-primary" style="background-color: #34b7a7; border: solid white; border-radius: 30px; transition: all 0.3s ease;" data-aos="fade-up" data-aos-delay="100">Learn More</a>
        </div>
      </div>
    </div>
  </section><!-- /About Us Section -->

  <!-- Services Section -->
  <section id="services" class="services section py-5" style="background-color: #e9ecef;" data-aos="fade-up">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h2>Services</h2>
      </div><!-- End Section Title -->
      <div class="row gy-4">
        <!-- Web Design -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="service-item item-cyan position-relative" style="border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); padding: 30px; background-color: #ffffff;">
            <div class="icon mb-3" style="font-size: 40px; color: #17a2b8;">
              <i class="bi bi-house-door"></i>
            </div>
            <a href="websites.php" class="stretched-link">
              <h3>Websites</h3>
            </a>
            <p>We design professional websites tailored to your business needs, delivering seamless user experiences.</p>
          </div>
        </div><!-- End Service Item -->

        <!-- Logo Design -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="service-item item-orange position-relative" style="border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); padding: 30px; background-color: #ffffff;">
            <div class="icon mb-3" style="font-size: 40px; color: #fd7e14;">
              <i class="bi bi-brush"></i>
            </div>
            <a href="logo_designing.php" class="stretched-link">
              <h3>Logo & Branding</h3>
            </a>
            <p>We specialize in custom logos and branding to elevate your business identity and create lasting impressions.</p>
          </div>
        </div><!-- End Service Item -->

        <!-- Video Editing -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="service-item item-teal position-relative" style="border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); padding: 30px; background-color: #ffffff;">
            <div class="icon mb-3" style="font-size: 40px; color: #20c997;">
              <i class="bi bi-camera"></i>
            </div>
            <a href="video_pic_edit.php" class="stretched-link">
              <h3>Editing Services</h3>
            </a>
            <p>Offering professional video and photo editing services to enhance your content and bring your ideas to life.</p>
          </div>
        </div><!-- End Service Item -->

        <!-- AutoCAD -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
          <div class="service-item item-red position-relative" style="border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); padding: 30px; background-color: #ffffff;">
            <div class="icon mb-3" style="font-size: 40px; color: #dc3545;">
              <i class="bi bi-file-earmark"></i>
            </div>
            <a href="autocad_demo.php" class="stretched-link">
              <h3>AutoCAD Services</h3>
            </a>
            <p>Expert AutoCAD services delivering precise 2D and 3D designs for architectural and engineering projects.</p>
          </div>
        </div><!-- End Service Item -->

        <!-- Resume Building -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
          <div class="service-item item-indigo position-relative" style="border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); padding: 30px; background-color: #ffffff;">
            <div class="icon mb-3" style="font-size: 40px; color: #6610f2;">
              <i class="bi bi-person-badge"></i>
            </div>
            <a href="resume_demo.php" class="stretched-link">
              <h3>Resume Building</h3>
            </a>
            <p>Professional resume writing services to help you stand out with a personalized resume highlighting your skills.</p>
          </div>
        </div><!-- End Service Item -->

        <!-- Content Writing -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
          <div class="service-item item-pink position-relative" style="border-radius: 10px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); padding: 30px; background-color: #ffffff;">
            <div class="icon mb-3" style="font-size: 40px; color: #e83e8c;">
              <i class="bi bi-pencil-square"></i>
            </div>
            <a href="content_writing_demo.php" class="stretched-link">
              <h3>Content Writing</h3>
            </a>
            <p>High-quality content writing services including blogs, articles, and web copy that engage and inform your audience.</p>
          </div>
        </div><!-- End Service Item -->

      </div>
    </div>
  </section><!-- /Services Section -->

  <!-- Portfolio Section -->
  <section id="portfolio" class="portfolio section py-5" style="background-color: #f8f9fa;" data-aos="fade-up">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <div class="section-title">
            <h2>Our Recent Projects</h2>
          </div><!-- End Section Title -->
          <p>Check out some of the amazing projects we've worked on</p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="portfolio-item" data-aos="fade-up">
            <img src="img/portfolio/Designing/Product (3).png" alt="Project 1" class="img-fluid rounded">
            <div class="portfolio-info">
              <h4>Project 1</h4>
              <p>Website Development</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="portfolio-item" data-aos="fade-up">
            <img src="img/portfolio/Designing/Product (9).png" alt="Project 2" class="img-fluid rounded">
            <div class="portfolio-info">
              <h4>Project 2</h4>
              <p>Mobile App Development</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
          <div class="portfolio-item" data-aos="fade-up">
            <img src="img/portfolio/Designing/Product (4).png" alt="Project 3" class="img-fluid rounded">
            <div class="portfolio-info">
              <h4>Project 3</h4>
              <p>Custom Software Solution</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section><!-- /Portfolio Section -->



  <!-- Contact Section -->
  <section id="contact" class="contact section py-5" data-aos="fade-up" style="background-color: #e9ecef;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
        <div class="section-title">
        <h2>Get In Touch</h2>          </div><!-- End Section Title -->

          <p>Have a project in mind? We would love to discuss it with you. Get in touch with us today!</p>
          <a href="contact.php" class="btn btn-primary" style="background-color: #34b7a7; border: solid white; border-radius: 30px; transition: all 0.3s ease;" data-aos="fade-up" data-aos-delay="100">Contact Us</a>
        </div>
      </div>
    </div>
  </section><!-- /Contact Section -->


  <!-- Testimonials Section -->
<section id="testimonials" class="testimonials section" style="background-color: #f8f9fa;">
<div class="container" data-aos="fade-up" data-aos-delay="100" >
  <!-- Section Title -->
<div class="container section-title" data-aos="fade-up" >
  <h2>Testimonials</h2>
</div><!-- End Section Title -->

  <div class="swiper init-swiper">
    <script type="application/json" class="swiper-config">
      {
        "loop": true,
        "speed": 600,
        "autoplay": {
          "delay": 5000
        },
        "slidesPerView": "auto",
        "pagination": {
          "el": ".swiper-pagination",
          "type": "bullets",
          "clickable": true
        }
      }
    </script>
    <div class="swiper-wrapper">

      <div class="swiper-slide">
        <div class="testimonial-item">
          <img src="/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
          <h3>Saul Goodman</h3>
          <h4>Ceo &amp; Founder</h4>
          <div class="stars">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
          </div>
          <p>
            <i class="bi bi-quote quote-icon-left"></i>
            <span>The pure arrow of the pursuit of dignity leads to continuous succession. Accusation rises, its essence enters, for it continues through the task. Thus, creating greater perpetuity.</span>
            <i class="bi bi-quote quote-icon-right"></i>
          </p>
        </div>
      </div><!-- End testimonial item -->

      <div class="swiper-slide">
        <div class="testimonial-item">
          <img src="/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
          <h3>Sara Wilsson</h3>
          <h4>Designer</h4>
          <div class="stars">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
          </div>
          <p>
            <i class="bi bi-quote quote-icon-left"></i>
            <span>Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.</span>
            <i class="bi bi-quote quote-icon-right"></i>
          </p>
        </div>
      </div><!-- End testimonial item -->

      <div class="swiper-slide">
        <div class="testimonial-item">
          <img src="/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
          <h3>Jena Karlis</h3>
          <h4>Store Owner</h4>
          <div class="stars">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
          </div>
          <p>
            <i class="bi bi-quote quote-icon-left"></i>
            <span>Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.</span>
            <i class="bi bi-quote quote-icon-right"></i>
          </p>
        </div>
      </div><!-- End testimonial item -->

      <div class="swiper-slide">
        <div class="testimonial-item">
          <img src="img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
          <h3>Matt Brandon</h3>
          <h4>Freelancer</h4>
          <div class="stars">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
          </div>
          <p>
            <i class="bi bi-quote quote-icon-left"></i>
            <span>Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.</span>
            <i class="bi bi-quote quote-icon-right"></i>
          </p>
        </div>
      </div><!-- End testimonial item -->

      <div class="swiper-slide">
        <div class="testimonial-item">
          <img src="img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
          <h3>John Larson</h3>
          <h4>Entrepreneur</h4>
          <div class="stars">
            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
          </div>
          <p>
            <i class="bi bi-quote quote-icon-left"></i>
            <span>Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.</span>
            <i class="bi bi-quote quote-icon-right"></i>
          </p>
        </div>
      </div><!-- End testimonial item -->

    </div>
    <div class="swiper-pagination"></div>
  </div>

</div>

</section><!-- /Testimonials Section -->



</main>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const titleSpans = document.querySelectorAll('#hero-title span');
    
    // Trigger animation on load
    titleSpans.forEach(span => {
      span.style.animationPlayState = 'running';
    });
  });
</script>

<?php
  // Include the footer
  include('footer.php');
?>
