<?php
require_once __DIR__ . '/db_connect.php';
$conn = db_connect();
// Simple courses listing with enroll-by-email form
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Courses - KidTech Academy</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <?php include __DIR__ . '/partials/header.php'; ?>
</head>
<body>
  <div class="container content">
    <h1 class="center">Available Courses</h1>

    <?php
    // Enrollment handling
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'], $_POST['email'])) {
        $course_id = intval($_POST['course_id']);
        $email = trim($_POST['email']);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $conn->prepare('INSERT INTO enrollments (course_id, student_email) VALUES (?, ?)');
            $stmt->bind_param('is', $course_id, $email);
            if ($stmt->execute()) {
                echo '<p class="center">Enrollment successful for ' . htmlspecialchars($email) . '.</p>';
            } else {
                echo '<p class="center" style="color:crimson">Error: ' . htmlspecialchars($stmt->error) . '</p>';
            }
            $stmt->close();
        } else {
            echo '<p class="center" style="color:crimson">Please provide a valid email.</p>';
        }
    }

    // Fetch courses
    $res = $conn->query('SELECT id, title, description FROM courses ORDER BY id ASC');
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            echo '<section class="form-center">';
            echo '<h2>' . htmlspecialchars($row['title']) . '</h2>';
            echo '<p>' . nl2br(htmlspecialchars($row['description'])) . '</p>';
            echo '<form method="POST" action="view_courses.php">';
            echo '<input type="hidden" name="course_id" value="' . intval($row['id']) . '">';
            echo '<label for="email_' . intval($row['id']) . '">Your email to enroll:</label>';
            echo '<input id="email_' . intval($row['id']) . '" type="email" name="email" required placeholder="you@example.com">';
            echo '<button class="btn" type="submit">Enroll</button>';
            echo '</form>';
            echo '</section>';
        }
    } else {
        echo '<p class="center muted">No courses available yet. Admin can add courses from the admin dashboard.</p>';
    }
    ?>

  </div>
  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
