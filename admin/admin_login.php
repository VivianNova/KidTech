
<?php
session_start();
$admin_username = "admin";
// Hash the admin password and verify on login. You can replace the runtime hash
// with a precomputed hash string if you prefer not to call password_hash() on every request.
$admin_password_hash = password_hash('password@1234', PASSWORD_DEFAULT);
$error = "";

if (isset($_POST['login'])) {
	$username = $_POST['username'] ?? '';
	$password = $_POST['password'] ?? '';
	// Use password_verify against the stored hash
	if ($username === $admin_username && password_verify($password, $admin_password_hash)) {
		// regenerate session id after login
		session_regenerate_id(true);
		$_SESSION['admin_logged_in'] = true;
		header("Location: dashboard.php");
		exit();
	} else {
		$error = "Invalid username or password.";
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Login - KidTech Academy</title>
	<link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
	<?php include_once '../partials/header.php'; ?>
	<div class="form-center">
		<h2>Admin Login</h2>
		<?php if ($error): ?>
			<div style="color: red; margin-bottom: 10px;"> <?= htmlspecialchars($error) ?> </div>
		<?php endif; ?>
		<form method="post" autocomplete="off">
			<label for="username">Username:</label><br>
			<input type="text" id="username" name="username" required><br><br>
			<label for="password">Password:</label><br>
			<input type="password" id="password" name="password" required><br><br>
			<button type="submit" name="login">Login</button>
		</form>
	</div>
	<?php include_once '../partials/footer.php'; ?>
</body>
</html>