<?php
// Include the header.php file
include('header.php');
?>

<body>
    <div class="content-writing-page">
        <header class="page-header">
            <div class="container text-center">
                <h1 class="main-title">Content Writing Portfolio</h1>
                <p class="intro-text">Explore a selection of content writing samples that demonstrate my expertise in various writing styles, including blog posts, articles, and marketing content.</p>
            </div>
        </header>

        <section class="writing-samples-section py-5">
            <div class="container">
                <div class="row">
                    <!-- Writing Sample 1 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 writing-sample-card mb-4">
                        <div class="writing-sample-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Content Writing/Demo1.png" alt="Writing Sample 1" class="writing-sample-img img-fluid mb-3 rounded">
                            <h3 class="writing-sample-title">Blog Post on Digital Marketing</h3>
                            <p class="writing-sample-description">A comprehensive guide on digital marketing strategies for businesses in 2023. The post covers SEO, social media, and email marketing.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Content Writing/Demo1.png')">Read More</button>
                        </div>
                    </div>

                    <!-- Writing Sample 2 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 writing-sample-card mb-4">
                        <div class="writing-sample-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Content Writing/Demo2.jpg" alt="Writing Sample 2" class="writing-sample-img img-fluid mb-3 rounded">
                            <h3 class="writing-sample-title">Article on Health & Wellness</h3>
                            <p class="writing-sample-description">An insightful article exploring the benefits of a balanced diet and regular exercise for mental health and physical well-being.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Content Writing/Demo2.jpg')">Read More</button>
                        </div>
                    </div>

                    <!-- Writing Sample 3 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 writing-sample-card mb-4">
                        <div class="writing-sample-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Content Writing/Demo3.png" alt="Writing Sample 3" class="writing-sample-img img-fluid mb-3 rounded">
                            <h3 class="writing-sample-title">How to Write Compelling Copy</h3>
                            <p class="writing-sample-description">A tutorial on crafting persuasive copy for websites, advertisements, and landing pages that drive conversions and engagement.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Content Writing/Demo3.png')">Read More</button>
                        </div>
                    </div>

                    <!-- Writing Sample 4 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 writing-sample-card mb-4">
                        <div class="writing-sample-card-content p-4 border rounded shadow">
                            <img src="img/portfolio/Content Writing/Demo4.png" alt="Writing Sample 4" class="writing-sample-img img-fluid mb-3 rounded">
                            <h3 class="writing-sample-title">Marketing Email for Product Launch</h3>
                            <p class="writing-sample-description">A creative email marketing copy designed to promote the launch of a new product, emphasizing its unique features and benefits.</p>
                            <button class="view-details-btn btn btn-primary" onclick="openModal('img/portfolio/Content Writing/Demo4.png')">Read More</button>
                        </div>
                    </div>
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

<?php
// Include the footer.php file
include('footer.php');
?>
