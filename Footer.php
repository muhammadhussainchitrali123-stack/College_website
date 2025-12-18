<?php
require_once __DIR__ . '/banner_image_change/banner_functions.php';
$images = getBannerImages();

?>

<footer class="footer mt-auto py-1" style="background-color: #000; color: #fff;">
    <div style="display: flex; justify-content: center;">
       <img class="img-fluid" 
     src="<?= $images['footer_background'] ?? './Images/akes_logo_large.png' ?>" 
     alt="School Logo"
     style="width: 250px; height: 140px; margin-bottom: 10px; display: block; border-radius: 6px;">

    </div>
    <p class="text-center mb-0">
        Disclaimer | Privacy Policy | Accessibility | Website Feedback <br>
        © 2025 Government Higher Secondary School – Inspiring Excellence in Education.
    </p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
