<?php
include("auth.php");
include("conec2.php");

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: contacts_view.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contacts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<?php include_once("Nav.php"); ?>

<div class="dashboard-container my-7">
    <!-- Sidebar -->
    <?php include __DIR__ . "/adim-sidebar.php"; ?>

    <!-- Main Content -->
    <div class="container my-4">
        <h3>Contact Messages</h3>
        <a href="dashboard2.php" class="btn btn-secondary mb-3">Back</a>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Message</th>
                    <th>When</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $q = mysqli_query($conn,"SELECT id, name, email, phone, message, created_at FROM contacts ORDER BY id DESC");
            if ($q) {
                while ($r = mysqli_fetch_assoc($q)) {
                    echo "<tr>
                            <td>".intval($r['id'])."</td>
                            <td>".htmlspecialchars($r['name'])."</td>
                            <td>".htmlspecialchars($r['email'])."</td>
                            <td>".htmlspecialchars($r['phone'])."</td>
                            <td>".nl2br(htmlspecialchars(substr($r['message'],0,50)))."...</td>
                            <td>".htmlspecialchars($r['created_at'])."</td>
                            <td>
                                <a href='view_contact.php?id=".intval($r['id'])."' class='btn btn-sm btn-primary'>View</a>
                                <a href='contacts_view.php?delete=".intval($r['id'])."' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete message?')\">Delete</a>
                            </td>
                          </tr>";
                }
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
