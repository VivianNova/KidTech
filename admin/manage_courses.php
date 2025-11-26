<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: admin_login.php');
  exit();
}
require_once __DIR__ . '/../db_connect.php';
$conn = db_connect();

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    if ($title !== '') {
        $stmt = $conn->prepare('INSERT INTO courses (title, description) VALUES (?, ?)');
        $stmt->bind_param('ss', $title, $description);
        $stmt->execute();
        $stmt->close();
        header('Location: manage_courses.php');
        exit();
    }
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = intval($_POST['id']);
    if ($id > 0) {
        $stmt = $conn->prepare('DELETE FROM courses WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        header('Location: manage_courses.php');
        exit();
    }
}

$res = $conn->query('SELECT id, title, description FROM courses ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Manage Courses - Admin</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  
</head>
<body>
  <?php include __DIR__ . '/../partials/header.php'; ?>
  <div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="admin-main">
      <div class="container content">
        <h1 class="center">Manage Courses</h1>

    <section class="form-center">
      <h2>Add New Course</h2>
      <form method="post" action="manage_courses.php">
        <input type="hidden" name="action" value="create">
        <label for="title">Title</label>
        <input id="title" name="title" required>
        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>
        <button class="btn" type="submit">Create Course</button>
      </form>
    </section>

    <section class="table-center">
      <table>
        <caption>Existing Courses</caption>
        <thead><tr><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($res && $res->num_rows): while ($row = $res->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
            <td>
              <a class="btn" href="course_edit.php?id=<?php echo intval($row['id']); ?>">Edit</a>
              <form style="display:inline-block" method="post" action="manage_courses.php" onsubmit="return confirm('Delete this course?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo intval($row['id']); ?>">
                <button class="btn" type="submit" style="background:#ff8a8a">Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="3">No courses yet</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </section>
      </div>
    </main>
  </div>
  <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
