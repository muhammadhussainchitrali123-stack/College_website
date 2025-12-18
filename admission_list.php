<?php
include("auth.php");
include("conec2.php");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admissions - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<?php include_once("Nav.php"); ?>

<div class="dashboard-wrapper d-flex">

    <!-- LEFT SIDEBAR -->
    <?php include __DIR__ . "/adim-sidebar.php"; ?>

    <!-- RIGHT CONTENT -->
    <div class="main-content flex-grow-1 p-4">

        <h3>Admissions</h3>
        <a href="dashboard2.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

        <?php
        // DELETE FUNCTION
        if (isset($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $stmt = $conn->prepare("DELETE FROM admission_form WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            echo "<div class='alert alert-success'>Admission deleted.</div>";
        }
        ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Contact</th>
                    <th>Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $q = mysqli_query($conn, "SELECT * FROM admission_form ORDER BY id DESC");

            while ($r = mysqli_fetch_assoc($q)) {

                // FIX: Prevent error if "created_at" does not exist
                $submitted = isset($r['created_at']) ? $r['created_at'] : "—";

                echo "<tr>
                        <td>{$r['id']}</td>
                        <td>{$r['fullName']}</td>
                        <td>{$r['class']}</td>
                        <td>{$r['contact']}</td>
                        <td>$submitted</td>
                        <td>
                            <a class='btn btn-sm btn-primary' href='admission_view.php?id={$r['id']}'>View</a>
                            <a class='btn btn-sm btn-danger' 
                               href='admission_list.php?delete={$r['id']}'
                               onclick=\"return confirm('Delete this entry?')\">Delete</a>
                        </td>
                    </tr>";
            }
            ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
