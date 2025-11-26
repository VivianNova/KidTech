<!-- in this file the admin will see the message posted by the student -->
<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to admin login page if not logged in
    header('Location: admin_login.php');
    exit();
}
include '../db_connect.php';
$conn = db_connect();
$message_id = $_GET['id'];
$sql = "SELECT messages.message, messages.sent_date, students.firstname, students.lastname 
        FROM messages 
        JOIN students ON messages.student_id = students.id 
        WHERE messages.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $message_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $student_name = $row['firstname'] . ' ' . $row['lastname'];
    $message = $row['message'];
    $sent_date = $row['sent_date'];
} else {
    echo "Message not found.";
    exit();
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Message Details</title>
        <link rel="stylesheet" href="../assets/css/styles.css">
</head>
</body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <div class="admin-layout">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="admin-main">
            <div class="container content">
                <div class="form-center">
                    <h2 class="center">Message Details</h2>
                    <p><strong>Student Name:</strong> <?php echo htmlspecialchars($student_name); ?></p>
                    <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($message)); ?></p>
                    <p><strong>Sent Date:</strong> <?php echo htmlspecialchars($sent_date); ?></p>
                </div>
            </div>
        </main>
    </div>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>