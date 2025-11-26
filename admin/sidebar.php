<?php
// Reusable admin sidebar
?>
<aside class="admin-sidebar">
    <div class="sidebar-title">Admin</div>
    <ul class="sidebar-nav">
        <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
        <li><a href="manage_courses.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'manage_courses.php' ? 'active' : ''; ?>">Manage Courses</a></li>
        <li><a href="upload_material.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'upload_material.php' ? 'active' : ''; ?>">Upload Materials</a></li>
        <li><a href="view_message.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'view_message.php' ? 'active' : ''; ?>">View Messages</a></li>
        <li><a href="manage_students.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'manage_students.php' ? 'active' : ''; ?>">Manage Students</a></li>
        <li><a href="admin_login.php">Login</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</aside>
