<?php
// ----------------- ERROR REPORTING -----------------
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
require_once __DIR__ . '/banner_image_change/banner_functions.php';

// Fetch all images
$images = getBannerImages();

// ---------- DATABASE CONNECTION ----------
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "new_school";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// ---------- FORM SUBMIT ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ---------- SAFE FETCH POST ----------
    $fullName   = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $dob        = isset($_POST['dob']) ? trim($_POST['dob']) : '';
    $class      = isset($_POST['class']) ? trim($_POST['class']) : '';
    $department = isset($_POST['department']) ? trim($_POST['department']) : '';
    $fatherName = isset($_POST['fatherName']) ? trim($_POST['fatherName']) : '';
    $contact    = isset($_POST['contact']) ? trim($_POST['contact']) : '';
    $email      = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address    = isset($_POST['address']) ? trim($_POST['address']) : '';

    // ---------- FILE UPLOAD ----------
    $uploadDir = "admission_uploads/";
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
            die("Failed to create upload directory: $uploadDir");
        }
    }

    $photo = $bform = $records = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $photo = $uploadDir . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    if (isset($_FILES['bform']) && $_FILES['bform']['error'] === 0) {
        $bform = $uploadDir . basename($_FILES['bform']['name']);
        move_uploaded_file($_FILES['bform']['tmp_name'], $bform);
    }

    if (isset($_FILES['records']) && $_FILES['records']['error'] === 0) {
        $records = $uploadDir . basename($_FILES['records']['name']);
        move_uploaded_file($_FILES['records']['tmp_name'], $records);
    }

    // ---------- PREPARE AND EXECUTE QUERY ----------
    $sql = "INSERT INTO admission_form
            (fullName, dob, `class`, department, fatherName, contact, email, photo, bform, records, address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }

    $stmt->bind_param(
        "sssssssssss",
        $fullName, $dob, $class, $department, $fatherName, $contact, $email, $photo, $bform, $records, $address
    );

    if ($stmt->execute()) {
        echo "<script>alert('Admission Form Submitted Successfully!');</script>";
        // Optionally redirect after submission
        // header("Location: admission_success.php");
        // exit;
    } else {
        die("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
    }

    $stmt->close();
}
?>

<!doctype html>
<html lang="en">

<?php include("header.php"); ?>
<?php include("Login_signup.php"); ?>
<?php include("Nav.php"); ?>
<?php include("body_backgroundc.php"); ?>

<main>
    <div class="container">

        <section class="container my-5 p-5 rounded-4 shadow-lg"
                 style="background: linear-gradient(to bottom right, #8ff99d, #f88e8e);">
<div class="text-center mb-5">
    <img class="img-fluid"
         src="<?= $images['admission_banner'] ?? './Images/Aga-Khan-School-Admission-Last-Date-to-Apply.jpg' ?>"
         alt="Admission Banner"
         style="max-height: 250px; object-fit: cover; width: 100%; border-radius: 15px;">
    <h2 class="fw-bold text-success mt-3 bg-white"
        style="border-radius:4px; border: 2px solid green;">
         🎓 Admission Form - Government Higher Secondary School
    </h2>
