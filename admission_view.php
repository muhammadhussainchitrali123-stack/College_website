<?php
include("auth.php");
include("conec2.php");
if (!isset($_GET['id'])) {
    header("Location: admission_list.php");
    exit;
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM admission_form WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admission #<?php echo $id;?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container my-4">
  <a href="admission_list.php" class="btn btn-secondary mb-3">Back</a>
  <?php if ($row): ?>
    <h3><?php echo htmlspecialchars($row['fullName']); ?></h3>
    <p><strong>Class:</strong> <?php echo htmlspecialchars($row['class']); ?></p>
    <p><strong>Father/Guardian:</strong> <?php echo htmlspecialchars($row['fatherName']); ?></p>
    <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['contact']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($row['address'])); ?></p>
    <p><strong>Submitted:</strong> <?php echo htmlspecialchars($row['created_at']); ?></p>

    <?php if (!empty($row['photo'])): ?>
        <p><strong>Photo:</strong><br><img src="<?php echo htmlspecialchars($row['photo']);?>" style="max-width:220px;border-radius:6px"></p>
    <?php endif; ?>

    <?php if (!empty($row['bform'])): ?>
        <p><strong>B-Form / Certificate:</strong> <a href="<?php echo htmlspecialchars($row['bform']); ?>" target="_blank">Open</a></p>
    <?php endif; ?>

    <?php if (!empty($row['records'])): ?>
        <p><strong>Records:</strong> <a href="<?php echo htmlspecialchars($row['records']); ?>" target="_blank">Open</a></p>
    <?php endif; ?>

  <?php else: ?>
    <div class="alert alert-warning">Admission not found.</div>
  <?php endif; ?>
</div>
</body>
</html>
