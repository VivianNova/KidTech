<?php
// view_badges.php - Student badges and points page
session_start();
// Assume student is logged in and student_id is available
$student_id = $_SESSION['student_id'] ?? null;
include_once 'db_connect.php';
$conn = db_connect();
$badges = [];
$total_points = 0;
if ($student_id) {
    $sql = "SELECT badge_name, badge_icon, points FROM badges WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $badges[] = $row;
        $total_points += $row['points'];
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Badges & Points</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include 'partials/header.php'; ?>
    <div class="container content">
        <h1 class="center">My Badges & Points</h1>
        <div class="badges-dashboard">
            <h2>Badges Earned</h2>
            <?php if (count($badges) > 0): ?>
                <div class="badges-list">
                    <?php foreach ($badges as $badge): ?>
                        <div class="badge-card">
                            <img src="assets/images/badges/<?= htmlspecialchars($badge['badge_icon']) ?>" alt="<?= htmlspecialchars($badge['badge_name']) ?>" class="badge-icon">
                            <div class="badge-info">
                                <span class="badge-name"><?= htmlspecialchars($badge['badge_name']) ?></span><br>
                                <span class="badge-points">Points: <?= $badge['points'] ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No badges earned yet. Complete courses and activities to earn badges!</p>
            <?php endif; ?>
            <h2>Total Points: <span class="badge-total-points"><?= $total_points ?></span></h2>
        </div>
    </div>
    <?php include 'partials/footer.php'; ?>
</body>
</html>