</div>

                  
                </h2>
                <p class="lead text-muted bg-white"
                   style="border-radius:4px;border: 2px dotted red;">
                    <b style="color: #0c4ee9;">
                        We welcome students to join our community of learning, growth, and excellence.
                        Please fill in the form carefully and attach all required documents.
                    </b>
                </p>
            </div>

            <div class="d-flex justify-content-center"
                 style="border-radius:15px;border: 2px dotted green;">

                <form action="" method="POST" enctype="multipart/form-data"
                      class="p-5 bg-white rounded-4 shadow-sm border border-success w-100"
                      style="max-width: 900px;">

                    <h3 class="text-success fw-semibold mb-4 text-center">Student Information</h3>

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name:</label>
                        <input type="text" name="fullName" class="form-control" placeholder="Enter your full name" required>
                    </div>

                    <!-- DOB -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Date of Birth:</label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>

                    <!-- Class -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Class Applying For:</label>
                        <select name="class" class="form-select" required>
                            <option value="">Select Class</option>
                            <?php for ($i = 1; $i <= 12; $i++) echo "<option>Grade $i</option>"; ?>
                        </select>
                    </div>

                    <!-- Department -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Choose Your Subject:</label>
                        <select name="department" class="form-select" required>
                            <option value="">Department</option>
                            <option>Pre-engineering</option>
                            <option>Pre-Madicale</option>
                            <option>Computer science</option>
                            <option>Science</option>
                            <option>Arts</option>
                            <option>English</option>
                            <option>Urdu</option>
                            <option>Mathematics</option>
                            <option>Biology</option>
                            <option>Physics</option>
                            <option>Chemistry</option>
                            <option>Islamic Studies</option>
                            <option>Pakistan Studies</option>
                            <option>Economics</option>
                            <option>Sociology</option>
                        </select>
                    </div>

                    <!-- Father Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Father’s / Guardian’s Name:</label>
                        <input type="text" name="fatherName" class="form-control" placeholder="Enter father's or guardian's name" required>
                    </div>

                    <!-- Contact -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Contact Number:</label>
                        <input type="tel" name="contact" class="form-control" placeholder="03XX-XXXXXXX" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address (optional):</label>
                        <input type="email" name="email" class="form-control" placeholder="example@gmail.com">
                    </div>

                    <!-- File Uploads -->
                    <h5 class="text-primary fw-semibold mt-4">📎 Upload Documents</h5>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Passport Size Photo:</label>
                        <input type="file" name="photo" class="form-control" accept="image/*" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Birth Certificate or B-Form:</label>
                        <input type="file" name="bform" class="form-control" accept=".pdf,.jpg,.png" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Previous Academic Records:</label>
                        <input type="file" name="records" class="form-control" accept=".pdf,.jpg,.png" required>
                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Address:</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter your home address" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold py-2 mt-3 shadow-sm">Submit Admission Form</button>
                </form>
            </div>
        </section>
    </div>
     <div class="container">
                    <!-- ====== Fee Structure Section Start ====== -->
                    <section class="container my-5 p-5 rounded-4 shadow-lg"
                        style="background: linear-gradient(to bottom right, #ccf9cc, #f9fff9);">

                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-success">💰 Fee Structure - 2025</h2>
                            <p class="text-muted">We offer quality education at an affordable cost to empower every
                                student.</p>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered text-center align-middle">
                                <thead class="table-success">
                                    <tr>
                                        <th>Class</th>
                                        <th>Admission Fee</th>
                                        <th>Monthly Fee</th>
                                        <th>Annual Charges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Class 1</td>
                                        <td>Rs. 3,000</td>
                                        <td>Rs. 1,200</td>
                                        <td>Rs. 2,000</td>
                                    </tr>
                                    <tr>
                                        <td>Class 2</td>
                                        <td>Rs. 3,000</td>
                                        <td>Rs. 1,300</td>
                                        <td>Rs. 2,000</td>
                                    </tr>
                                    <tr>
                                        <td>Class 3</td>
                                        <td>Rs. 3,000</td>
                                        <td>Rs. 1,400</td>
                                        <td>Rs. 2,000</td>
                                    </tr>
                                    <tr>
                                        <td>Class 4</td>
                                        <td>Rs. 3,500</td>
                                        <td>Rs. 1,500</td>
                                        <td>Rs. 2,000</td>
                                    </tr>
                                    <tr>
                                        <td>Class 5</td>
                                        <td>Rs. 3,500</td>
                                        <td>Rs. 1,700</td>
                                        <td>Rs. 2,000</td>
                                    </tr>
                                    <tr>
                                        <td>Class 6</td>
                                        <td>Rs. 4,000</td>
                                        <td>Rs. 1,900</td>
                                        <td>Rs. 2,500</td>
                                    </tr>
                                    <tr>
                                        <td>Class 7</td>
                                        <td>Rs. 4,000</td>
                                        <td>Rs. 2,000</td>
                                        <td>Rs. 2,500</td>
                                    </tr>
                                    <tr>
                                        <td>Class 8</td>
                                        <td>Rs. 4,500</td>
                                        <td>Rs. 2,200</td>
                                        <td>Rs. 2,800</td>
                                    </tr>
                                    <tr>
                                        <td>Grade 9</td>
                                        <td>Rs. 5,000</td>
                                        <td>Rs. 2,500</td>
                                        <td>Rs. 3,000</td>
                                    </tr>
                                    <tr>
                                        <td>Grade 10</td>
                                        <td>Rs. 5,000</td>
                                        <td>Rs. 2,700</td>
                                        <td>Rs. 3,000</td>
                                    </tr>
                                    <tr>
                                        <td>Grade 11 (Madicale)</td>
                                        <td>Rs. 6,000</td>
                                        <td>Rs. 3,200</td>
                                        <td>Rs. 3,500</td>
                                    </tr>
                                    <tr>
                                        <td>Grade 12 (engineering)</td>
                                        <td>Rs. 6,000</td>
                                        <td>Rs. 3,500</td>
                                        <td>Rs. 3,500</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-success mt-4 shadow-sm">
                            <h5 class="fw-bold text-success">🎓 Scholarships & Discounts:</h5>
                            <ul class="mb-0">
                                <li><b>Merit Scholarships</b> for high-achieving students.</li>
                                <li><b>Sibling Discount</b> for families with more than one student enrolled.</li>
                                <li><b>Need-Based Assistance</b> for deserving students.</li>
                            </ul>
                        </div>
                    </section>
                    <!-- ====== Fee Structure Section End ====== -->
                   <section class="container my-5">
    <div class="p-4 p-md-5 text-center bg-light border border-success rounded-2 shadow-sm">

        <h3 class="fw-bold text-success mb-3">
            🌟 Why Choose Government Higher Secondary School?
        </h3>

        <p class="lead text-muted">
            Education is not an expense — it's an investment in a brighter future.
            At <b>Government Higher Secondary School, Shoust</b>, we believe every child deserves
            access to quality learning, character development, and leadership training.
            Our mission is to prepare students for success in academics and life.
        </p>

        <a href="addmission.php" class="btn btn-success px-4 py-2 fw-bold mt-3 shadow-sm">
            Apply for Admission 
        </a>

    </div>
</section>

                </div>
            </section>
        </div>
</main>

<?php include("Footer.php"); ?>
</body>
</html>
