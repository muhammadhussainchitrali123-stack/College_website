<?php
include("auth.php");      // ensure this file is in same admin folder or adjust path
include("conec2.php");    // DB connection
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>GHSS Admin Dashboard</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="dashboard.css"> <!-- use your provided CSS or updated below -->
</head>
<body>

<?php include_once("Nav.php"); // if you want top nav; or remove ?>

<div class="dashboard-container my-7">
    <!-- Sidebar -->
   <?php 
     include __DIR__ . "/adim-sidebar.php";
   //include("admin-sidebar.php");
   ?>

    <!-- Main Content -->
    <main class="dashboard-main container-fluid my-3">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mt-2">Welcome, <?php echo htmlspecialchars($user); ?>!</h2>
                    <p class="text-muted">It is My school website.</p>
                </div>
                <div>
    <a href="./index.php" class="btn btn-outline-secondary bg-success text-white
">View GHSS Home page</a>
                </div>
            </div>
        </div>

        <!-- Quick stats -->
        <?php
        // fetch basic numbers
        $totAdmissions = 0; $totContacts = 0; $totStudents = 0;
        $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM admission_form");
        if ($r) $totAdmissions = (int)mysqli_fetch_assoc($r)['c'];
        $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM contacts");
        if ($r) $totContacts = (int)mysqli_fetch_assoc($r)['c'];
        $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM students");
        if ($r) $totStudents = (int)mysqli_fetch_assoc($r)['c'];
        ?>

        <div class="row g-3 my-3">
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Admissions</h5>
                    <p class="h2"><?php echo $totAdmissions; ?></p>
                    <a href="admission_list.php" class="btn btn-success">Manage</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Messages</h5>
                    <p class="h2"><?php echo $totContacts; ?></p>
                    <a href="contacts_view.php" class="btn btn-primary">Open</a>
                </div>
            </div>
    

</div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar(){
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('collapsed');
}
</script>
</body>
</html>
