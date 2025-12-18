<?php
require_once __DIR__ . '/banner_image_change/banner_functions.php';
$images = getBannerImages(); // Make sure this function returns all required keys: school, faculty, sport
?>

<!doctype html>
<html lang="en">

<?php include("header.php"); ?>
<?php include("Login_signup.php"); ?>
<?php include("body_backgroundc.php"); ?>
<?php include("Nav.php"); ?>

<div class="container my-5">
    <div class="row featurette align-items-center bg-rgba(13, 150, 36, 1); p-4 rounded-4 shadow-lg">

        <!-- Text Section -->
        <div class="col-md-6 text-white ">
            <h2 class="featurette-heading fw-bold lh-1 mb-4 text-warning">
                Government Higher Secondary School, Upper Chitral
                <span class="text-light d-block fs-5">Inspiring Minds, Building Futures</span>
            </h2>
            <p class="lead">
                Nestled in the breathtaking valley of Yarkhun Lasht, Shoust,
                Government Higher Secondary School stands as a beacon of learning and hope.
                Affiliated with the prestigious University Peshawar,
                our institution is dedicated to nurturing young minds with knowledge, ethics, and purpose.
                We believe that true education empowers students to lead with wisdom and compassion.
                Every classroom here is a space of curiosity, creativity, and courage.
                Together, we strive to build confident, responsible, and visionary individuals
                who will contribute positively to their communities and the world.
            </p>
        </div>

        <!-- Image Section -->
        <div class="col-md-6 text-center">
            <img class="img-fluid rounded-4 shadow border border-light"
                 src="<?= $images['about_img_1'] ?? './Images/school.jpg' ?>" 
                 width="550" height="500" 
                 alt="School Building">
        </div>

    </div>
</div>

<div class="container my-3">
    <div class="row featurette align-items-center bg-rgba(13, 150, 36, 1); text-white p-4 rounded-4 shadow-lg">

        <!-- Text Section -->
        <div class="col-md-7 order-md-2">
            <h2 class="featurette-heading fw-bold lh-1 mb-4">
                🌟 Inspiring Minds, Shaping Futures
                <span class="text-warning">— Our Dedicated Faculty</span>
            </h2>
            <p class="lead fs-5">
                At our school, we believe that great teachers build great futures.
                Our faculty consists of passionate, qualified, and caring educators
                who are committed to nurturing each student's potential.
                They inspire curiosity, encourage creativity, and guide learners
                toward excellence in academics and beyond.
                With dedication and compassion, they help every child
                discover their purpose and shine brightly in life.
            </p>
        </div>

        <!-- Image Section -->
        <div class="col-md-5 order-md-1 text-center">
            <img class="img-fluid rounded-4 border border-light shadow"
                 src="<?= $images['about_img_2'] ?? './Images/school3.jpg' ?>" 
                 width="450" height="450" 
                 alt="School Faculty">
        </div>

    </div>
</div>

<div class="container my-5">
    <div class="row featurette align-items-center bg-rgba(13, 150, 36, 1); p-4 rounded-4 shadow-lg">

        <!-- Text Section -->
        <div class="col-md-6 text-white">
            <h2 class="featurette-heading fw-bold lh-1 mb-4 text-warning">
                🏅 Sports & Physical Activities
                <span class="text-light d-block fs-5">Inter-School Competition</span>
            </h2>
            <p class="lead">
                At our school, we believe that true education goes beyond the classroom—it builds strength,
                discipline, and character. Sports play a vital role in shaping confident and resilient students.
                We offer diverse facilities that inspire every child to participate, compete, and grow. Through
                teamwork and fair play, our students learn respect, perseverance, and leadership. Each game
                teaches them courage, integrity, and the spirit to rise after every fall. Here, every child is a
                winner—on the field and in the game of life.
            </p>
        </div>

        <!-- Image Section -->
        <div class="col-md-6 text-center">
            <img class="img-fluid rounded-4 shadow border border-light"
                 src="<?= $images['about_img_3'] ?? './Images/sport image.webp' ?>" 
                 width="550" height="500" 
                 alt="Sports Activities">
        </div>

    </div>
</div>

<?php include("Footer.php"); ?>

</body>
</html>
