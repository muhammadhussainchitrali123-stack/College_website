<?php
include("auth.php");
include("conec2.php");

// Check if ID is passed
if (!isset($_GET['id'])) {
    header("Location: contacts_view.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch the contact from database
$stmt = $conn->prepare("SELECT name, email, phone, message, created_at FROM contacts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    echo "No record found!";
    exit;
}
$contact = $result->fetch_assoc();
$stmt->close();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<?php include_once("Nav.php"); ?>
<div class="dashboard-container my-7">
    <?php include __DIR__ . "/adim-sidebar.php"; ?>

    <div class="container my-4">
        <h3>Contact Details</h3>
        <a href="contacts_view.php" class="btn btn-secondary mb-3">Back</a>

        <table class="table table-bordered">
            <tr>
                <th>Full Name</th>
                <td><?php echo htmlspecialchars($contact['name']); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($contact['email']); ?></td>
            </tr>
            <tr>
                <th>Contact</th>
                <td><?php echo htmlspecialchars($contact['phone']); ?></td>
            </tr>
            <tr>
                <th>Message</th>
                <td><?php echo nl2br(htmlspecialchars($contact['message'])); ?></td>
            </tr>
            <tr>
                <th>Submitted On</th>
                <td><?php echo htmlspecialchars($contact['created_at']); ?></td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
