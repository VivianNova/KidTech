<!-- here in this file the admin will upload the required materials -->
<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to admin login page if not logged in
    header('Location: admin_login.php');    
    exit();
}
include '../db_connect.php';
$conn = db_connect();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    if (!isset($_FILES['material_file'])) {
        echo "<p class=\"center\" style=\"color:crimson\">No file uploaded.</p>";
    } else {
        $file = $_FILES['material_file'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $err = $file['error'];
            $msg = 'Unknown upload error.';
            switch ($err) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $msg = 'File is too large.'; break;
                case UPLOAD_ERR_PARTIAL:
                    $msg = 'File was only partially uploaded.'; break;
                case UPLOAD_ERR_NO_FILE:
                    $msg = 'No file was uploaded.'; break;
                case UPLOAD_ERR_NO_TMP_DIR:
                    $msg = 'Missing a temporary folder.'; break;
                case UPLOAD_ERR_CANT_WRITE:
                    $msg = 'Failed to write file to disk.'; break;
                case UPLOAD_ERR_EXTENSION:
                    $msg = 'File upload stopped by extension.'; break;
            }
            echo "<p class=\"center\" style=\"color:crimson\">Upload error: " . htmlspecialchars($msg) . "</p>";
        } else {
            $basename = basename($file['name']);
            // sanitize filename
            $basename = preg_replace('/[^A-Za-z0-9._-]/', '_', $basename);
            // avoid collisions
            $uniq = time() . '_' . random_int(1000,9999) . '_';
            $basename = $uniq . $basename;
            $upload_dir = __DIR__ . '/../uploads/';
            if (!is_dir($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    echo "<p class=\"center\" style=\"color:crimson\">Failed to create upload directory.</p>";
                }
            }
            $target_file_abs = $upload_dir . $basename;
            if (move_uploaded_file($file['tmp_name'], $target_file_abs)) {
                // ensure permissions
                @chmod($target_file_abs, 0644);
                // store a normalized web-accessible path
                $file_path = 'uploads/' . $basename;
                $sql = "INSERT INTO materials (title, description, file_path) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                if (!$stmt) {
                    echo "<p class=\"center\" style=\"color:crimson\">DB prepare error: " . htmlspecialchars($conn->error) . "</p>";
                } else {
                    $stmt->bind_param("sss", $title, $description, $file_path);
                    if ($stmt->execute()) {
                        echo "<p class=\"center\">Material uploaded successfully.</p>";
                    } else {
                        echo "<p class=\"center\" style=\"color:crimson\">Error: " . htmlspecialchars($stmt->error) . "</p>";
                    }
                    $stmt->close();
                }
            } else {
                echo "<p class=\"center\" style=\"color:crimson\">Sorry, there was an error moving the uploaded file.</p>";
            }
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Material</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <div class="admin-layout">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="admin-main">
            <div class="container content">
                <h1 class="center">Upload Material</h1>
                <form class="form-center" action="" method="post" enctype="multipart/form-data">
          <label for="title">Title:</label>
          <input type="text" name="title" required>

          <label for="description">Description:</label>
          <textarea name="description" required></textarea>

          <label for="material_file">Material File:</label>
          <input type="file" name="material_file" required>

          <input type="submit" value="Upload" class="btn">
                </form>
            </div>
        </main>
    </div>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>