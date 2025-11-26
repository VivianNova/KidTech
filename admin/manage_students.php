<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}
require_once __DIR__ . '/../db_connect.php';
$conn = db_connect();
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
        <section class="table-center">
          <table>
            <caption>Registered Students</caption>
            <thead><tr><th>Name</th><th>Email</th><th>Registered</th></tr></thead>
            <tbody>
            <?php if ($res && $res->num_rows): while ($row = $res->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['reg_date']); ?></td>
                
              </tr>
            <?php endwhile; else: ?>
              <tr><td colspan="3">No students registered yet.</td></tr>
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
