<?php
require_once __DIR__ . '/banner_image_change/banner_functions.php';
$sliders = getSliderImages(); // Fetch all slider images dynamicall
require_once __DIR__ . '/banner_image_change/banner_functions.php';

// Fetch all images
$images = getBannerImages();

?>

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">

    <!-- Carousel indicators -->
    <div class="carousel-indicators">
        <?php foreach ($sliders as $index => $img): ?>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?= $index ?>"
                class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                aria-label="Slide <?= $index + 1 ?>"></button>
        <?php endforeach; ?>
    </div>

    <!-- Carousel slides -->
    <div class="carousel-inner">
        <?php foreach ($sliders as $index => $img): ?>
            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= $img ?>" class="d-block w-100" style="height:430px; object-fit:cover;" alt="Banner Image">
                <div class="carousel-caption d-none d-md-block">
                    <?php if ($index === 0): ?>
                        <h5 style="background:#fff;color:#000;border-radius:5px;display:inline-block;">
                            Welcome to Government Higher Secondary School
                        </h5>
                        <p style="background:whitesmoke;border-radius:7px;display:inline-block;color:rgb(255,145,0);">
                            Empowering minds, shaping the future with excellence and care.
                        </p><br>
                        <button class="btn btn-primary">Dream Big</button>
                        <button class="btn btn-danger">Start Your Journey</button>
                        <button class="btn btn-success">Succeed</button>
                    <?php elseif ($index === 1): ?>
                        <h5>Inspiring Learning Every Day</h5>
                        <p>Where knowledge meets creativity and dreams take flight.</p>
                        <button class="btn btn-primary">Our Vision</button>
                        <button class="btn btn-danger">Achievements</button>
                        <button class="btn btn-success">Join Us</button>
                    <?php else: ?>
                        <h5>Excellence Beyond Classrooms</h5>
                        <p>Building leaders through discipline, innovation, and compassion.</p>
                        <button class="btn btn-primary">Discover</button>
                        <button class="btn btn-danger">Progress</button>
                        <button class="btn btn-success">Lead</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Carousel controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>



<div class="container my-3">
    <div class="row mb-4">
        <!-- Inspiration -->
        <div class="col-md-6 mb-3">
            <div class="row g-0 border rounded flex-md-row shadow-sm h-100" style="background-color: #218329ff; color: white;">
                <div class="col p-3 d-flex flex-column justify-content-between position-static">
                    <strong class="d-inline-block mb-2" style="color: white;">Inspiration</strong>
                    <h3 class="mb-0 text-warning">Shaping the Leaders of Tomorrow</h3>
                    <p class="card-text mb-auto">At Government Higher Secondary School, we believe education is not
                        just about learning — it’s about becoming confident, compassionate, and creative leaders.
                        We empower minds for the future.</p>
                    <a href="#" class="icon-link gap-1 icon-link-hover stretched-link text-white">Continue reading</a>
                </div>
                <div class="col-auto d-flex align-items-center p-1">
                    <img src="<?= $images['section_1'] ?>" 
                         alt="Inspiration Image" 
                         class="img-fluid rounded-end" 
                         style="height: 360px; width: 220px; object-fit: cover; border-radius: 10px;">
                </div>
            </div>
        </div>

        <!-- Achievement -->
        <div class="col-md-6 mb-3">
            <div class="row g-0 border rounded flex-md-row shadow-sm h-100" style="background-color: #1d8231ff; color: white;">
                <div class="col p-4 d-flex flex-column justify-content-between position-static">
                    <strong class="d-inline-block mb-2 text-white">Achievement</strong>
                    <h3 class="mb-0 text-warning">Empowering Every Dream</h3>
                    <p class="mb-auto">Our students don’t just chase success — they create it.
                        With hard work, vision, and dedication, they inspire others to dream big and achieve more.
                    </p>
                    <a href="#" class="icon-link gap-1 icon-link-hover stretched-link text-white">Continue reading</a>
                </div>
                <div class="col-auto d-flex align-items-center p-1">
                    <img src="<?= $images['section_2'] ?>" 
                         alt="Achievement Image" 
                         class="img-fluid rounded-end" 
                         style="height: 360px; width: 210px; object-fit: cover;border-radius: 10px;">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Science Lab -->
<div class="row featurette align-items-center text-white p-2 rounded-4 shadow-lg mx-1" style="background-color: #1e852fff;">
    <div class="col-md-7">
        <h2 class="featurette-heading fw-normal lh-1 text-warning">Exploring the Wonders of Science. <span style="color: lightgrey;">Innovate, Experiment, and Excel.</span></h2>
        <p class="lead text-white">Our well-equipped laboratories provide students with the opportunity to
            explore, experiment, and discover the wonders of science. Every experiment nurtures curiosity and builds
            confidence to think beyond textbooks. Here, young minds learn how to innovate and create the future.
        </p>
    </div>
    <div class="col-md-5">
        <img class="img-fluid rounded shadow-lg" role="img"
             src="<?= $images['section_3'] ?>" 
             alt="School Laboratory" 
             style="height: 380px; width: 100%; object-fit: cover;">
    </div>
</div>

<!-- Computer Lab -->
<div class="row featurette align-items-center text-white p-2 rounded-4 shadow-lg mt-3 mx-1" style="background-color: #197822ff;">
    <div class="col-md-7 order-md-2">
        <h2 class="featurette-heading fw-normal lh-1 text-warning">Empowering Digital Innovators of Tomorrow. <span style="color: lightgrey;">It’ll blow your mind.</span></h2>
        <p class="lead">In our Computer Lab, students explore the limitless world of technology and innovation.
            Every click sparks creativity, every code builds confidence, and every project shapes the future. We
            prepare young minds not just to use technology, but to lead it with vision and purpose.
        </p>
    </div>
    <div class="col-md-5 order-md-1">
        <img class="img-fluid rounded shadow-lg" role="img" 
             src="<?= $images['section_4'] ?>" 
             alt="School Computer Lab" 
             style="height: 400px; width: 100%; object-fit: cover;">
    </div>
</div>
