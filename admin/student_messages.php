<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}

require_once __DIR__ . '/../db_connect.php';
$conn = db_connect();

$studentId = intval($_GET['id'] ?? 0);
if ($studentId <= 0) {
    die('Invalid student selected.');
}

$stmt = $conn->prepare('SELECT firstname, lastname, email FROM students WHERE id = ?');
$stmt->bind_param('i', $studentId);
$stmt->execute();
$studentRes = $stmt->get_result();
$student = $studentRes->fetch_assoc();
$stmt->close();

if (!$student) {
    die('Student not found.');
}

$msgStmt = $conn->prepare('SELECT id, message, sent_date FROM messages WHERE student_id = ? ORDER BY sent_date DESC');
$msgStmt->bind_param('i', $studentId);
$msgStmt->execute();
$messages = $msgStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($student['firstname'] . ' ' . $student['lastname']); ?> - Messages</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/../partials/header.php'; ?>
  <div class="admin-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="admin-main">
      <div class="container content">
        <a href="manage_students.php" class="btn" style="margin-bottom:1rem;">← Back to Students</a>
        <div class="form-center">
          <h2 class="center">Messages from <?php echo htmlspecialchars($student['firstname'] . ' ' . $student['lastname']); ?></h2>
          <p class="muted"><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
        </div>

        <section class="table-center">
          <?php if ($messages->num_rows === 0): ?>
            <p class="center muted">No messages from this student yet.</p>
          <?php else: ?>
            <table>
              <thead>
                <tr>
                  <th>Sent</th>
                  <th>Message</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($msg = $messages->fetch_assoc()): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($msg['sent_date']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                    <td>
                      <a class="btn" href="view_message.php?id=<?php echo intval($msg['id']); ?>">View</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </section>
      </div>
    </main>
  </div>
  <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
<?php
$msgStmt->close();
$conn->close();
?>

