<?php
// send_messages.php - student sends message to admin/tutor
session_start();
require_once __DIR__ . '/db_connect.php';

$student_id = $_SESSION['student_id'] ?? null;
$student_name = $_SESSION['student_name'] ?? null;
if (!$student_id) {
    header('Location: login.php');
    exit();
}

$conn = db_connect();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    if ($message === '') {
        $errors[] = 'Message cannot be empty.';
    }
    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO messages (student_id, message) VALUES (?, ?)');
        $stmt->bind_param('is', $student_id, $message);
        if ($stmt->execute()) {
            $success = 'Message sent successfully.';
        } else {
            $errors[] = 'Failed to send message: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// fetch student's messages
$messages = [];
$stmt = $conn->prepare('SELECT id, message, sent_date FROM messages WHERE student_id = ? ORDER BY sent_date DESC');
$stmt->bind_param('i', $student_id);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) {
    $messages[] = $r;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact Tutor - KidTech Academy</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<div class="container content">
    <h1 class="center">Contact Tutor / Send Message</h1>

    <?php if ($success): ?>
        <p class="center" style="color:green"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="form-center" style="background: #fff6f6; border:1px solid #ffd6d6;">
            <?php foreach ($errors as $e): ?>
                <p style="color:crimson"><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="form-center">
        <form method="post" action="send_messages.php">
            <label for="message">Your message to the tutor / admin</label>
            <textarea id="message" name="message" required></textarea>
            <button class="btn" type="submit">Send Message</button>
        </form>
    </section>

    <section class="table-center">
        <h2>Your Messages</h2>
        <?php if (count($messages) === 0): ?>
            <p class="muted">You have not sent any messages yet.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Message</th><th>Sent</th><th>View</th></tr></thead>
                <tbody>
                <?php foreach ($messages as $m): ?>
                    <tr>
                        <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                        <td><?= htmlspecialchars($m['sent_date']) ?></td>
                        <td><a href="admin/view_message.php?id=<?= intval($m['id']) ?>">View (admin)</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
