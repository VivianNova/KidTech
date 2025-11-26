
<?php
session_start();
require_once __DIR__ . '/db_connect.php';
$conn = db_connect();
$student_id = $_SESSION['student_id'] ?? 0;
$student_name = $_SESSION['student_name'] ?? 'Student';

// Get enrolled courses count
$courses_count = 0;
if ($student_id) {
    $res = $conn->query("SELECT COUNT(*) FROM enrollments WHERE student_email = (SELECT email FROM students WHERE id = $student_id)");
    if ($res) $courses_count = $res->fetch_row()[0];
}

// Get total points and badges
$points = 0;
$badges = 0;
if ($student_id) {
    $res = $conn->query("SELECT SUM(points), COUNT(*) FROM badges WHERE student_id = $student_id");
    if ($res) list($points, $badges) = $res->fetch_row();
}
 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="assets/css/styles.css">
 </head>
 <body>
        <?php include __DIR__ . '/partials/header.php'; ?>
        <div class="student-dashboard-layout">
            <aside class="student-sidebar">
                <div class="sidebar-title">Dashboard</div>
                <ul class="sidebar-nav">
                    <li><a href="student_dashbaord.php" class="active">Home</a></li>
                    <li><a href="view_courses.php">Courses</a></li>
                    <li><a href="enroll_materials.php">Materials</a></li>
                    <li><a href="view_badges.php">Badges</a></li>
                    <li><a href="contact_tutor.php">Contact Tutor</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </aside>
            <main class="student-dashboard-main">
                <h1 class="dashboard-title">Welcome <?php echo htmlspecialchars($student_name); ?>!</h1>
                <div class="dashboard-main-column">
                    <div class="dashboard-card stats-card">
                        <h2>Overview</h2>
                        <div class="stats-flex">
                            <div class="stat">
                                <span class="stat-label">Courses Enrolled</span>
                                <span class="stat-value"><?php echo $courses_count; ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Total Points</span>
                                <span class="stat-value"><?php echo $points ?: 0; ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Badges Earned</span>
                                <span class="stat-value"><?php echo $badges ?: 0; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-card next-card">
                        <h2>Next Steps</h2>
                        <ul>
                            <li><a href="view_courses.php">Browse and enroll in new courses</a></li>
                            <li><a href="enroll_materials.php">Access your course materials</a></li>
                            <li><a href="view_badges.php">Check your badges and points</a></li>
                        </ul>
                    </div>
                    <div class="dashboard-card upcoming-card">
                        <h2>Upcoming Features</h2>
                        <ul>
                            <li>Interactive quizzes and assessments</li>
                            <li>Peer discussion forums</li>
                            <li>Personalized learning recommendations</li>
                        </ul>
                    </div>
                    <div class="dashboard-card help-card">
                        <h2>Need Help?</h2>
                        <p>If you have any questions or need assistance, <a href="contact_tutor.php">reach out to your tutor</a>.</p>
                        <p>We're here to help you succeed!</p>
                    </div>
                </div>
            </main>
        </div>
        <?php include __DIR__ . '/partials/footer.php'; ?>
 </body>
 </html>