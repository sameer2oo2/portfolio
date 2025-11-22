<?php
// Include the header.php file
include('header.php');
?>

<!-- video_pic_edit.php content -->
<section class="video-pic-edit-section">
    <h1>Video and Picture Editing</h1>
    <p>Explore our creative video and picture editing services, offering high-quality edits to enhance your media.</p>

    <div class="editing-services">
        <!-- Flexbox layout for responsiveness -->
        <div class="service-container">
            <!-- Video Editing Service -->
            <div class="service-item">
                <h2>Video Editing</h2>
                <p>We provide professional video editing services for all your media projects, from promotional videos to personal vlogs.</p>
                <video width="100%" controls>
                    <source src="img\portfolio\Editing\Blue Orange and White Illustrative Marketing Video (1) (1).mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <!-- Picture Editing Service -->
            <div class="service-item">
                <h2>Picture Editing</h2>
                <p>Our picture editing services offer everything from basic retouching to advanced photo manipulation for your needs.</p>
                <img src="img\portfolio\Editing\pic_editing1.png" alt="Sample Image">
            </div>
        </div>
    </div>
</section>

<?php
// Include the footer.php file
include('footer.php');
?>
