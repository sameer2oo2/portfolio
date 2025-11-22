<?php include('header.php'); ?>

<body>
    <div class="resume-page">
        <header class="page-header">
            <div class="container text-center">
                <h1 class="main-title">My Resume Designs</h1>
                <p class="intro-text">Explore some of the best resume designs I've created for my clients. Choose a style that fits your needs!</p>
            </div>
        </header>

        <section class="designs-section py-5">
            <div class="container">
                <div class="row">
                    <!-- Design Card 1 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 design-card mb-4">
                        <div class="design-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Resume Bilding/resume_design1.jpg" alt="Design 1" class="design-img img-fluid mb-3 rounded">
                            <h3 class="design-title">Modern Resume</h3>
                            <p class="design-description">A clean, modern design perfect for creative professionals.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Resume Bilding/resume_design1.jpg')">View Details</button>
                        </div>
                    </div>

                    <!-- Design Card 2 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 design-card mb-4">
                        <div class="design-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Resume Bilding/resume_design2.jpg" alt="Design 2" class="design-img img-fluid mb-3 rounded">
                            <h3 class="design-title">Minimalist Resume</h3>
                            <p class="design-description">A sleek, minimalist approach for a professional and elegant look.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Resume Bilding/resume_design2.jpg')">View Details</button>
                        </div>
                    </div>

                    <!-- Design Card 3 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 design-card mb-4">
                        <div class="design-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Resume Bilding/resume_design3.jpg" alt="Design 3" class="design-img img-fluid mb-3 rounded">
                            <h3 class="design-title">Corporate Resume</h3>
                            <p class="design-description">A corporate-themed design that stands out in the business world.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Resume Bilding/resume_design3.jpg')">View Details</button>
                        </div>
                    </div>

                    <!-- Design Card 4 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 design-card mb-4">
                        <div class="design-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Resume Bilding/resume_design4.jpg" alt="Design 4" class="design-img img-fluid mb-3 rounded">
                            <h3 class="design-title">Professional Resume</h3>
                            <p class="design-description">A professional design tailored for corporate job seekers.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Resume Bilding/resume_design4.jpg')">View Details</button>
                        </div>
                    </div>

                    <!-- Add more designs as needed -->
                </div>
            </div>
        </section>
    </div>

    <!-- Fullscreen Modal for Image -->
    <div id="fullscreenModal" class="fullscreen-modal">
        <span class="close-btn" onclick="closeModal()">×</span>
        <img class="fullscreen-image" id="fullscreenImage" src="" alt="Fullscreen Image">
    </div>

    <script> 
        // Open Modal and set the image source
        function openModal(imageSrc) {
            var modal = document.getElementById("fullscreenModal");
            var img = document.getElementById("fullscreenImage");

            // Set the image source to the clicked image's URL
            img.src = imageSrc;

            // Display the modal
            modal.style.display = "flex"; 
        }

        // Close Modal
        function closeModal() {
            var modal = document.getElementById("fullscreenModal");
            modal.style.display = "none"; // Hide the modal
        }
    </script>

<?php include('footer.php'); ?>
</body>
