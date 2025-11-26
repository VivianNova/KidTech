<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}
require_once __DIR__ . '/../db_connect.php';
$conn = db_connect();

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $studentId = intval($_POST['student_id'] ?? 0);
        if ($studentId > 0) {
            $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
            $stmt->bind_param('i', $studentId);
            if ($stmt->execute()) {
                $success = 'Student removed successfully.';
            } else {
                $errors[] = 'Failed to delete student: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $errors[] = 'Invalid student selected.';
        }
    }
}

$res = $conn->query('SELECT id, firstname, lastname, email, reg_date FROM students ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Manage Students - Admin</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../partials/header.php'; ?>
  <div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="admin-main">
      <div class="container content">
        <h1 class="center">Manage Students</h1>
        <?php if ($success): ?>
          <p class="center" style="color:green;"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
          <div class="form-center" style="background:#fff5f5;border:1px solid #ffd6d6;">
            <?php foreach ($errors as $err): ?>
              <p style="color:#c1121f;"><?php echo htmlspecialchars($err); ?></p>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <section class="table-center">
          <table>
            <caption>Registered Students</caption>
            <thead><tr><th>Name</th><th>Email</th><th>Registered</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if ($res && $res->num_rows): while ($row = $res->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['reg_date']); ?></td>
                <td style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                  <a class="btn" href="student_messages.php?id=<?php echo intval($row['id']); ?>">Messages</a>
                  <form method="post" action="manage_students.php" onsubmit="return confirm('Delete this student?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="student_id" value="<?php echo intval($row['id']); ?>">
                    <button class="btn" type="submit" style="background:#ff8a8a;">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; else: ?>
              <tr><td colspan="4">No students registered yet.</td></tr>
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
