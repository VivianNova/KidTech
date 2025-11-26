<?php
require_once __DIR__ . '/db_connect.php';
$conn = db_connect();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Materials - KidTech Academy</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <?php include __DIR__ . '/partials/header.php'; ?>
</head>
<body>
  <div class="container content">
    <h1 class="center">Course Materials</h1>

    <?php
    $res = $conn->query('SELECT id, title, description, file_path FROM materials ORDER BY upload_date DESC');
    if ($res && $res->num_rows > 0) {
        echo '<div class="table-center">';
        echo '<table><thead><tr><th>Title</th><th>Description</th><th>File</th></tr></thead><tbody>';
        while ($row = $res->fetch_assoc()) {
            $file = $row['file_path'];
            // normalize path stored by admin (may contain ../)
            $file = preg_replace('#^(\.\./)+#', '', $file);
            // ensure path is relative to app base (KidTech lives under /KidTech)
            $fileUrl = '/KidTech/' . ltrim($file, '/');
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['title']) . '</td>';
            echo '<td>' . nl2br(htmlspecialchars($row['description'])) . '</td>';
            echo '<td><a class="btn" href="' . htmlspecialchars($fileUrl) . '" download>Download</a></td>';
            echo '</tr>';
        }
        echo '</tbody></table></div>';
    } else {
        echo '<p class="center muted">No materials uploaded yet.</p>';
    }
    ?>

  </div>
  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
