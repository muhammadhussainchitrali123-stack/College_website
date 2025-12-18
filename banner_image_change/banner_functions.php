<?php
require_once 'config.php';
require_once 'db.php';

// Function to get a single banner by key
function getBanner($key)
{
    global $mysqli;

    $stmt = $mysqli->prepare("SELECT image_path FROM banners WHERE banner_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $filename = $row['image_path'];

        // Check if file exists on server
        if (!empty($filename) && file_exists(UPLOADS_DIR . $filename)) {
            return UPLOADS_URL . $filename; // Return public URL
        }
    }

    // Fallback default image
    return UPLOADS_URL . "default.jpg";
}

// Function to get slider images (array for carousel)
function getSliderImages()
{
    $keys = ["slider_1", "slider_2", "slider_3"];
    $images = [];

    foreach ($keys as $k) {
        $images[] = getBanner($k);
    }

    return $images;
}

// Function to get all banner images for sections
function getBannerImages()
{
    $keys = ['slider_1','slider_2','slider_3','section_1','section_2','section_3','section_4','about_img_1','about_img_2','about_img_3','admission_banner','footer_background'];
    $images = [];
    foreach ($keys as $key) {
        $images[$key] = getBanner($key);
    }
    return $images;
}
