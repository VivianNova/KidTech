<?php
// index.php - Landing page for KidTech Academy

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KidTech Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <section class="hero-bg">
        <div class="hero-content">
            <h1>Welcome to KidTech Academy</h1>
            <p class="lead">Empowering Young Minds with Technology</p>
            <a href="register.php" class="btn">Sign Up Now</a>
        </div>
    </section>
    <main class="main-grid">
        <section>
            <h2>Why Choose KidTech?</h2>
            <p>We nurture the next generation of tech innovators. Our programs teach coding, robotics, and digital creativity in a fun, engaging way.</p>
        </section>
        <section>
            <h2>Our Programs</h2>
            <ul>
                <li>Intro to Coding for Kids</li>
                <li>Robotics Workshops</li>
                <li>Game Development Basics</li>
                <li>Digital Art and Animation</li>
            </ul>
        </section>
        <section>
            <h2>Ready to Join?</h2>
            <p>Embark on a tech adventure and let your child's creativity soar!</p>
            <a href="register.php" class="btn">Sign Up Now</a>
        </section>
    </main>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>