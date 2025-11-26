<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: admin_login.php');
  exit();
}
require_once __DIR__ . '/../db_connect.php';
$conn = db_connect();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: manage_courses.php');
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $stmt = $conn->prepare('UPDATE courses SET title = ?, description = ? WHERE id = ?');
    $stmt->bind_param('ssi', $title, $description, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_courses.php');
    exit();
}

$stmt = $conn->prepare('SELECT title, description FROM courses WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    $stmt->close();
    header('Location: manage_courses.php');
    exit();
}
$course = $res->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Course</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  
</head>
<body>
  <?php include __DIR__ . '/../partials/header.php'; ?>
  <div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="admin-main">
      <div class="container content">
        <h1 class="center">Edit Course</h1>
    <form class="form-center" method="post" action="course_edit.php?id=<?php echo $id; ?>">
      <label for="title">Title</label>
      <input id="title" name="title" value="<?php echo htmlspecialchars($course['title']); ?>" required>
      <label for="description">Description</label>
      <textarea id="description" name="description"><?php echo htmlspecialchars($course['description']); ?></textarea>
      <button class="btn" type="submit">Save Changes</button>
      <a class="btn" href="manage_courses.php" style="background:#ddd;color:#111;padding:0.5rem 0.8rem;">Cancel</a>
    </form>
      </div>
    </main>
  </div>
  <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
