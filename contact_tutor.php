<?php
// form handling and php validation
session_start();
if (!isset($_SESSION['student_id'])) {
    // Redirect to login page if not logged in
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Tutor</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="container content">
        <h1 class="center">Contact Your Tutor</h1>
        <form class="form-center" action="send_messages.php" method="POST">
            <!-- label for student name which will be autofilled from the session -->
            <label for="student_name">Your Name:</label><br>
            <input type="text" id="student_name" name="student_name" value="<?php echo $_SESSION['student_name']; ?>" readonly><br>
            <label for="message">Your Message:</label><br>
            <textarea id="message" name="message" rows="4" cols="50" required></textarea><br>
            <!-- for the submit php inserts to into message and after submit the message "Message sent" -->
            <input type="hidden" name="student_id" value="<?php echo $_SESSION['student_id']; ?>">  
            <input type="submit" value="Send Message">
        </form>
    </div>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>