
<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// php validation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    // Validate firstname
    if (empty($firstname)) {
        $errors[] = "First name is required.";
    }
    // Validate lastname
    if (empty($lastname)) {
        $errors[] = "Last name is required.";
    }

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

    // Validate confirm password
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If no errors, proceed with registration (save to database)
    if (empty($errors)) {
        require_once 'db_connect.php';
        $conn = db_connect();
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM students WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            echo "<p style='color:red;'>Email already registered. Please login.</p>";
        } else {
            $stmt->close();
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO students (firstname, lastname, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $firstname, $lastname, $email, $hashed_password);
            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header("Location: login.php?registered=1");
                exit;
            } else {
                echo "<p style='color:red;'>Registration failed. Please try again.</p>";
            }
        }
        $stmt->close();
        $conn->close();
    } else {
        // Display errors
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - KidTech Academy</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <div class="container content">
    <h1 class="center">Register for KidTech Academy</h1>
    <form class="form-center" action="register.php" method="POST">
        <label for="firstname">First Name:</label>
        <input type="text" id="firstname" name="firstname" required><br><br>

        <label for="lastname">Last Name:</label>
        <input type="text" id="lastname" name="lastname" required><br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required><br><br>

        <input type="submit" value="Register" class="btn">
        <!--redirect to login page  -->
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
    <?php include __DIR__ . '/partials/footer.php'; ?>
    </div>
</body>
</html>