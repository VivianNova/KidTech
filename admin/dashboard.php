<!-- this is the admin dashboard for the admin to perform the CRUD process and handle everything in the system -->
<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}
require_once __DIR__ . '/../db_connect.php';
$conn = db_connect();
// Query counts
$total_students = $conn->query('SELECT COUNT(*) FROM students')->fetch_row()[0];
$total_courses = $conn->query('SELECT COUNT(*) FROM courses')->fetch_row()[0];
$total_materials = $conn->query('SELECT COUNT(*) FROM materials')->fetch_row()[0];
$total_messages = $conn->query('SELECT COUNT(*) FROM messages')->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="sidebar-title">Admin</div>
            <ul class="sidebar-nav">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="manage_courses.php">Manage Courses</a></li>
                <li><a href="upload_material.php">Upload Materials</a></li>
                <li><a href="view_message.php">View Messages</a></li>
                <li><a href="manage_students.php">Manage Students</a></li>
                <li><a href="admin_login.php">Login</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="admin-main">
            <div class="admin-dashboard-container">
                <h1 class="admin-dashboard-title">Welcome to the Admin Dashboard</h1>
                <div class="admin-dashboard-grid">
                    <div class="admin-dashboard-card">
                        <h2>Overview</h2>
                        <ul>
                            <li>Manage course materials</li>
                            <li>View and respond to student messages</li>
                            <li>Monitor system activity</li>
                        </ul>
                    </div>
                    <div class="admin-dashboard-card">
                        <h2>System Statistics</h2>
                        <div class="stats-flex">
                            <div class="stat">
                                <span class="stat-label">Total Students</span>
                                <span class="stat-value"><?php echo $total_students; ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Total Courses</span>
                                <span class="stat-value"><?php echo $total_courses; ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Total Materials</span>
                                <span class="stat-value"><?php echo $total_materials; ?></span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Messages Received</span>
                                <span class="stat-value"><?php echo $total_messages; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include __DIR__ . '/../partials/footer.php'; ?>
        </main>
    </div>

</body>
</html>