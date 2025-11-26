<?php
session_start();
require_once __DIR__ . '/db_connect.php';
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $errors = [];

    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    if (empty($errors)) {
        $conn = db_connect();
        $stmt = $conn->prepare("SELECT id, firstname, lastname, password FROM students WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['student_id'] = $row['id'];
                $_SESSION['student_name'] = $row['firstname'] . ' ' . $row['lastname'];
                header('Location: student_dashbaord.php');
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that email.";
        }
        $stmt->close();
        $conn->close();
    } else {
        $error = implode('<br>', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KidTech Academy</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="container content">
    <h1 class="center">Login to KidTech Academy</h1>
    <?php if ($error): ?>
        <div style="color: red; margin-bottom: 10px; text-align:center;"> <?= $error ?> </div>
    <?php endif; ?>
    <form class="form-center" action="login.php" method="POST">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login" class="btn">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </form>
    <?php include __DIR__ . '/partials/footer.php'; ?>
    </div>
</body>
</html>