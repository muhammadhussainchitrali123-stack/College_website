
<?php

// admin_banners.php (FINAL VERSION)


require_once 'db.php'; 
require_once '../config.php';

session_start();


// Allowed file types + max size
$allowedExt = ['jpg','jpeg','png','gif','webp'];
$maxSize = 5 * 1024 * 1024; // 5MB

// Upload folder
// $uploadDir = __DIR__ . '/banner_image_change/uploads/';
// $uploadDirBrowser = 'banner_image_change/uploads/';

// Create folder if missing
// if (!is_dir($uploadDir)) {
//     mkdir($uploadDir, 0777, true);
// }

$message = '';

if (!is_dir(UPLOADS_DIR)) {
    mkdir(UPLOADS_DIR, 0777, true);
}
// Handle Upload

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['banner_image']) && isset($_POST['banner_key'])) {

    $key = $_POST['banner_key'];
    $file = $_FILES['banner_image'];

    // Error check
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "Upload error code: " . $file['error'];
    }
    elseif ($file['size'] > $maxSize) {
        $message = "File too large. Max allowed size = 5MB.";
    }
    else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if(!in_array($ext, $allowedExt)) {
            $message = "Invalid file type. Allowed: JPG, JPEG, PNG, GIF, WEBP.";
        } 
        else {
            // Final file name
            $newName = $key . '_' . time() . '.' . $ext;
            $destPathServer = UPLOADS_DIR. $newName;       // Server path
            $destPathDB = $newName;                        // Only filename saved

            // Move upload file
            if (move_uploaded_file($file['tmp_name'], $destPathServer)) {

                // Check if key exists
                $stmt = $mysqli->prepare("SELECT image_path FROM banners WHERE banner_key = ?");
                $stmt->bind_param('s', $key);
                $stmt->execute();
                $res = $stmt->get_result();

                if ($row = $res->fetch_assoc()) {
                    // Delete old file
                    if (!empty($row['image_path'])) {
                        $oldFile = UPLOADS_DIR . $row['image_path'];
                        if (file_exists($oldFile)) {
                            @unlink($oldFile);
                        }
                    }

                    // Update existing record
                    $upd = $mysqli->prepare("UPDATE banners SET image_path = ? WHERE banner_key = ?");
                    $upd->bind_param('ss', $destPathDB, $key);
                    $upd->execute();

                    $message = "Updated image for key: $key";
                } 
                else {
                    // Insert new
                    $ins = $mysqli->prepare("INSERT INTO banners (banner_key, image_path) VALUES (?, ?)");
                    $ins->bind_param('ss', $key, $destPathDB);
                    $ins->execute();

                    $message = "Added new banner for key: $key";
                }

            } else {
                $message = "Failed to upload the image.";
            }
        }
    }
}


// Fetch all banners

$allKeys = [];
$res = $mysqli->query("SELECT banner_key, image_path FROM banners ORDER BY banner_key");
while($r = $res->fetch_assoc()){
    $allKeys[] = $r;
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin - Banner Manager </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .preview { max-width: 100%; height: 150px; object-fit: cover; }
    </style>
</head>
<body class="p-4">

<div class="container">

    <h2 class="mb-4">Banner / Image Manager</h2>

    <?php if($message): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>


  

    <form method="post" enctype="multipart/form-data" class="row g-3 mb-5">
        
        <div class="col-md-4">
            <label class="form-label">Select Image Key</label>
            <select name="banner_key" class="form-select" required>
                <option value="navbar_logo">navbar_logo</option>
                <option value="slider_1">slider_1</option>
                <option value="slider_2">slider_2</option>
                <option value="slider_3">slider_3</option>

                <option value="section_1">section_1</option>
                <option value="section_2">section_2</option>
                <option value="section_3">section_3</option>
                <option value="section_4">section_4</option>

                <option value="about_img_1">about_img_1</option>
                <option value="about_img_2">about_img_2</option>
                <option value="about_img_3">about_img_3</option>

                <option value="admission_banner">admission_banner</option>
                <option value="footer_background">footer</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Choose Image</label>
            <input type="file" name="banner_image" accept="image/*" class="form-control" required>
        </div>

        <div class="col-md-4 align-self-end">
            <button class="btn btn-success w-100">Upload / Replace</button>
        </div>

    </form>



    <h4 class="mb-3">Existing Banners</h4>

    <div class="row">
    <?php foreach($allKeys as $k): ?>
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <img src="<?= UPLOADS_URL . htmlspecialchars($k['image_path']); ?>" 
     class="preview card-img-top" alt="">


                <div class="card-body text-center">
                    <strong><?php echo htmlspecialchars($k['banner_key']); ?></strong>
                    <p class="small text-muted mb-0">
                        <?php echo htmlspecialchars($k['image_path']); ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

</div>

</body>
</html>
