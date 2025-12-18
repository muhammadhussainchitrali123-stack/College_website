<!doctype html>
<html lang="en">

<?php include("header.php"); ?>
<?php include("Login_signup.php"); ?>
<?php include("body_backgroundc.php"); ?>
<?php include("Nav.php"); ?>

<section class="container my-5 p-5 rounded-4 shadow-lg bg-white">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success">📞 Contact Us</h2>
        <p class="text-muted"><b>We would love to hear from you! Fill out the form below and our team will get back to you soon.</b></p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Correct form with correct names -->
            <form action="save_contact.php" method="POST" class="p-4 bg-white rounded-4 shadow-sm border border-success">
                <h4 class="text-success fw-semibold mb-3 text-center">👨‍🎓 Student Contact Form</h4>

                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name:</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address:</label>
                    <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Contact Number:</label>
                    <input type="tel" name="phone" class="form-control" placeholder="03XX-XXXXXXX" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Message:</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Write your message..." required></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-bold py-2 mt-2 shadow-sm">Send Message</button>
            </form>

        </div>
    </div>
</section>

<?php include("Footer.php"); ?>
</body>
</html>
